@extends('layouts.frontend')

@section('title', $blogcategory->metatitle ? $blogcategory->metatitle : $blogcategory->title)

@section('metakeywords', $blogcategory->metakeywords ?? '')

@section('description', $blogcategory->metadescription ?? '')

@section('content')
    <style>
        .blog-hero-title {
            font-size: 38px;
            font-weight: 700;
            line-height: 1.2;
            color: #0958a3;
        }

        li.page-item {
            width: 32px;
            text-align: center;
        }
        li.page-item a {
            width: 32px;
            text-align: center;
        }
        .page-item.active .page-link {
            background-color: #0958a3;
            border-color: #0958a3;
        }
        .page-link {
            color: #0958a3;
        }
        .page-link:hover {
            color: #0958a3;
        }
    </style>

    <!-- Original Blog Header with Category Image -->
    <div class="maininnerpage">
        <div class="container-fluid px-0">
            <div class="row no-gutters align-items-stretch">
                <div class="col-md-6 d-flex align-items-center justify-content-center justify-content-md-start px-3 px-md-5" style="background-image: radial-gradient(at bottom, #F7F5E4 40%, #d7f0fe 80%)">
                    <div class="text-center text-md-start">
                        <h1 class="blog-hero-title mb-0 mb-md-3">{{ $blogcategory->title }}</h1>
                        @if($blogcategory->shortdescription)
                            <p class="mb-0" style="color: #0958a3">{{ $blogcategory->shortdescription }}</p>
                        @else
                            <p class="mb-0" style="color: #0958a3">Empowering primary care physicians with expert tips, <br class="d-none d-md-inline" />evidence-based strategies,
                            and the latest medical advancements.</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="blog-hero-images h-100">
                        <div class="blog-hero-img h-100">
                            @php
                                $bannerImage = $blogcategory->categoryimage ? Storage::disk()->url('uploads/category/' . $blogcategory->categoryimage) : asset('frontend/img/slide3.jpg');
                                $bannerAlt = $blogcategory->categoryimagealttext ?: ($blogcategory->metatitle ?: $blogcategory->title);
                            @endphp
                            <img src="{{ $bannerImage }}" alt="{{ $bannerAlt }}" style="object-fit: cover;width: 100%;height: 250px;min-height: 200px;" class="d-md-none">
                            <img src="{{ $bannerImage }}" alt="{{ $bannerAlt }}" style="object-fit: cover;width: 100%;height: 100%;" class="d-none d-md-block">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Description -->
    @if($blogcategory->description)
        <div class="container py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            {!! $blogcategory->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Blog Posts -->
    <div class="container newspage newsinnerpage py-2 py-md-4">
        <div class="row">
            <div class="col-md-4">
                @include('frontend.partials.sidebar', compact('blogcategories'))
            </div>
            <div class="col-md-8">
                <div class="">
                    @forelse ($news as $newsdetail)
                        <div class="ne-list-item-block p-3 p-md-4 mb-3 mb-md-4">
                            <?php $exists = Storage::disk()->exists('/uploads/news/' . $newsdetail->bannerimage); ?>
                            <?php
                            if ($newsdetail->bannerimagealttext != '') {
                                $imgtitle = $newsdetail->bannerimagealttext;
                            } else {
                                $imgtitle = $newsdetail->title;
                            }
                            ?>
                            @if ($exists && $newsdetail->bannerimage != null)
                                <div class="ne-item-img-block">
                                    <a href="{{ route('blogdetail', $newsdetail->slug) }}" class="newsinner-title">
                                        <img src="{{ Storage::disk()->url('uploads/news/' . $newsdetail->bannerimage) }}"
                                            alt="{{ $imgtitle }}" />
                                    </a>
                                </div>
                            @endif
                            <div class="ne-item-content-block">
                                <span class="newsdate">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#0958a3" class="size-6" style="width: 16px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    {{ date('F d, Y', strtotime($newsdetail->created_at)) }}
                                </span>
                                <a href="{{ route('blogdetail', $newsdetail->slug) }}" class="newsinner-title">
                                    <h5 class="newsinner-title">{{ $newsdetail->title }}</h5>
                                </a>
                                {!! Str::words($newsdetail->description, 20, ' ...') !!}
                                <div class="">
                                    <a href="{{ route('blogdetail', $newsdetail->slug) }}" class="btn btn-primary rounded-pill">Read More »</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="ne-list-item-block p-3 p-md-4 mb-3 mb-md-4">
                            <div class="ne-item-content-block">
                                <span class="newsdate">No posts found in this category</span>
                            </div>
                        </div>
                    @endforelse

                    {{ $news->links('vendor.pagination.bootstrap-custom') }}

                </div>
            </div>
        </div>
    </div>
@endsection
