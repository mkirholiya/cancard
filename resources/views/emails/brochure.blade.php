@component('mail::message')
# Brochure Request for {{ $product->productname }}

Hello {{ $name }},

Thank you for your interest in **{{ $product->productname }}**. We have attached the requested **{{ $lang == 'en' ? 'English' : 'French' }} brochure** to this email.

If you have any questions or would like to request a quote, please feel free to reach out to us.

@component('mail::button', ['url' => route('productdetail', $product->slug)])
View Product Details
@endcomponent

Best regards,<br>
{{ config('app.name') }}
@endcomponent
