<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    {{-- Main Canonical Static Pages --}}
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{ url('/about-us') }}</loc>
        <priority>0.80</priority>
    </url>
    <url>
        <loc>{{ url('/store') }}</loc>
        <priority>0.80</priority>
    </url>
    <url>
        <loc>{{ url('/products') }}</loc>
        <priority>0.80</priority>
    </url>
    <url>
        <loc>{{ url('/contact-us') }}</loc>
        <priority>0.80</priority>
    </url>
    <url>
        <loc>{{ url('/service-support-maintenance') }}</loc>
        <priority>0.80</priority>
    </url>
    <url>
        <loc>{{ url('/request-quote') }}</loc>
        <priority>0.80</priority>
    </url>
    <url>
        <loc>{{ url('/blog') }}</loc>
        <priority>0.80</priority>
    </url>
    <url>
        <loc>{{ url('/terms-and-conditions') }}</loc>
        <priority>0.50</priority>
    </url>
    <url>
        <loc>{{ url('/privacy-policy') }}</loc>
        <priority>0.50</priority>
    </url>
    <url>
        <loc>{{ url('/healthcaredemo') }}</loc>
        <priority>0.70</priority>
    </url>
    <url>
        <loc>{{ url('/rural-healthcare-transformation-program') }}</loc>
        <priority>0.70</priority>
    </url>

    {{-- Product Categories --}}
    @foreach($xmlcategories as $category)
        @if(!empty($category->slug))
            <url>
                <loc>{{ url('/category/' . $category->slug) }}</loc>
                @if(!empty($category->updated_at))
                    <lastmod>{{ date('c', strtotime($category->updated_at)) }}</lastmod>
                @endif
                <priority>0.80</priority>
            </url>
        @endif
    @endforeach

    {{-- Applications --}}
    @foreach($xmlmainappresults as $xmlapplication)
        @if(!empty($xmlapplication->slug))
            <url>
                <loc>{{ url('/application/' . $xmlapplication->slug) }}</loc>
                @if(!empty($xmlapplication->updated_at))
                    <lastmod>{{ date('c', strtotime($xmlapplication->updated_at)) }}</lastmod>
                @endif
                <priority>0.80</priority>
            </url>
        @endif
    @endforeach

    {{-- Products --}}
    @foreach($xmlproducts as $xmlproduct)
        @if(!empty($xmlproduct->slug))
            <url>
                <loc>{{ url('/product/' . $xmlproduct->slug) }}</loc>
                @if(!empty($xmlproduct->updated_at))
                    <lastmod>{{ date('c', strtotime($xmlproduct->updated_at)) }}</lastmod>
                @endif
                <priority>0.80</priority>
            </url>
        @endif
    @endforeach

    {{-- Blog Articles --}}
    @if(isset($xmlblogs))
        @foreach($xmlblogs as $xmlblog)
            @if(!empty($xmlblog->slug))
                <url>
                    <loc>{{ url('/blog/' . $xmlblog->slug) }}</loc>
                    @if(!empty($xmlblog->updated_at))
                        <lastmod>{{ date('c', strtotime($xmlblog->updated_at)) }}</lastmod>
                    @endif
                    <priority>0.70</priority>
                </url>
            @endif
        @endforeach
    @endif

    {{-- Blog Categories --}}
    @if(isset($xmlblogcategories))
        @foreach($xmlblogcategories as $xmlblogcat)
            @if(!empty($xmlblogcat->slug))
                <url>
                    <loc>{{ url('/blog/category/' . $xmlblogcat->slug) }}</loc>
                    @if(!empty($xmlblogcat->updated_at))
                        <lastmod>{{ date('c', strtotime($xmlblogcat->updated_at)) }}</lastmod>
                    @endif
                    <priority>0.60</priority>
                </url>
            @endif
        @endforeach
    @endif
</urlset>