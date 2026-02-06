 <style>
.breadcrumb-item+.breadcrumb-item::before {
    display: inline-block;
    padding-right: .5rem;
    content: "»";
}
</style>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb p-0" style="background: transparent;font-size:14px;">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>

    @if(request()->is('category/*'))
      <li class="breadcrumb-item"><a href="{{ route('allproductscategory') }}">Category</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $categorydetail->name }}</li>
    @endif

    @if(request()->is('product/*'))
      <li class="breadcrumb-item"><a href="{{ route('allproductscategory') }}">Product</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $productdetails->productname }}</li>
    @endif
  </ol>
</nav>
