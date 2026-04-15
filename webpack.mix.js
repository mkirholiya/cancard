const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
   .css('resources/css/app.css', 'public/css')
   .css('resources/assets/css/homepage.css', 'public/css/homepage.css')
   .css('resources/assets/css/main.css', 'public/css/main.css')
   .css('resources/assets/css/custom.css', 'public/css/custom.css')
   .css('resources/assets/css/currency.css', 'public/css/currency.css')
   .css('resources/assets/css/subcategorydetailnew.css', 'public/css/subcategorydetailnew.css')
   .css('resources/assets/css/admin-rbac-pages.css', 'public/css/admin-rbac-pages.css')
   .css('resources/assets/css/blog-main.css', 'public/css/blog-main.css')
   .js('resources/assets/js/script.js', 'public/js/script.js')
   .setPublicPath('public')
   .setResourceRoot('/')
   .options({
       processCssUrls: false
   });

if (mix.inProduction()) {
    mix.options({
        cssNano: {
            discardComments: { removeAll: true },
            normalizeWhitespace: true,
            minifySelectors: true
        }
    }).version();
}
