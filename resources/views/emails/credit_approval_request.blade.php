@component('mail::message')
    # Credit Approval Request

    @if (!empty($data['has_revoke_flag']))
        @component('mail::panel')
            **RED FLAG WARNING:** This customer was previously revoked on {{ $data['revoked_date'] ?? 'a previous date' }}.
            Please review carefully before granting credit approval.
        @endcomponent
    @endif

    {{ $data['real_name'] }} ({{ $data['real_email'] }}) has submitted a credit approval request to pay via Purchase Order.

    ### Account Information:

    @if (!empty($data['customerno']))
        - **Customer Number:** {{ $data['customerno'] }}
    @endif

    ### Application Details:
    - **Company Name:** {{ $data['company_name'] ?? 'N/A' }}
    - **Title:** {{ !empty($data['title']) ? $data['title'] : 'N/A' }}
    - **Email:** {{ $data['email'] ?? 'N/A' }}
    - **Phone:** {{ $data['phone'] ?? 'N/A' }}
    - **Role:** {{ !empty($data['role']) ? $data['role'] : 'N/A' }}
    - **Billing Address:** {{ $data['billing_address'] ?? ($data['address'] ?? 'N/A') }}

    @if (!empty($data['orderno']))
        ### Order Information:
        - **Order Number:** {{ str_starts_with($data['orderno'], '#') ? $data['orderno'] : '#' . $data['orderno'] }}
        - **Order Total:** {{ $data['order_total'] ?? '' }}
    @endif

    @component('mail::button', ['url' => route('admin.credit-approvals.index')])
        Review Credit Approvals in Admin
    @endcomponent

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
