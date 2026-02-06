@extends('frontend.mainmaster')
@section('title', $newsdetail->metatitle != '' ? $newsdetail->metatitle : $newsdetail->title)

@section('metakeywords', $newsdetail->metakeywords ?? '')

@section('description', $newsdetail->metadescription ?? '')
@section('content')
    <div class="maininnerpage">
        <div class="inner-title-background newsdetail-background">
            <h1 class="service-heading">
                News Detail
            </h1>
        </div>
    </div>
    <div class="container newsarea">
        <section class="newsevents-block">
            <div class="container">
                <div class="ne-list-block">
                    <div class="ne-details-item-block">
                        <?php $exists = Storage::disk('public')->exists('/uploads/news/' . $newsdetail->bannerimage); ?>
                        <?php
                        if ($newsdetail->bannerimagealttext != '') {
                            $imgtitle = $newsdetail->bannerimagealttext;
                        } else {
                            $imgtitle = $newsdetail->title;
                        }
                        ?>
                        @if ($exists && $newsdetail->bannerimage != null)
                            <div class="ne-item-img-block">
                                <img src="{{ asset('storage/uploads/news/' . $newsdetail->bannerimage) }}"
                                    alt="{{ $imgtitle }}" />
                            </div>
                        @endif

                        <div class="ne-item-content-block">
                            <span class="newsdate">{{ date('F d, Y', strtotime($newsdetail->created_at)) }}</span>
                            <h3 class="newsinner-title">{{ $newsdetail->title }}</h3>
                            {!! $newsdetail->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection
