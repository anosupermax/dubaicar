<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\KycVerification;
use App\Models\LoanApplication;
use App\Services\LumiidClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KycVerificationController extends Controller
{
    public function index(LumiidClient $lumiid)
    {
        return $this->indexView($lumiid);
    }

    public function fromLoanApplication(LoanApplication $loanApplication, LumiidClient $lumiid)
    {
        return $this->indexView($lumiid, $loanApplication);
    }

    private function indexView(LumiidClient $lumiid, ?LoanApplication $loanApplication = null)
    {
        $verifications = KycVerification::with('createdBy')
            ->latest('checked_at')
            ->paginate(15);

        return view('admin.kyc.index', [
            'verifications' => $verifications,
            'lumiidConfigured' => $lumiid->isConfigured(),
            'retentionDays' => config('services.lumiid.retention_days', 365),
            'sourceApplication' => $loanApplication,
            'prefillBvn' => $loanApplication?->bvn ?? '',
            'prefillNin' => $loanApplication?->nin ?? '',
        ]);
    }

    public function verify(Request $request, LumiidClient $lumiid)
    {
        if (! $lumiid->isConfigured()) {
            return back()->withErrors([
                'lumiid' => 'LumiID is not configured. Set both LUMIID_APP_ID and LUMIID_SECRET_KEY in the server environment.',
            ]);
        }

        $validator = Validator::make($request->all(), [
            'bvn' => ['required', 'string', 'regex:/^\d{11}$/'],
            'nin' => ['required', 'string', 'regex:/^\d{11}$/'],
            'consent' => ['accepted'],
        ], [
            'bvn.regex' => 'Enter an 11-digit BVN.',
            'nin.regex' => 'Enter an 11-digit NIN.',
            'consent.accepted' => 'Confirm that the individual has authorized this identity check.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except(['bvn', 'nin', 'consent', '_token']));
        }

        $data = $validator->validated();
        $bvnResult = $this->performCheck(fn () => $lumiid->verifyBvn($data['bvn']));
        $ninResult = $this->performCheck(fn () => $lumiid->verifyNin($data['nin']));

        $verification = DB::transaction(function () use ($request, $data, $bvnResult, $ninResult) {
            $verification = KycVerification::create([
                'created_by' => $request->user()->id,
                'bvn' => $data['bvn'],
                'nin' => $data['nin'],
                'bvn_response' => $bvnResult,
                'nin_response' => $ninResult,
                'bvn_verified' => $bvnResult['verified'],
                'nin_verified' => $ninResult['verified'],
                'consented_at' => now(),
                'checked_at' => now(),
            ]);

            AuditLog::record($request->user(), 'KYC Verification Completed', 'KycVerification', $verification->id, null, [
                'bvn_verified' => $verification->bvn_verified,
                'nin_verified' => $verification->nin_verified,
                'bvn_request_id' => data_get($bvnResult, 'body.meta.request_id'),
                'nin_request_id' => data_get($ninResult, 'body.meta.request_id'),
            ]);

            return $verification;
        });

        return redirect()->route('admin.kyc.show', $verification)
            ->with('success', 'BVN and NIN checks completed. Review each result below.');
    }

    public function show(KycVerification $kycVerification)
    {
        $kycVerification->load('createdBy');

        return view('admin.kyc.show', [
            'verification' => $kycVerification,
            'bvnMessage' => data_get($kycVerification->bvn_response, 'body.message', 'No provider message returned.'),
            'ninMessage' => data_get($kycVerification->nin_response, 'body.message', 'No provider message returned.'),
            'bvnRequestId' => data_get($kycVerification->bvn_response, 'body.meta.request_id'),
            'ninRequestId' => data_get($kycVerification->nin_response, 'body.meta.request_id'),
            'bvnIdentity' => $this->identityFields($kycVerification->bvn_response),
            'ninIdentity' => $this->identityFields($kycVerification->nin_response),
            'maskedBvn' => $this->maskIdentifier($kycVerification->bvn),
            'maskedNin' => $this->maskIdentifier($kycVerification->nin),
            'bvnPhotoAvailable' => $this->photoData($kycVerification->bvn_response) !== null,
            'ninPhotoAvailable' => $this->photoData($kycVerification->nin_response) !== null,
        ]);
    }

    public function photo(KycVerification $kycVerification, string $type)
    {
        $result = match ($type) {
            'bvn' => $this->photoData($kycVerification->bvn_response),
            'nin' => $this->photoData($kycVerification->nin_response),
            default => null,
        };

        abort_if($result === null, 404);

        return response($result['bytes'], 200, [
            'Content-Type' => $result['mime'],
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    private function performCheck(callable $check): array
    {
        try {
            $response = $check();
        } catch (ConnectionException) {
            return [
                'http_status' => null,
                'verified' => false,
                'body' => ['message' => 'Could not connect to LumiID for this check.'],
            ];
        }

        $body = $response->json();
        if (! is_array($body)) {
            $body = ['message' => 'LumiID returned an invalid JSON response.'];
        }

        return [
            'http_status' => $response->status(),
            'verified' => $response->successful()
                && ($body['success'] ?? false) === true
                && data_get($body, 'summary.verified') === true,
            'body' => $body,
        ];
    }

    private function identityFields(array $result): array
    {
        $data = data_get($result, 'body.data', []);
        if (! is_array($data)) {
            return [];
        }

        $residence = is_array($data['residence'] ?? null) ? $data['residence'] : [];
        $address = collect([
            $data['address'] ?? null,
            $data['residential_address'] ?? null,
            $residence['address1'] ?? null,
            $residence['town'] ?? null,
            $residence['lga'] ?? null,
            $residence['state'] ?? null,
        ])->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->unique()
            ->implode(', ');

        return collect([
            'First name' => $data['firstname'] ?? $data['first_name'] ?? null,
            'Middle name' => $data['middlename'] ?? $data['middle_name'] ?? null,
            'Last name' => $data['lastname'] ?? $data['last_name'] ?? null,
            'Date of birth' => $data['birthdate'] ?? $data['date_of_birth'] ?? null,
            'Gender' => $data['gender'] ?? null,
            'Phone' => $data['phone'] ?? $data['phone_number'] ?? null,
            'Address' => $address !== '' ? $address : null,
        ])->filter(fn ($value) => is_string($value) || is_numeric($value))
            ->all();
    }

    private function photoData(array $result): ?array
    {
        $photo = data_get($result, 'body.data.photo');
        if (! is_string($photo) || trim($photo) === '') {
            return null;
        }

        $claimedMime = null;
        if (preg_match('/\Adata:(image\/(?:jpeg|png|webp));base64,([A-Za-z0-9+\/=\r\n]+)\z/i', trim($photo), $matches)) {
            $claimedMime = strtolower($matches[1]);
            $encoded = preg_replace('/\s+/', '', $matches[2]);
        } else {
            $encoded = preg_replace('/\s+/', '', trim($photo));
            if (! is_string($encoded) || ! preg_match('/\A[A-Za-z0-9+\/]*={0,2}\z/', $encoded)) {
                return null;
            }
        }

        if (! is_string($encoded)) {
            return null;
        }

        $bytes = base64_decode($encoded, true);
        if ($bytes === false || $bytes === '' || strlen($bytes) > 8 * 1024 * 1024) {
            return null;
        }

        $mime = match (true) {
            str_starts_with($bytes, "\xFF\xD8\xFF") => 'image/jpeg',
            str_starts_with($bytes, "\x89PNG\r\n\x1A\n") => 'image/png',
            substr($bytes, 0, 4) === 'RIFF' && substr($bytes, 8, 4) === 'WEBP' => 'image/webp',
            default => null,
        };

        if ($mime === null || ($claimedMime !== null && $claimedMime !== $mime)) {
            return null;
        }

        return ['bytes' => $bytes, 'mime' => $mime];
    }

    private function maskIdentifier(string $identifier): string
    {
        return str_repeat('*', max(0, strlen($identifier) - 4)).substr($identifier, -4);
    }
}
