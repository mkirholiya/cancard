@component('mail::message')
# Credit Approval Confirmed

Hello **{{ $customerName }}**,

We are pleased to inform you that your credit approval request for **{{ $companyName }}** has been **approved** by the {{ config('app.name') }} team!

Your account is now authorized to place orders using the **Purchase Order** payment method at checkout.

If you have any questions or require assistance with your orders, please reply to this email or contact us at [sales@cancard.com](mailto:sales@cancard.com).

Thanks & Regards,<br>
**{{ config('app.name') }}**
@endcomponent
