@extends('layouts.frontend')

@section('title', $newsdetail->metatitle ?: $newsdetail->title)

@section('metakeywords', $newsdetail->metakeywords ?: '')

@section('description', $newsdetail->metadescription ?: '')

@section('content')

<div class="maininnerpage container newsarea">
    <section class="newsevents-block">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-md-4">
                @include('frontend.partials.sidebar', compact('blogcategories','latestblogs'))
            </div>

            {{-- Main Content --}}
            <div class="col-md-8">
                <div class="ne-list-block">
                    <div class="ne-details-item-block">
                        <div class="ne-item-content-block">

                            <h1 class="newsinner-title">{{ $newsdetail->title }}</h1>

                            @php
                                $imageExists = $newsdetail->bannerimage
                                    && Storage::disk('public')->exists("uploads/news/{$newsdetail->bannerimage}");

                                $imgTitle = $newsdetail->bannerimagealttext ?: $newsdetail->title;
                            @endphp

                            {{-- Banner Image --}}
                            @if ($imageExists)
                                <div class="ne-item-img-block">
                                    <img src="{{ asset('storage/uploads/news/' . $newsdetail->bannerimage) }}"
                                        alt="{{ $imgTitle }}" />
                                </div>
                            @endif

                            {{-- News Date --}}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#0958a3" class="size-6" style="width: 16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span class="newsdate">{{ formatDate($newsdetail->created_at) }}</span>

                            <div class="blog-description">
                                {{-- Description --}}
                                {!! $newsdetail->description !!}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('markup')
    <!-- json Ld -->
    @if (!empty($newsdetail->markup))
    <script type="application/ld+json">
        {!! $newsdetail->markup !!}
    </script>
    @endif
@endpush
