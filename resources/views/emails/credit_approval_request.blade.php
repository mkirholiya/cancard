@component('mail::message')
# Credit Approval Request

@if(!empty($data['has_revoke_flag']))
@component('mail::panel')
**RED FLAG WARNING:** This customer was previously revoked on {{ $data['revoked_date'] ?? 'a previous date' }}. Please review carefully before granting credit approval.
@endcomponent
@endif

A customer has submitted a credit approval request to pay via Purchase Order.

### Application Details:
- **Company Name:** {{ $data['company_name'] ?? 'N/A' }}
- **Contact Name:** {{ $data['contact_name'] ?? 'N/A' }}
@if(!empty($data['title']))
- **Title:** {{ $data['title'] }}
@endif
@if(!empty($data['role']))
- **Role:** {{ $data['role'] }}
@endif
- **Email:** {{ $data['email'] ?? 'N/A' }}
- **Phone:** {{ $data['phone'] ?? 'N/A' }}
- **Customer Number:** {{ $data['customerno'] ?? 'N/A' }}

### Billing Address:
{{ $data['billing_address'] ?? ($data['address'] ?? 'N/A') }}

@if(!empty($data['orderno']))
### Order Information:
- **Order Number:** #{{ $data['orderno'] }}
- **Order Total:** {{ $data['order_total'] ?? '' }}
@endif

@component('mail::button', ['url' => route('admin.credit-approvals.index')])
Review Credit Approvals in Admin
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
