<?php

use App\Filament\Account\Pages\Auth\Profile;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\TermsAndConditionsController;
use App\Livewire\Contact\Contact;
use App\Livewire\Home\Index;
use App\Livewire\Pages\Show;
use App\Livewire\Program\Index as ProgramIndex;
use App\Livewire\Review\Create as ReviewCreate;
use App\Livewire\Review\Index as ReviewIndex;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth',
    'verified:filament.account.auth.email-verification.prompt',
])->group(function (): void {
    Route::get('program/subscribed', App\Livewire\Program\Subscribed\Index::class)->name('programs.subscribed');
    Route::get('profile', Profile::class)->name('profile');
    Route::get('review/create', ReviewCreate::class)->name('review.create');
});

Route::get('/', Index::class)->name('home');
Route::get('/home', Index::class)->name('home.index');
Route::get('page/{page:slug}', Show::class)->middleware('published')->name('pages.show');
Route::get('articles', App\Livewire\Articles\Index::class)->name('articles');
Route::get('article/{article:slug}', App\Livewire\Articles\Show::class)->name('articles.show')->middleware('published');
Route::get('program/{program:slug}', App\Livewire\Program\Show::class)->name('programs.show')->middleware('published');
Route::get('programs', ProgramIndex::class)->name('programs.index');
Route::get('contact', Contact::class)->name('contact');
Route::get('reviews', ReviewIndex::class)->name('reviews');
Route::get('policy', [PolicyController::class, 'index'])->name('policy');
Route::get('terms-and-conditions', [TermsAndConditionsController::class, 'index'])->name('terms-and-conditions');
