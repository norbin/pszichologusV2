<?php

use App\Http\Controllers\PolicyController;
use App\Http\Controllers\TermsAndConditionsController;
use App\Livewire\Contact\Contact;
use App\Livewire\Event\Live;
use App\Livewire\Pages\Show;
use App\Livewire\Performance;
use App\Livewire\Review\Create;
use App\Livewire\Review\Index;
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
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::prefix('back_admin')->middleware(['can:admin'])->group(function () {
    Route::get('settings/performance', Performance::class)->name('settings.performance');
    Route::get('users', App\Livewire\Users\Index::class)->name('users');
});

Route::prefix('user')->middleware(['can:user'])->group(function () {
    Route::get('reviews/create', Create::class)->name('reviews.create');
    Route::get('events/subscribed', App\Livewire\Event\Subscribed\Index::class)->name('events.subscribed');
});

Route::get('/', App\Livewire\Home\Index::class)->name('home');
Route::get('/home', App\Livewire\Home\Index::class)->name('home.index');
Route::get('pages/{page:slug}', Show::class)->name('pages.show')->middleware('published');
Route::get('articles', App\Livewire\Articles\Index::class)->name('articles');
Route::get('articles/{article:slug}', App\Livewire\Articles\Show::class)->name('articles.show')->middleware('published');
Route::get('events/{event:slug}', App\Livewire\Event\Show::class)->name('events.show')->middleware('published');
Route::get('events', Live::class)->name('events.lives');
Route::get('contact', Contact::class)->name('contact');
Route::get('reviews', Index::class)->name('reviews');
Route::get('policy', [PolicyController::class, 'index'])->name('policy');
Route::get('terms-and-conditions', [TermsAndConditionsController::class, 'index'])->name('terms-and-conditions');

require __DIR__.'/oauth.php';
