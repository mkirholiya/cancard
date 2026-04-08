@extends('frontend.mainmaster')
@section('title', $categorydetail->metatitle != '' ? $categorydetail->metatitle : $categorydetail->name)

@section('metakeywords')
@if($categorydetail->metakeywords!='')
    {{ $categorydetail->metakeywords }}
    @endif
@stop

@section('description')
@if($categorydetail->metadescription!='')
    {{ $categorydetail->metadescription }}
@endif
@stop
@section('content')

<div class="sbbcate ps-home ps-home--8 maininnerpage">
    <div class="ps-home__content">
        <div class="container-fluid">
            <section class="ps-banner--container row">
                <div class="col-md-12 col-sm-12 pdr-0">
                    <div class="static-banner-block">
                            <?php  $exists = Storage::disk()->exists('/uploads/categorybanner/'.$categorydetail->banner);
                            if($categorydetail->banneralttext!='')
                            $imgtitle=$categorydetail->banneralttext;
                            else if($categorydetail->metatitle!='')
                            $imgtitle=$categorydetail->metatitle;
                            else
                            $imgtitle=$categorydetail->name;
                            ?>
                            @if($exists && $categorydetail->banner!=NULL)
                             <div class="static-banner-img">
                                <img class="" src="{{ Storage::disk()->url('uploads/categorybanner/'.$categorydetail->banner) }}" alt="{{$imgtitle}}"/>
                                </div>
                            @else
                                <div class="static-banner-img">
                                <img class="" src="{{ Storage::disk()->url('uploads/categorybanner/'.$categorydetail->banner) }}" alt="{{$imgtitle}}"/>
                                </div>
                            @endif

                        <div class="ps-banner static-banner-content">
                            <h1 class="ps-banner__title text-white">{{$categorydetail->name}}</h1>
                            @if($categorydetail->shortdescription!='' || $categorydetail->shortdescription!=NULL)
                            <p>{{$categorydetail->shortdescription}}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <div class="container">
    <section class="sbbcatesec ps-about--info container-fluid">
        <div class="container">
            <div class="ps-about__extent">
                <section class="ps-about--info container-fluid">
                    <div class="ps-about__extent categorydescription">
                        <div class="row">
                            <div class="col-md-12">
                                <h2 class="ps-banner__title">{{ $categorydetail->name }}</h2>
                            </div>
                            <div class="col-md-12">
                                {!! $categorydetail->description !!}
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>

    <section class="sbbcatesec1 ps-section--blog container-fluid product-catogory-block prd-bg-white">
        <div class="container">
            <div class="product-category-listing">
                 @foreach($productlist as $product)
                    <div class="ps-section__item">
                        <div class="ps-blog--latset estorelisting ">
                            <div class="ps-blog__thumbnail">
                                <a href="{{route('productdetail',$product->slug)}}">
                                    <?php  $exists = Storage::disk()->exists('/uploads/product-thumbnail/'.$product->productimage);
                                    if($product->productimagealttext!='')
                                    $imgtitle=$product->productimagealttext;
                                    else if($product->metatitle!='')
                                    $imgtitle=$product->metatitle;
                                    else
                                    $imgtitle=$product->productname;
                                    ?>
                                    @if($exists && $product->productimage!=NULL)
                                        <img class="" src="{{ Storage::disk()->url('uploads/product-thumbnail/'.$product->productimage) }}" alt="{{$imgtitle}}"/>
                                    @else
                                         <img class="" src="{{ Storage::disk()->url('uploads/product/'.$product->productimage) }}" alt="{{$imgtitle}}"/>
                                    @endif

                                </a>
                            </div>
                            <div class="ps-blog__content related-prd-content catproductlisting ">
                                <h3>{{$product->productname}}</h3>
                            </div>
                        </div>
                    </div>
                  @endforeach
                  {!! $productlist->links() !!}
            </div>
        </div>
    </section>
</div>
</div>

@endsection
