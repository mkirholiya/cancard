<!DOCTYPE html>
<html dir="ltr" lang="{{ app()->getLocale() }}">
<head>
     @include('admin.body.head')
     @stack('styles')
</head>
<body id="" class="">
    <script>
        (function() {
            var sidebarState = localStorage.getItem('sidebar-state');
            if (sidebarState === 'expanded') {
                // body remains expanded
            } else {
                // collapsed by default
                document.body.classList.add('vertical-collpsed');
            }
        })();
    </script>
    @include('admin.body.header')
    <div class="pcoded-main-container bg-white">
        <div class="pcoded-content">
            @yield('admincontent')
        </div>
    </div>
     @include('admin.body.footer')
     @stack('scripts')
     <script>
         document.addEventListener('DOMContentLoaded', function() {
             var btn = document.getElementById('vertical-menu-btn');
             if (btn) {
                 btn.addEventListener('click', function() {
                     setTimeout(function() {
                         var isCollapsed = document.body.classList.contains('vertical-collpsed');
                         localStorage.setItem('sidebar-state', isCollapsed ? 'collapsed' : 'expanded');
                     }, 50);
                 });
             }
         });
     </script>
</body>
</html>
