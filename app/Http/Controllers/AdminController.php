<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\JobCard;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'staff' => User::count(),
            'active_staff' => User::where('is_active', true)->count(),
            'customers' => Customer::count(),
            'vehicles' => Vehicle::count(),
            'jobs' => JobCard::whereNotIn('status', ['Delivered', 'Cancelled'])->count(),
            'cars_available' => VehicleSale::where('sale_status', 'Available')->count(),
        ];
        $logs = AuditLog::with('user')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'logs'));
    }

    public function updateCredentials(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'current_password' => 'required|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->username = $data['username'];
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();
        AuditLog::record($user, 'Admin Credentials Updated', 'User', $user->id, null, null);

        return back()->with('success', 'Admin credentials updated.');
    }

    public function users()
    {
        $users = User::latest()->paginate(15);
        $activeOwnerCount = User::where('role', 'owner')->where('is_active', true)->count();
        return view('admin.users', compact('users', 'activeOwnerCount'));
    }

    public function userCreate() { return view('admin.user-form', ['u' => new User()]); }

    public function userStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'email' => 'required|email|unique:users,email',
            'username' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('users', 'username')],
            'password' => 'required|string|min:8', 'role' => 'required|string', 'phone' => 'nullable|string',
            'menu_permissions' => ['nullable', 'array'],
            'menu_permissions.*' => ['string', 'distinct', Rule::in(array_keys(User::menuPermissionOptions()))],
        ]);
        $data['menu_permissions'] = array_values(array_unique($data['menu_permissions'] ?? []));
        $user = User::create([...$data, 'password' => Hash::make($data['password'])]);
        if ($user->role === 'technician') {
            \App\Models\Technician::firstOrCreate(['user_id' => $user->id], ['name' => $user->name, 'phone' => $user->phone, 'status' => 'Active']);
        }
        AuditLog::record(auth()->user(), 'User Created', 'User', $user->id, null, [
            'name' => $user->name,
            'role' => $user->role,
            'menu_permissions' => $user->menu_permissions,
        ]);
        return redirect()->route('admin.users')->with('success', 'Staff account created.');
    }

    public function userEdit(User $user) { return view('admin.user-form', ['u' => $user]); }

    public function userUpdate(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'role' => 'required|string', 'phone' => 'nullable|string',
            'username' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'is_active' => 'nullable|boolean', 'password' => 'nullable|string|min:8',
            'menu_permissions' => ['nullable', 'array'],
            'menu_permissions.*' => ['string', 'distinct', Rule::in(array_keys(User::menuPermissionOptions()))],
        ]);
        $old = ['username' => $user->username, 'role' => $user->role, 'is_active' => $user->is_active, 'menu_permissions' => $user->menu_permissions];
        $user->update([
            'name' => $data['name'], 'username' => $data['username'] ?? $user->username, 'role' => $data['role'], 'phone' => $data['phone'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
            'menu_permissions' => array_values(array_unique($data['menu_permissions'] ?? [])),
            ...(empty($data['password']) ? [] : ['password' => Hash::make($data['password'])]),
        ]);
        AuditLog::record(auth()->user(), 'User Updated / Role Changed', 'User', $user->id, $old, [
            'username' => $user->username,
            'role' => $user->role,
            'is_active' => $user->is_active,
            'menu_permissions' => $user->menu_permissions,
        ]);
        return redirect()->route('admin.users')->with('success', 'Staff account updated.');
    }

    public function userDestroy(User $user)
    {
        $actor = auth()->user();
        if ($user->is($actor)) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        $old = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'phone' => $user->phone,
            'is_active' => $user->is_active,
            'menu_permissions' => $user->menu_permissions,
        ];

        $deleted = DB::transaction(function () use ($user, $actor, $old): bool {
            if ($user->role === 'owner' && $user->is_active) {
                $activeOwnerCount = User::where('role', 'owner')
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->count();

                if ($activeOwnerCount <= 1) {
                    return false;
                }
            }

            AuditLog::record($actor, 'User Deleted', 'User', $user->id, $old, null);
            $user->delete();

            return true;
        });

        if (! $deleted) {
            return back()->withErrors(['user' => 'The last active owner account cannot be deleted.']);
        }

        return redirect()->route('admin.users')->with('success', 'Staff account deleted. The audit record was preserved.');
    }

    public function audit(Request $request)
    {
        $q = AuditLog::with('user')->latest();
        if ($s = $request->get('search')) $q->where(fn ($w) => $w->where('action', 'like', "%{$s}%")->orWhere('record_type', 'like', "%{$s}%"));
        $logs = $q->paginate(25)->withQueryString();
        return view('admin.audit', compact('logs'));
    }

    public function notifications(Request $request)
    {
        $notifications = $request->user()->notifications()->paginate(15);
        return view('admin.notifications', compact('notifications'));
    }

    public function notificationsRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    }

    public function settings()
    {
        $settings = Setting::all();
        $websiteEnquiries = Setting::where('label', 'Website enquiry')->latest()->paginate(10, ['*'], 'enquiries_page');
        return view('admin.settings', compact('settings', 'websiteEnquiries'));
    }

    public function settingsSave(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'label' => ucwords(str_replace('_', ' ', $key))]);
        }
        return back()->with('success', 'Settings saved.');
    }
}
