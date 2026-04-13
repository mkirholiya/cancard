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

    @php $breadcrumbStorePath = request()->path(); @endphp
    @if($breadcrumbStorePath === 'store' || \Illuminate\Support\Str::startsWith($breadcrumbStorePath, 'store/'))
      @if($breadcrumbStorePath === 'store')
        <li class="breadcrumb-item active" aria-current="page">E-Store</li>
      @else
        <li class="breadcrumb-item"><a href="{{ route('store') }}">E-Store</a></li>
        @if(isset($application))
          <li class="breadcrumb-item active" aria-current="page">{{ $application->applicationname }}</li>
        @else
          @php
            $breadcrumbStoreSub = collect($headersubcategories ?? [])->firstWhere('id', $activesubcategoryid ?? 0);
          @endphp
          <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbStoreSub->name ?? 'Products' }}</li>
        @endif
      @endif
    @endif
  </ol>
</nav>
