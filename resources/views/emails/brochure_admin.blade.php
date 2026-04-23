@component('mail::message')
# New Brochure Request

A new brochure has been requested for **{{ $product->productname }}**.

### User Details:
- **Name:** {{ $name }}
- **Email:** {{ $email }}
- **Contact No:** {{ $contact_no ?? 'N/A' }}
- **Company Name:** {{ $company_name ?? 'N/A' }}
- **Requested Language:** {{ $lang == 'en' ? 'English' : 'French' }}

@component('mail::button', ['url' => route('productdetail', $product->slug)])
View Product
@endcomponent

Best regards,<br>
{{ config('app.name') }}
@endcomponent
