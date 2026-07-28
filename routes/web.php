<?php

use App\Filament\Account\Pages\Auth\Profile;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\TermsAndConditionsController;
use App\Livewire\Contact\Contact;
use App\Livewire\Event\EventsIndex;
use App\Livewire\Home\Index;
use App\Livewire\Pages\Show;
use App\Livewire\Performance;
use App\Livewire\Review\Create as ReviewCreate;
use App\Livewire\Review\Index as ReviewIndex;
use App\Livewire\Users\Index as UsersIndex;
use Illuminate\Support\Facades\Route;

Route::get('/test-mail', function () {
    try {
        Mail::raw('This is a test email', function ($message) {
            $message->to('test@domain.com')->subject('Test Subject');
        });

        return 'Mail sent successfully!';
    } catch (Exception $e) {
        return 'Error: '.$e->getMessage();
    }
});

Route::middleware([
    'auth',
    'verified:filament.account.auth.email-verification.prompt',
])->group(function () {
    Route::redirect('/dashboard', '/')->name('dashboard');
});
/*
Route::prefix('back_admin')->middleware(['can:admin'])->group(function (): void {
    Route::get('settings/performance', Performance::class)->name('settings.performance');
    Route::get('users', UsersIndex::class)->name('users');
});
*/
Route::middleware([
    'auth',
    'verified:filament.account.auth.email-verification.prompt',
])->group(function (): void {
    Route::get('event/subscribed', App\Livewire\Event\Subscribed\Index::class)->name('events.subscribed');
    Route::get('profile', Profile::class)->name('profile');
    Route::get('review/create', ReviewCreate::class)->name('review.create');
});

Route::get('/', Index::class)->name('home');
Route::get('/home', Index::class)->name('home.index');
Route::get('page/{page:slug}', Show::class)->middleware('published')->name('pages.show');
Route::get('articles', App\Livewire\Articles\Index::class)->name('articles');
Route::get('article/{article:slug}', App\Livewire\Articles\Show::class)->name('articles.show')->middleware('published');
Route::get('event/{event:slug}', App\Livewire\Event\Show::class)->name('events.show')->middleware('published');
Route::get('events', EventsIndex::class)->name('events.lives');
Route::get('contact', Contact::class)->name('contact');
Route::get('reviews', ReviewIndex::class)->name('reviews');
Route::get('policy', [PolicyController::class, 'index'])->name('policy');
Route::get('terms-and-conditions', [TermsAndConditionsController::class, 'index'])->name('terms-and-conditions');

Route::get('test', function () {
    return collect(Route::getRoutes())
        ->filter(function ($route) {
            return in_array(
                'GET', $route->methods()) &&
                $route->getName() &&
                $route->uri();
        } /*)
        ->map(function ($route) {
            return [
                'name' => $route->getName(),
                'uri' => $route->uri(),
            ];
        } */);
})->name('test');
