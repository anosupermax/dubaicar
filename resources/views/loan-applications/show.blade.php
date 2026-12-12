@extends('layouts.app')
@section('title','Loan Application ' . $application->reference)
@section('content')
<div class="flex items-center justify-between flex-wrap gap-3 mb-4">
  <div>
    <a href="{{ route('loan-applications.index') }}" class="text-sm text-blue-600 font-bold">← All applications</a>
    <h1 class="text-xl font-black mt-1">{{ $application->reference }}</h1>
    <p class="text-sm text-slate-500">Submitted {{ $application->created_at->format('M d, Y \a\t H:i') }}</p>
  </div>
  @php
    $badge = match($application->status) {
      'Approved' => 'bg-green-100 text-green-700',
      'Declined' => 'bg-red-100 text-red-700',
      'KYC In Progress' => 'bg-amber-100 text-amber-700',
      'Contacted' => 'bg-blue-100 text-blue-700',
      default => 'bg-slate-100 text-slate-600',
    };
  @endphp
  <span class="badge {{ $badge }} text-sm px-3 py-1">{{ $application->status }}</span>
</div>

<div class="grid lg:grid-cols-3 gap-4">
  <div class="lg:col-span-2 space-y-4">
    <div class="card">
      <h2 class="font-bold mb-3">Personal Information</h2>
      <div class="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
        @foreach([
          ['Full name', $application->full_name],
          ['Phone', $application->phone],
          ['Email', $application->email],
          ['Date of birth', $application->dob?->format('M d, Y')],
          ['Marital status', $application->marital_status],
          ['NIN', $application->nin],
          ['BVN', $application->bvn],
          ['Applicant type', $application->applicant_type],
          ['Home address', $application->home_address],
          ['Office / business address', $application->office_address],
        ] as $row)
        <div><p class="text-[11px] uppercase tracking-wide text-slate-400 font-bold">{{ $row[0] }}</p><p class="font-medium">{{ $row[1] ?: '—' }}</p></div>
        @endforeach
      </div>
    </div>

    <div class="card">
      <h2 class="font-bold mb-3">Employment / Business & Car Interest</h2>
      <div class="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
        @foreach([
          ['Employer / business', $application->employer_name],
          ['Job title / nature of business', $application->job_title],
          ['Net monthly income', $application->net_monthly_income ? '₦' . number_format((float) $application->net_monthly_income, 2) : null],
          ['Selected car', $application->car_interest],
          ['Selected car price', $application->loan_car_price_kobo ? '₦' . number_format($application->loan_car_price_kobo / 100, 2) : null],
        ] as $row)
        <div><p class="text-[11px] uppercase tracking-wide text-slate-400 font-bold">{{ $row[0] }}</p><p class="font-medium">{{ $row[1] ?: '—' }}</p></div>
        @endforeach
      </div>
    </div>

    <div class="card">
      <h2 class="font-bold mb-3">Next of Kin</h2>
      <div class="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
        @foreach([
          ['Name', $application->next_of_kin_name],
          ['Phone', $application->next_of_kin_phone],
          ['Email', $application->next_of_kin_email],
          ['Relationship', $application->next_of_kin_relationship],
          ['Address', $application->next_of_kin_address],
        ] as $row)
        <div><p class="text-[11px] uppercase tracking-wide text-slate-400 font-bold">{{ $row[0] }}</p><p class="font-medium">{{ $row[1] ?: '—' }}</p></div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="space-y-4">
    <div class="card">
      <h2 class="font-bold mb-3">Documents</h2>
      @php
        $documents = [
          'passport_photo' => ['Passport photograph (optional)', $application->passport_photo_path],
          'id_document' => ['Government-issued ID / NIN slip', $application->id_document_path],
          'utility_bill' => ['Recent utility bill', $application->utility_bill_path],
          'bank_statement' => ['6-month personal statement', $application->bank_statement_path],
        ];
        if ($application->applicant_type === 'Salary Earner') {
          $documents['employment_letter'] = ['Employment / offer letter', $application->employment_letter_path];
          $documents['office_id_card'] = ['Office ID card', $application->office_id_card_path];
          $documents['pay_slip'] = ['3-month pay slip', $application->pay_slip_path];
        } else {
          $documents['business_bank_statement'] = ['6-month business statement', $application->business_bank_statement_path];
          $documents['cac_certificate'] = ['CAC certificate', $application->cac_certificate_path];
          $documents['cac_form2'] = ['CAC Form 2', $application->cac_form2_path];
          $documents['cac_form7'] = ['CAC Form 7', $application->cac_form7_path];
          if ($application->cac_documents_path) {
            $documents['cac_documents'] = ['Legacy CAC documents', $application->cac_documents_path];
          }
        }
      @endphp
      <ul class="space-y-2 text-sm">
        @foreach($documents as $field => $doc)
        <li class="flex items-center justify-between gap-3">
          <span>{{ $doc[0] }}</span>
          @if($doc[1])
          <a href="{{ route('loan-applications.document', [$application, $field]) }}" class="btn bg-blue-600 text-white !py-1.5 !px-3 text-xs">Download</a>
          @else
          <span class="text-xs text-slate-400">Not provided</span>
          @endif
        </li>
        @endforeach
      </ul>
    </div>

    @if(in_array(auth()->user()?->role, ['owner', 'accountant']))
    <div class="card">
      <h2 class="font-bold mb-3">Update Application</h2>
      <form method="POST" action="{{ route('loan-applications.status', $application) }}" class="space-y-3">
        @csrf
        <div>
          <label class="lbl">Status</label>
          <select name="status" class="input">
            @foreach(['New','Contacted','KYC In Progress','Approved','Declined'] as $st)
            <option value="{{ $st }}" @selected($application->status === $st)>{{ $st }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="lbl">Internal notes</label>
          <textarea name="admin_notes" rows="5" class="input" placeholder="KYC outcome, follow-up notes…">{{ $application->admin_notes }}</textarea>
        </div>
        <button class="btn bg-blue-600 text-white w-full justify-center">Save Update</button>
      </form>
    </div>
    @elseif($application->admin_notes)
    <div class="card">
      <h2 class="font-bold mb-2">Internal Notes</h2>
      <p class="text-sm text-slate-600 whitespace-pre-line">{{ $application->admin_notes }}</p>
    </div>
    @endif

    @php
      $whatsapp = preg_replace('/\D/', '', $application->phone);
      $whatsapp = str_starts_with($whatsapp, '0') ? '234' . substr($whatsapp, 1) : $whatsapp;
    @endphp
    <div class="card text-sm">
      <h2 class="font-bold mb-2">Quick Actions</h2>
      <div class="flex flex-col gap-2">
        @if(auth()->user()?->role === 'owner')
        <a href="{{ route('admin.kyc.from-loan-application', $application) }}" class="btn bg-blue-600 text-white justify-center">Continue with KYC</a>
        @endif
        <a href="tel:{{ $application->phone }}" class="btn bg-slate-100 justify-center">📞 Call applicant</a>
        <a href="mailto:{{ $application->email }}" class="btn bg-slate-100 justify-center">✉️ Email applicant</a>
        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="btn bg-green-600 text-white justify-center">💬 WhatsApp</a>
        <a href="https://wa.me/?text={{ rawurlencode('Dubai Car Clinic loan application '.$application->reference.' for '.$application->full_name.'. This secure PDF link expires in 7 days: '.$shareUrl) }}" target="_blank" rel="noopener noreferrer" class="btn bg-green-600 text-white justify-center">📄 Share application PDF on WhatsApp</a>
      </div>
    </div>
  </div>
</div>
@endsection
