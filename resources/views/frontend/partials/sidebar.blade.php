<style>
    .blog-hero-title {
        font-size: 38px;
        font-weight: 700;
        line-height: 1.2;
        color: #0958a3;
    }
    .blog-serach {
        background: #f0f0f0 !important;
        border: unset !important;
        font-size: 18px !important;
        border-radius: 12px !important;
        overflow: hidden;
    }
    .blog-serach::placeholder {
        font-size: 18px !important;
    }
    #button-addon2 {
        border:unset !important;
    }
    .blog-sidebar-item .card {
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 12px;
    }
    .blog-sidebar-item .list-group-item {
        border: none;
    }

    .blog-sidebar.sticky-top {
        position: -webkit-sticky;
        position: sticky;
        top: 150px;
        z-index: 1;
    }

    .blog-category.active {
        text-decoration: underline;
    }
</style>
<div class="blog-sidebar px-4 sticky-topx">
    <div class="pb-2 pb-md-3 mb-2 mb-md-3 pt-2 pt-md-3 ">
        <div class="blog-sidebar-item mb-2 mb-md-4">
            <form action="{{ route('blog') }}" method="GET">
                <div class="input-group blog-serach">
                    <input type="text" name="search" class="form-control blog-serach" placeholder="Search..." aria-label="Search" aria-describedby="button-addon2" value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn" type="submit" id="button-addon2">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        @if (isset($latestblogs) && $latestblogs->count() > 0)
            <div class="blog-sidebar-item mb-2 mb-md-4">
                <div class="card p-3">
                    <div class="">
                        <h4 class="text-center">Latest Blog</h4>
                        <div class="text-center pb-3">
                            <img decoding="async" width="800" height="1" src="{{ asset('assets/images/line.png') }}" alt="Explore Categories" style="width: 80px;height: 4px;margin: auto;">
                        </div>
                        <ul class="list-group">
                            @foreach ($latestblogs as $latestblog)
                                <li class="list-group-item border-0 pt-0 pb-3">
                                    <a href="{{ route('blogdetail', $latestblog->slug) }}">
                                        <img class="img-fluid" src="{{ Storage::disk()->url('uploads/news/' . $latestblog->bannerimage) }}" alt="{{ $latestblog->title }}">
                                        <p>{{ $latestblog->title }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="blog-sidebar-item mb-2 mb-md-4">
            <div class="card p-3">
                <div class="">
                    <h4 class="text-center">Explore Topics</h4>
                    <div class="text-center pb-3">
                        <img decoding="async" width="800" height="1" src="{{ asset('assets/images/line.png') }}" alt="Explore Categories" style="width: 80px;height: 4px;margin: auto;">
                    </div>
                    <ul class="list-group">
                        @foreach ($blogcategories as $blogcategory)
                            <li class="list-group-item border-0 pt-0 pb-3">
                                <i class="fa fa-angle-right fa-fw"></i>
                                <a class="blog-category {{ $blogcategory->slug == request()->slug ? 'active' : '' }}" href="{{ route('blogcategory', $blogcategory->slug) }}">{{ $blogcategory->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="blog-sidebar-item mb-2 mb-md-4">
            <div class="card p-3">
                <div class="">
                    <h4 class="text-center">Share</h4>
                    <div class="text-center pb-3">
                        <img decoding="async" width="800" height="1" src="{{ asset('assets/images/line.png') }}" alt="Explore Categories" style="width: 80px;height: 4px;margin: auto;">
                    </div>

                    <ul class="list-inline text-center">
                        <li class="list-inline-item">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank">
                                <i class="fab fa-facebook-f fa-fw h5 text-primary"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}" target="_blank">
                                <i class="fab fa-x-twitter fa-fw h5 text-primary"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current() }}" target="_blank">
                                <i class="fab fa-linkedin fa-fw h5 text-primary"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://api.whatsapp.com/send?text={{ url()->current() }}" target="_blank">
                                <i class="fab fa-whatsapp fa-fw h5 text-primary"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="mailto:?subject=Check this out&body={{ url()->current() }}" target="_blank">
                                <i class="fas fa-envelope fa-fw h5 text-primary"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="#" class="copy-to-clipboard" data-url="{{ url()->current() }}" title="Copy Link">
                                <i class="far fa-copy fa-fw h5 text-primary"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$('.copy-to-clipboard').click(function(e) {
    e.preventDefault();
    var url = $(this).data('url');
    navigator.clipboard.writeText(url).then(function() {
        // Show success message
        toastr.success('Link copied to clipboard!');
    }, function(err) {
        // Fallback for older browsers
        const textArea = document.createElement("textarea");
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            toastr.success('Link copied to clipboard!');
        } catch (err) {
            toastr.error('Failed to copy link');
        }
        document.body.removeChild(textArea);
    });
});
</script>
