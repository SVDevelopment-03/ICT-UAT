<?php

use App\Http\Controllers\CareerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyEnquiryController;
use App\Http\Controllers\WhistleReportController;
use App\Http\Controllers\SearchController;
use App\Http\Middleware\SetLocale;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Http\Request;



//NewsLetter Verification
Route::get('/newsletter/verify/{token}', function ($token) {

    $subscriber = Subscriber::where('verification_token', $token)->firstOrFail();

    $subscriber->update([
        'status' => 'active',
        'confirmed_at' => now(),
        'verification_token' => null
    ]);

    return view('newsletter.confirmed');
});



Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');


//Event Route

Route::get('/events', [EventController::class, 'index'])
    ->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])
    ->name('events.show');

Route::prefix('ar')->group(function () {
    Route::get('/events', [EventController::class, 'index'])
        ->name('ar.events.index');

    Route::get('/events/{slug}', [EventController::class, 'show'])
        ->name('ar.events.show');
});

Route::get('/careers', [CareerController::class, 'index'])
    ->name('careers.index');

Route::get('/careers/{slug}', [CareerController::class, 'show'])
    ->name('careers.show');
Route::prefix('ar')->group(function () {
    Route::get('/careers', [CareerController::class, 'index'])
        ->name('ar.careers.index');

    Route::get('/careers/{slug}', [CareerController::class, 'show'])
        ->name('ar.careers.show');
});

Route::get('/news', [NewsController::class, 'index'])
    ->name('news.index');

Route::get('/news/{slug}', [NewsController::class, 'show'])
    ->name('news.show');

Route::prefix('ar')->group(function () {
    Route::get('/news', [NewsController::class, 'index'])
        ->name('ar.news.index');

    Route::get('/news/{slug}', [NewsController::class, 'show'])
        ->name('ar.news.show');
});



//API's
Route::get('/api/properties', [PropertyController::class, 'properties']);
Route::get('/api/property-search', [PropertyController::class, 'search']);

Route::get('/api/search-suggestions', [SearchController::class, 'suggestions']);

Route::post('/reset-password', function (Request $request) {

    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (User $user, string $password) {

            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect('/admin/login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
});

Route::redirect(
    '/properties/project-details/',
    '/properties/marinaheights-residence',
    301
);


// Route::redirect(
//     '/events/event-details',
//     '/events/community-open-day',
//     301
// );

// Route::redirect(
//     '/careers/career-details',
//     '/careers/property-manager',
//     301
// );
// Route::redirect(
//     '/news/news-details',
//     '/news/prime-space-expands-with-new-communities',
//     301
// );
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:5,1')
    ->name('newsletter.subscribe');


Route::get('/search-results', [SearchController::class, 'index'])
    ->name('properties.search');

Route::get('/ar/search-results', [SearchController::class, 'index'])
    ->name('ar.properties.search');


Route::middleware([SetLocale::class])->group(function () {

    // Home
    Route::get('/', [PageController::class, 'home']);
    Route::get('/ar', [PageController::class, 'home']);

    // CMS pages + module pages
    Route::get('/{slug}', [PageController::class, 'page']);
    Route::get('/ar/{slug}', [PageController::class, 'page']);

    // Module detail pages (property-one/property-1)
    Route::get('/{slug}/{item}', [PageController::class, 'moduleShow']);
    Route::get('/ar/{slug}/{item}', [PageController::class, 'moduleShow']);

    Route::post('/report', [WhistleReportController::class, 'store'])
        ->name('report.store');
});

Route::get('/properties/{property}', [PropertyController::class, 'show'])
    ->name('properties.show');
Route::prefix('ar')->group(function () {
    Route::get('/properties/{property}', [PropertyController::class, 'show'])
        ->name('ar.properties.show');
});


Route::post('/properties/{property}/enquiry', [PropertyEnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('property.enquiry.store');
