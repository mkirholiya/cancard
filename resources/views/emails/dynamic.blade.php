@include('emails.layouts.master', [
    'subject' => $subject ?? config('app.name', 'Cancard'),
    'content' => $content ?? '',
    'preheader' => $preheader ?? null,
])
