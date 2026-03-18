@extends('layouts.frontend')
@section('title', $applicationdetail->metatitle != '' ? $applicationdetail->metatitle : $applicationdetail->applicationname)

@section('metakeywords', $applicationdetail->metakeywords ?? '')

@section('description', $applicationdetail->metadescription ?? '')
@section('content')
<?php
$exists = Storage::disk('public')->exists('/uploads/applicationbanner/'.$applicationdetail->banner);
$backgroundurl='';
    if($exists && $applicationdetail->banner!=NULL){
        $backgroundurl= 'background-image:url(\''.asset('storage/uploads/applicationbanner/'.$applicationdetail->banner).'\')';
    }
    $categorylistinghtml='';
if(!$appcategories->isEmpty()){

       $categorylistinghtml=' <section class="mb-5">
                <div class="container">
                    <h3 class="text-center mb-4 pb-2">Products Category</h3>
                    <div class="row">';
                        foreach($appcategories as $appcategory){
                                $categorylistinghtml.='<div class="col-12 col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <a class="text-decoration-none" href="'.route('categorydetail',$appcategory->slug).'">';
                                     $exists = Storage::disk('public')->exists('/uploads/category/'.$appcategory->categoryimage);
                                     if($appcategory->categoryimagealttext!='')
                                    $imgtitle=$appcategory->categoryimagealttext;
                                    else
                                    $imgtitle=$appcategory->name;
                                        if($exists && $appcategory->categoryimage!=NULL){
                                            $categorylistinghtml.='<img class="card-img-top" src="'.asset('storage/uploads/category/'.$appcategory->categoryimage).'" alt="'.$imgtitle.'"/>';
                                        }
                                        else{ $categorylistinghtml.='<img class="card-img-top" src="'.asset('assets/images/product-default.jpg').'" alt="'.$imgtitle.'"/>';}

                                $categorylistinghtml.='</a>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a class="text-decoration-none text-dark" href="'.route('categorydetail',$appcategory->slug).'">'.$appcategory->name.'</a>
                                    </h5>
                                    <p class="card-text">'.$appcategory->shortdescription.'</p>
                                    <a class="btn btn-primary" href="'.route('categorydetail',$appcategory->slug).'">View More</a>
                                </div>
                            </div>
                        </div>';
                        }

                $categorylistinghtml.='</div>
                </div>
            </section>';
             }
?>

<!-- Hero Banner -->
<section class="hero-banner py-5  text-center" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ URL::asset('storage/uploads/applicationbanner/'.$applicationdetail->banner) }}); background-size: cover; background-position: center;">
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h1 class="text-white mb-3 text-center">
                    @if($applicationdetail->banneralttext!='')
                        {{ $applicationdetail->banneralttext }}
                    @elseif($applicationdetail->metatitle!='')
                        {{ $applicationdetail->metatitle }}
                    @else
                        {{ $applicationdetail->applicationname }}
                    @endif
                </h1>
                <p class="lead text-white">{{ $applicationdetail->applicationinfo }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="">
                {!! str_replace('[applicationcategories]', $categorylistinghtml, $applicationdetail->description) !!}
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
{!! $categorylistinghtml !!}

<style>
    /* ---------- Global ---------- */
body {
    color: #2c2c2c;
    line-height: 1.7;
}

h1, h2, h3 {
    font-weight: 600;
    color: #0b3c6d;
}

h1 {
    font-size: 2.4rem;
    margin-bottom: 1.5rem;
}

h2 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
}

p {
    font-size: 0.98rem;
    color: #555;
}

/* ---------- Main content ---------- */
.content-section {
    background: #fff;
    padding: 40px 30px;
    border-radius: 8px;
}

.healthcarearea {
    max-width: 1100px;
}

/* ---------- Image + text sections ---------- */
.healthcaresec {
    margin: 40px 0;
}

.healthcaresec img {
    width: 100%;
    margin-bottom: 20px;
    border-radius: 6px;
}

/* Doctor section */
.healthcaresec strong em {
    color: #0b3c6d;
    font-style: normal;
}

/* ---------- Why Cancard ---------- */
.whycancard {
    margin-top: 60px;
}

.whycancard h2 {
    margin-bottom: 40px;
}

.whycancard figure {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.whycancard figure:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.whycancard h3 {
    font-size: 1.1rem;
    margin-top: 15px;
}

/* ---------- Detail sections ---------- */
.mydetailinfo,
.mydetailinfo1 {
    padding: 30px 0;
}

.mydetailinfo img {
    border-radius: 8px;
}

/* ---------- Product cards ---------- */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.card-img-top {
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    height: 220px;
    object-fit: cover;
}

.card-title {
    font-size: 1.05rem;
    margin-bottom: 10px;
}

/* ---------- Buttons ---------- */
.btn-primary {
    background-color: #005dab;
    border-color: #005dab;
}

.btn-primary:hover {
    background-color: #004a8a;
    border-color: #004a8a;
}

/* ---------- CTA section ---------- */
.bg-light h2 {
    font-weight: 600;
}

.bg-light {
    border-top: 1px solid #eee;
}

/* ---------- Responsive ---------- */
@media (max-width: 768px) {
    h1 {
        font-size: 1.9rem;
    }

    h2 {
        font-size: 1.5rem;
    }

    .content-section {
        padding: 25px 15px;
    }
}
/* Target AJ image only */
div.container.mt-5 > div > div > div > div > div > div > div > img {
    width: 340px;
    height: 340px;
    object-fit: cover;
    border-radius: 50%;
    float: left;
    margin: 5px 52px 15px 0;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
}
.healthcaresec {
    margin: 0px;
}

/* Clear float after doctor text */
.healthcaresec .figure-img::after {
    content: "";
    display: block;
    clear: both;
}
@media (max-width: 768px) {
    .healthcaresec .figure-img {
        float: none;
        display: block;
        margin: 0 auto 20px;
    }
}
.healthcarearea h1 {
    text-transform: capitalize !important;
}
.myuspcancard .px-5 {
    padding: 0px !important;
}

.figure-img.mbdmy {
    width: 92px !important;
    object-fit: cover;
}
.whycancard h3 {
    font-size: 16px;
}
.mb-5.mydetailinfo1 {
    margin-bottom: 0px !important;
}

.mydetailinfo .my-5 {
    margin-top: 12px !important;
    margin-bottom: 12px !important;
}

</style>
@endsection
