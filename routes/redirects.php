<?php

/**
 * Permanent redirects — loaded before catch-all product routes.
 */

use App\Support\RedirectMap;
use Illuminate\Support\Facades\Route;

Route::redirect('/news', '/blog', 301)->name('news');

foreach (RedirectMap::get301Map() as $from => $to) {
    if ($from === '/news') {
        continue;
    }
    Route::redirect($from, $to, 301);
}
