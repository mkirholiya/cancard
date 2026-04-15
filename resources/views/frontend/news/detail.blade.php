@extends('layouts.frontend')

@section('title', $newsdetail->metatitle ?: $newsdetail->title)

@section('metakeywords', $newsdetail->metakeywords ?: '')

@section('description', $newsdetail->metadescription ?: '')

@push('styles')
<link href="{{ mix('css/blog-main.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $articleBannerExists = !empty($newsdetail->bannerimage)
        && Storage::disk()->exists('/uploads/news/' . $newsdetail->bannerimage);

    $featuredImgUrl = null;
    if ($articleBannerExists) {
        $featuredImgUrl = Storage::disk()->url('uploads/news/' . $newsdetail->bannerimage);
    }

    $mastheadCoverUrl = $featuredImgUrl;
    if (!$mastheadCoverUrl) {
        foreach (['frontend/img/slide3.jpg', 'frontend/img/blog-hero-default.jpg'] as $blogHeroRelative) {
            if (file_exists(public_path($blogHeroRelative))) {
                $mastheadCoverUrl = asset($blogHeroRelative);
                break;
            }
        }
    }

    $heroImgAlt = !empty($newsdetail->bannerimagealttext)
        ? $newsdetail->bannerimagealttext
        : $newsdetail->title;
@endphp

<div class="blog-hub">
    <div class="blog-hub-hero-shell">
    </div>

    <div class="container blog-hub__main">
        <header class="blog-hub-detail__page-head">
            <nav class="blog-hub-detail__breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('homepage') }}">Home</a>
                <span class="sep">/</span>
                <a href="{{ route('blog') }}">Blog</a>
                <span class="sep">/</span>
                <span aria-current="page">{{ $newsdetail->title }}</span>
            </nav>
            <h1 class="blog-hub-detail__page-title">{{ $newsdetail->title }}</h1>
        </header>

        <div class="row blog-hub-layout-row align-items-start">
            <div class="col-lg-8">
                @if ($articleBannerExists && $featuredImgUrl)
                    <figure class="blog-hub-detail__featured">
                        <img
                            src="{{ $featuredImgUrl }}"
                            alt="{{ $heroImgAlt }}"
                            loading="lazy"
                            decoding="async"
                        >
                    </figure>
                @endif

                <article class="blog-hub-card blog-hub-detail__card">
                    <div class="blog-hub-card__body blog-hub-detail__card-body">
                        <div class="blog-hub-detail__meta">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="flex-shrink-0" style="width: 16px; height: 16px; color: var(--bh-accent);" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <time datetime="{{ date('c', strtotime($newsdetail->created_at)) }}">{{ formatDate($newsdetail->created_at) }}</time>
                        </div>

                        <div class="blog-hub-detail__body blog-description">
                            {!! $newsdetail->description !!}
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-4 blog-hub-sidebar-col sticky-top">
                @include('frontend.blog.partials.blog-sidebar')
            </div>
        </div>

        @if (isset($latestblogs) && $latestblogs->count() > 0)
            <div class="row">
                <div class="col-lg-12">
                    <section class="blog-hub-detail__latest pt-2" aria-labelledby="blog-detail-latest-heading">
                        <h2 id="blog-detail-latest-heading" class="blog-hub-detail__latest-title">
                            <span class="blog-hub-detail__latest-title-icon" aria-hidden="true"><i class="fa fa-newspaper"></i></span>
                            Latest blog
                        </h2>
                        <div class="blog-hub-detail__latest-cards row">
                            @foreach ($latestblogs as $latestblog)
                                @php
                                    $latestImgOk = !empty($latestblog->bannerimage)
                                        && Storage::disk()->exists('/uploads/news/' . $latestblog->bannerimage);
                                @endphp
                                <div class="blog-hub-detail__latest-item col-lg-6">
                                    <a href="{{ route('blogdetail', $latestblog->slug) }}" class="blog-hub-detail__latest-card">
                                        <span class="blog-hub-detail__latest-card-title">{{ $latestblog->title }}</span>
                                        @if ($latestImgOk)
                                            <span class="blog-hub-detail__latest-card-media">
                                                <img
                                                    src="{{ Storage::disk()->url('uploads/news/' . $latestblog->bannerimage) }}"
                                                    alt=""
                                                    loading="lazy"
                                                    decoding="async"
                                                >
                                            </span>
                                        @endif
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('markup')
    @if (!empty($newsdetail->markup))
    <script type="application/ld+json">
        {!! $newsdetail->markup !!}
    </script>
    @endif
@endpush
