@extends('layouts.frontend')

@section('title')
@if(!empty($blogcategory))
{{ $blogcategory->metatitle ?: $blogcategory->title }}
@else
Cancard Blog | Safety, Healthcare & Industrial Insights
@endif
@endsection

@section('metakeywords')
@if(!empty($blogcategory))
{{ $blogcategory->metakeywords ?? '' }}
@else

@endif
@endsection

@section('description')
@if(!empty($blogcategory))
{{ $blogcategory->metadescription ?? '' }}
@else
Read expert blogs on safety gear, healthcare equipment, PPE, and industrial solutions. Practical guides, tips, and insights for professionals and businesses.
@endif
@endsection

@push('styles')
<link href="{{ mix('css/blog-main.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    // Same hero image on /blog and /blog/category/{slug} — use site default (not per-category uploads)
    $heroCoverUrl = null;
    $heroImgAlt = !empty($blogcategory)
        ? (trim((string) ($blogcategory->banneralttext ?? '')) !== ''
            ? $blogcategory->banneralttext
            : (($blogcategory->metatitle ?: $blogcategory->title)))
        : 'Cancard Blog';

    foreach (['frontend/img/slide3.jpg', 'frontend/img/blog-hero-default.jpg'] as $blogHeroRelative) {
        if (file_exists(public_path($blogHeroRelative))) {
            $heroCoverUrl = asset($blogHeroRelative);
            break;
        }
    }

    $categoryLead = !empty($blogcategory) ? trim((string) ($blogcategory->shortdescription ?? '')) : null;
@endphp

<div class="blog-hub">
    <div class="blog-hub-hero-shell">
        <header class="blog-hub__hero blog-hub__hero--cover{{ $heroCoverUrl ? ' blog-hub__hero--has-image' : '' }}">
            @if ($heroCoverUrl)
                <div class="blog-hub__hero-bg">
                    <img src="{{ $heroCoverUrl }}" alt="{{ $heroImgAlt }}" loading="eager" decoding="async">
                </div>
            @endif
            <div class="blog-hub__hero-scrim" aria-hidden="true"></div>
            <div class="container blog-hub__hero-inner">
                <nav class="blog-hub__breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('homepage') }}">Home</a>
                    <span class="sep">/</span>
                    <a href="{{ route('blog') }}">Blog</a>
                    @if(!empty($blogcategory))
                        <span class="sep">/</span>
                        <span aria-current="page">{{ $blogcategory->title }}</span>
                    @endif
                </nav>

                <div class="row">
                    <div class="col-lg-10 col-xl-9">
                        <h1 class="blog-hub__title ps-banner__title text-white mb-0 pb-0">
                            @if(!empty($blogcategory))
                                {{ $blogcategory->title }}
                            @else
                                Cancard Blog
                            @endif
                        </h1>
                        @if (!empty($blogcategory))
                            @if ($categoryLead !== '')
                                <p class="blog-hub__lead service-heading-1 text-white mb-0">{{ $blogcategory->shortdescription }}</p>
                            @endif
                        @else
                            <p class="blog-hub__lead service-heading-1 text-white mb-0">
                                Empowering primary care physicians with expert tips, evidence-based strategies, and the latest medical advancements.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </header>
    </div>

    @if(!empty($blogcategory) && trim(strip_tags($blogcategory->description ?? '')) !== '')
        <section class="blog-hub__intro">
            <div class="container py-3 py-md-4">
                <div class="card border-0 shadow-sm rounded-lg" style="border: 1px solid #e2e8f0 !important;">
                    <div class="card-body px-3 px-md-4 py-3">
                        <div class="small text-body mb-0">{!! $blogcategory->description !!}</div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <div class="container blog-hub__main">
        <div class="row blog-hub-layout-row align-items-start">
            <div class="col-lg-8">
                <div class="row blog-hub-grid align-items-stretch">
                    @forelse ($news as $newsdetail)
                        @php
                            $imgExists = $newsdetail->bannerimage && Storage::disk()->exists('/uploads/news/' . $newsdetail->bannerimage);
                            $imgTitle = $newsdetail->bannerimagealttext ?: $newsdetail->title;
                        @endphp
                        <div class="col-12 col-md-6 mb-4 d-flex">
                            <article class="blog-hub-card w-100{{ $imgExists ? ' blog-hub-card--has-media' : '' }}">
                                @if ($imgExists)
                                    <a href="{{ route('blogdetail', $newsdetail->slug) }}" class="blog-hub-card__media">
                                        <img src="{{ Storage::disk()->url('uploads/news/' . $newsdetail->bannerimage) }}" alt="{{ $imgTitle }}">
                                    </a>
                                @endif
                                <div class="blog-hub-card__body d-flex flex-column flex-grow-1">
                                    <div class="blog-hub-card__meta">
                                        {{ date('M j, Y', strtotime($newsdetail->created_at)) }}
                                    </div>
                                    <h2 class="blog-hub-card__title pt-0">
                                        <a href="{{ route('blogdetail', $newsdetail->slug) }}">{{ $newsdetail->title }}</a>
                                    </h2>
                                    <div class="blog-hub-card__excerpt">
                                        {{ Str::words(strip_tags($newsdetail->description ?? ''), 16, ' …') }}
                                    </div>
                                    <a href="{{ route('blogdetail', $newsdetail->slug) }}" class="blog-hub-card__link mt-auto pt-1">
                                        Continue reading
                                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="blog-hub-empty">
                                <p class="mb-0 font-weight-semibold text-dark">No articles match your filters.</p>
                                <p class="small mb-0 mt-2">Try another topic or clear search.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if ($news->hasPages())
                    <div class="blog-hub-pagination pt-2 pb-2">
                        {!! $news->appends(request()->query())->onEachSide(2)->links('pagination::bootstrap-custom', ['rounded' => true]) !!}
                    </div>
                @endif
            </div>

            <div class="col-lg-4 blog-hub-sidebar-col sticky-top">
                @include('frontend.blog.partials.blog-sidebar')
            </div>
        </div>
    </div>
</div>
@endsection
