<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

foreach (glob(app_path('Modules/*/routes.php')) as $routeFile) {
    require $routeFile;
}

Route::get('/locale/{locale}', function (string $locale) {
    if (! in_array($locale, ['en', 'id'], true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return back();
})->name('locale.switch');

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    /** @var User $user */
    $user = Auth::user();

    return redirect()->route($user->homeRouteName());
});
