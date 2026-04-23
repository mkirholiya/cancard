@component('mail::message')
# Brochure for {{ $product->productname }}

Dear Customer,

Thank you for your interest in our products. As requested, we have attached the **{{ $lang == 'en' ? 'English' : 'French' }} brochure** for **{{ $product->productname }}** to this email.

If you have any further questions or would like to request a quote, please feel free to contact us.

@component('mail::button', ['url' => route('productdetail', $product->slug)])
View Product Online
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
