@php
    $activeTopicSlug = request()->routeIs('blogcategory') ? request()->route('slug') : null;
    $shareUrl = url()->current();
@endphp
<aside class="blog-hub-sidebar" aria-label="Blog sidebar">
    <div class="blog-hub-panel">
        <header class="blog-hub-panel__masthead bg-primary">
            <span class="blog-hub-panel__masthead-label">Explore</span>
        </header>

        <section class="blog-hub-panel__section blog-hub-panel__section--search blog-hub-search" aria-labelledby="blog-hub-h-search">
            <h2 id="blog-hub-h-search" class="blog-hub-panel__title">
                <span class="blog-hub-panel__title-icon" aria-hidden="true"><i class="fa fa-search"></i></span>
                Search
            </h2>
            <form action="{{ route('blog') }}" method="GET" class="blog-hub-search__form">
                <div class="input-group blog-hub-search__group">
                    <input type="text" name="search" class="form-control blog-hub-search__input" placeholder="Search articles…" value="{{ request('search') }}" aria-label="Search blog">
                    <div class="input-group-append">
                        <button class="btn blog-hub-search__submit btn-sm" type="submit" aria-label="Submit search">
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <section class="blog-hub-panel__section blog-hub-panel__section--topics" aria-labelledby="blog-hub-h-topics">
            <h2 id="blog-hub-h-topics" class="blog-hub-panel__title">
                <span class="blog-hub-panel__title-icon" aria-hidden="true"><i class="fa fa-tags"></i></span>
                Topics
            </h2>
            <nav class="blog-hub-topics" aria-label="Blog topics">
                <a href="{{ route('blog') }}" class="blog-hub-topic-tag {{ $activeTopicSlug === null ? 'is-active' : '' }}">All posts</a>
                @foreach ($blogcategories as $topic)
                    <a href="{{ route('blogcategory', $topic->slug) }}" class="blog-hub-topic-tag {{ $activeTopicSlug === $topic->slug ? 'is-active' : '' }}">{{ $topic->title }}</a>
                @endforeach
            </nav>
        </section>

        <section class="blog-hub-panel__section blog-hub-panel__section--share" aria-labelledby="blog-hub-h-share">
            <h2 id="blog-hub-h-share" class="blog-hub-panel__title">
                <span class="blog-hub-panel__title-icon" aria-hidden="true"><i class="fa fa-share-alt"></i></span>
                Share
            </h2>
            <div class="blog-hub-share__icons">
                <a class="blog-hub-share__btn blog-hub-share__btn--facebook" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                <a class="blog-hub-share__btn blog-hub-share__btn--twitter" href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode('Cancard Blog') }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X / Twitter"><i class="fab fa-twitter"></i></a>
                <a class="blog-hub-share__btn blog-hub-share__btn--linkedin" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a class="blog-hub-share__btn blog-hub-share__btn--whatsapp" href="https://api.whatsapp.com/send?text={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a class="blog-hub-share__btn blog-hub-share__btn--email" href="mailto:?subject={{ rawurlencode('Cancard Blog') }}&body={{ rawurlencode($shareUrl) }}" aria-label="Share by email"><i class="fas fa-envelope"></i></a>
                <a class="blog-hub-share__btn blog-hub-share__btn--copy blog-hub-copy-link" href="#" data-url="{{ e($shareUrl) }}" aria-label="Copy link to clipboard"><i class="far fa-copy"></i></a>
            </div>
        </section>
    </div>
    <div class="blog-hub-panel mt-4">
        <header class="blog-hub-panel__masthead bg-primary">
            <span class="blog-hub-panel__masthead-label">Contact Us</span>
        </header>

        <section class="blog-hub-panel__section blog-hub-panel__section--contact">
            <div class="contactform">
                @if ($errors->any())
                    <div class="alert alert-danger p-2 mb-3">
                        <ul class="mb-0 pl-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="post" action="{{ route('blog.contactrequest') }}" id="blog-contact-form" class="blog-hub-contact-form">
                    @csrf
                    <div class="form-group mb-3">
                        <input class="form-control rounded-md" type="text" name="fullname" placeholder="Your name*" value="{{old('fullname')}}" required>
                        @error('fullname')
                        <span class="text-danger small">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <input type="email" class="form-control rounded-md @error('email') is-invalid @enderror"
                               placeholder="Your email*" id="blog_email" name="email"
                               value="{{ old('email') }}" required>
                        @error('email')
                        <span class="text-danger small">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <input class="form-control rounded-md @error('phoneno') is-invalid @enderror"
                               type="tel" name="phoneno" placeholder="Your Phone*"
                               value="{{ old('phoneno') }}" required>
                        @error('phoneno')
                        <span class="text-danger small">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <textarea class="form-control rounded-md textarea @error('message') is-invalid @enderror"
                                  name="message" placeholder="Your message*"
                                  style="height: 100px;" required>{{ old('message') }}</textarea>
                        @error('message')
                        <span class="text-danger small">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                    </div>
                    @error('g-recaptcha-response')
                    <div class="mb-3 text-center">
                        <span class="text-danger small">
                            <strong>{{ $message }}</strong>
                        </span>
                    </div>
                    @enderror

                    <div class="form-group mb-0">
                        <button type="submit" class="btn btn-primary rounded-md btn-block btn-submit mb-2" id="blog-submit-btn">Submit</button>
                        <p class="text-center small mb-0" style="font-size: 11px; line-height: 1.4;">By submitting this form, you agree to {{ config('app.name') }} <a href="{{ route('privacypolicy') }}" target="_blank">Privacy Policy</a></p>
                    </div>
                </form>
            </div>
        </section>
    </div>
</aside>

@push('scripts')
<script>
$(function () {
    $(document).on('click', '.blog-hub-copy-link', function (e) {
        e.preventDefault();
        var url = $(this).data('url');
        if (!url) {
            if (typeof toastr !== 'undefined') toastr.error('No link to copy');
            return;
        }
        function ok() {
            if (typeof toastr !== 'undefined') toastr.success('Link copied to clipboard');
        }
        function fail() {
            if (typeof toastr !== 'undefined') toastr.error('Could not copy link');
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(ok).catch(function () {
                fallbackCopy(url, ok, fail);
            });
            return;
        }
        fallbackCopy(url, ok, fail);
    });

    function fallbackCopy(text, onOk, onFail) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        document.body.appendChild(ta);
        ta.select();
        try {
            if (document.execCommand('copy')) onOk();
            else onFail();
        } catch (err) {
            onFail();
        }
        document.body.removeChild(ta);
    }
});
</script>
@endpush

@push('scripts')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
{!! JsValidator::formRequest('App\Http\Requests\Frontend\BlogContactFormRequest', '#blog-contact-form') !!}
@endpush
