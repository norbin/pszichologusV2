<?php

use App\Http\Controllers\PolicyController;
use App\Http\Controllers\ReadmeController;
use App\Http\Controllers\TermsAndConditionsController;
use App\Livewire\Contact\Contact;
use App\Livewire\Event\Live;
use App\Livewire\Menus\ListIndex;
use App\Livewire\Pages\Create;
use App\Livewire\Pages\Show;
use App\Livewire\Pages\Update;
use App\Livewire\Performance;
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

Route::prefix('admin')->middleware(['can:admin'])->group(function () {
    Route::get('menus', ListIndex::class)->name('menus');
    Route::get('pages/list', App\Livewire\Pages\List\Index::class)->name('pages.list');
    Route::get('pages/create', Create::class)->name('pages.create');
    Route::get('pages/update/{page:slug}', Update::class)->name('pages.update');
    Route::get('articles/list', App\Livewire\Articles\List\Index::class)->name('articles.list');
    Route::get('articles/create', App\Livewire\Articles\Create::class)->name('articles.create');
    Route::get('articles/update/{article:slug}', App\Livewire\Articles\Update::class)->name('articles.update');
    Route::get('settings/performance', Performance::class)->name('settings.performance');
    Route::get('users', App\Livewire\Users\Index::class)->name('users');
    Route::get('reviews/list', App\Livewire\Review\List\Index::class)->name('reviews.list');
    Route::get('events/list', App\Livewire\Event\List\Index::class)->name('events.list');
    Route::get('events/create', App\Livewire\Event\Create::class)->name('events.create');
    Route::get('events/update/{event:slug}', App\Livewire\Event\Update::class)->name('events.update');
    Route::get('readme', [ReadmeController::class, 'index'])->name('readme');
    Route::get('home/create', App\Livewire\Home\Create::class)->name('home.create');
    Route::get('home/list', App\Livewire\Home\List\Index::class)->name('home.list');
    Route::get('home/update/{home}', App\Livewire\Home\Update::class)->name('home.update');
});

Route::prefix('user')->middleware(['can:user'])->group(function () {
    Route::get('reviews/create', App\Livewire\Review\Create::class)->name('reviews.create');
    Route::get('events/subscribed', App\Livewire\Event\Subscribed\Index::class)->name('events.subscribed');
});

Route::get('/', App\Livewire\Home\Index::class)->name('home');
Route::get('/home', App\Livewire\Home\Index::class)->name('home.index');
Route::get('pages/{page:slug}', Show::class)->name('pages.show')->middleware('published');
Route::get('articles', App\Livewire\Articles\Index::class)->name('articles');
Route::get('articles/{article:slug}', App\Livewire\Articles\Show::class)->name('articles.show')->middleware('published');
Route::get('events/{event:slug}', App\Livewire\Event\Show::class)->name('events.show');
Route::get('events', Live::class)->name('events.lives');
Route::get('contact', Contact::class)->name('contact');
Route::get('reviews', Index::class)->name('reviews');
Route::get('policy', [PolicyController::class, 'index'])->name('policy');
Route::get('terms-and-conditions', [TermsAndConditionsController::class, 'index'])->name('terms-and-conditions');

require __DIR__.'/oauth.php';
