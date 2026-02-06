<!DOCTYPE html>
<html dir="ltr" lang="{{ app()->getLocale() }}">
<head>
     @include('admin.body.head')
     @stack('styles')
</head>
<body id="" class="">
    @include('admin.body.header')
    <div class="pcoded-main-container">
        <div class="pcoded-content">
            @yield('admincontent')
        </div>
    </div>
     @include('admin.body.footer')
     @stack('scripts')
</body>
</html>
