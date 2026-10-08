<div class="bg-white text-gray-700 antialiased dark:bg-gray-950 dark:text-gray-100">
    <x-slot name="title">
        {{ __('Magyar Gáti Szilvia') }}
    </x-slot>

    <x-slot name="fullWidth">
        true
    </x-slot>

    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoForLandingPage()" />
        @endif
    @endpush

    @push('styles')
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    @endpush

    @php
        $featureImages = [
            $featureImageQuotes->get('primary_feature'),
            $featureImageQuotes->get('secondary_feature'),
            $featureImageQuotes->get('quote_background')
        ];

        $homeImage = static function (?App\Models\Home $home, ?string $fallback): ?string {
            $relatedImage = $home?->images->first();

            if ($relatedImage instanceof \App\Models\Image) {
                return $relatedImage->url;
            }

            $image = $home?->image;

            if (blank($image)) {
                return $fallback;
            }

            if (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://', '/'])) {
                return $image;
            }

            return \Illuminate\Support\Facades\Storage::disk('public')->url($image);
        };

        $primaryHome = $homes->first();
        $secondaryHome = $homes->get(1);
        $primaryFeatureImageUrl = $featureImages[0]?->url;
        $secondaryFeatureImageUrl = $featureImages[1]?->url;
        $quoteFeatureImageUrl = $featureImages[2]?->url;
        $primaryHomeImage = $homeImage($primaryHome, $featureImages[0]?->url);
        $secondaryHomeImage = $homeImage($secondaryHome, $featureImages[1]?->url);
        $quoteBackgroundImage = $featureImageQuotes->get('quote_background');
    @endphp

    <section
        class="relative flex min-h-[calc(100vh-4rem)] items-center justify-center overflow-hidden bg-gray-900 bg-cover bg-fixed bg-center px-6 py-24 text-center text-white"
        style="background-image: linear-gradient(rgba(17, 24, 39, .18), rgba(17, 24, 39, .28)) @if($primaryFeatureImageUrl), url('{{ $primaryFeatureImageUrl }}') @endif"
    >
        <div class="max-w-3xl" x-data="{ visible: false }" x-init="requestAnimationFrame(() => visible = true)">
            <p
                class="text-sm font-semibold uppercase tracking-[0.35em] text-white/80 transition duration-700"
                x-bind:class="visible ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'"
            >
                {{ __('pszichológiai tanácsadás') }}
            </p>
            <h1
                class="mt-5 text-4xl font-light leading-tight tracking-normal sm:text-6xl lg:text-7xl"
                x-bind:class="visible ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
            >
                {{ __('Magyar-Gáti Szilvia') }}
            </h1>
            <p
                class="mx-auto mt-6 max-w-2xl text-lg font-light leading-8 text-white/90 transition duration-1000"
                x-bind:class="visible ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
            >
                {{ $featureImages[0]?->alt }}
            </p>
            <div
                class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row"
                x-bind:class="visible ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
            >
                <a href="{{ route('programs.index') }}" class="inline-flex min-w-44 justify-center border-2 border-[#00aaba] bg-[#00aaba] px-7 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-[#008f9d]">
                    {{ __('Események') }}
                </a>
                <a href="{{ route('contact') }}" class="inline-flex min-w-44 justify-center border-2 border-white px-7 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:border-[#00aaba] hover:bg-[#00aaba]">
                    {{ __('Kapcsolat') }}
                </a>
            </div>
        </div>
    </section>

    <section id="programs" class="bg-gray-100 px-6 py-20 dark:bg-gray-900">
        <div class="mx-auto max-w-5xl text-center">
            <h2 class="text-3xl font-light uppercase tracking-wide text-gray-800 dark:text-white">{{ __('Események') }}</h2>
            <div class="mx-auto mt-5 h-0.5 w-16 bg-[#00aaba]"></div>

                <div class="mt-10 overflow-hidden bg-white shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700" x-data="{ expanded: false }">
                    <table class="w-full border-collapse text-left text-sm sm:text-base">
                        <thead class="bg-[#00aaba] text-xs uppercase tracking-wide text-white">
                            <tr>
                                <th class="px-4 py-4 font-semibold sm:px-8">{{ __('Időpont') }}</th>
                                <th class="px-4 py-4 font-semibold sm:px-8">{{ __('Esemény') }}</th>
                                <th class="hidden px-4 py-4 font-semibold sm:table-cell sm:px-8">{{ __('Helyszín') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($pastevents as $index => $pastevent)
                                <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-700/60" x-show="expanded || {{ $index }} < 3" x-cloak>
                                    <td class="px-4 py-4 text-gray-600 dark:text-gray-300 sm:px-8">{{ $pastevent->date->translatedFormat('Y F d. H:i') }}</td>
                                    <td class="px-4 py-4 sm:px-8">
                                        <a href="{{ route('programs.show', ['program' => $pastevent]) }}" class="font-medium text-[#00aaba] hover:text-[#008f9d]">
                                            {{ $pastevent->title }}
                                        </a>
                                        @if($pastevent->location)
                                            <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400 sm:hidden">{{ $pastevent->location }}</span>
                                        @endif
                                    </td>
                                    <td class="hidden px-4 py-4 text-gray-600 dark:text-gray-300 sm:table-cell sm:px-8">{{ $pastevent->location }}</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-4 sm:px-8">
                                        <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400 sm:hidden">............</span>
                                    </td>
                                </tr>
                            @endforeach
                            @foreach($futureevents as $index => $futureevent)
                                <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-700/60" x-show="expanded || {{ $index }} < 3" x-cloak>
                                    <td class="px-4 py-4 text-gray-600 dark:text-gray-300 sm:px-8">{{ $futureevent->date->translatedFormat('Y F d. H:i') }}</td>
                                    <td class="px-4 py-4 sm:px-8">
                                        <a href="{{ route('programs.show', ['program' => $futureevent]) }}" class="font-medium text-[#00aaba] hover:text-[#008f9d]">
                                            {{ $futureevent->title }}
                                        </a>
                                        @if($futureevent->location)
                                            <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400 sm:hidden">{{ $futureevent->location }}</span>
                                        @endif
                                    </td>
                                    <td class="hidden px-4 py-4 text-gray-600 dark:text-gray-300 sm:table-cell sm:px-8">{{ $futureevent->location }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="border-t border-gray-100 px-4 py-4 text-center dark:border-gray-700">
                        @if(($futureevents->count() + $pastevents->count()) > 3)
                            <button type="button" class="text-sm font-semibold uppercase tracking-wide text-[#00aaba]" x-on:click="expanded = ! expanded" x-text="expanded ? '{{ __('Less Program') }}' : '{{ __('More Programs') }}'"></button>
                        @else
                            <a href="{{ route('programs.index') }}" class="text-sm font-semibold uppercase tracking-wide text-[#00aaba]">{{ __('All Program') }}</a>
                        @endif
                    </div>
                </div>
        </div>
    </section>

    <section
        class="h-72 bg-cover bg-fixed bg-center sm:h-96"
        style="background-image: linear-gradient(rgba(17, 24, 39, .06), rgba(17, 24, 39, .06)) @if($secondaryFeatureImageUrl), url('{{ $secondaryFeatureImageUrl }}') @endif"
        aria-label="{{ __('Csendes természeti kép') }}"
    ></section>

    <section class="bg-gray-100 px-6 py-20 dark:bg-gray-900">
        <div class="mx-auto grid max-w-6xl items-center gap-12 md:grid-cols-2">
            <div class="space-y-6">
                <h2 class="text-3xl font-light leading-tight text-gray-900 dark:text-white">
                    {{ $primaryHome?->title ?? __('Szépséggel, reménnyel, figyelemmel megélni az életet') }}
                </h2>
                <p class="text-base leading-8 text-gray-600 dark:text-gray-300">
                    <x-typography>
                        {!! $primaryHome?->description ?? __('Az önismereti munka segít közelebb kerülni a saját érzésekhez, döntésekhez és kapcsolódásokhoz. A folyamat biztonságos, elfogadó környezetben történik.') !!}
                    </x-typography>
                    </p>
                <a href="{{ $primaryHome?->url ?? route('contact') }}" class="inline-flex border-2 border-[#00aaba] bg-[#00aaba] px-8 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-[#008f9d]">
                    {{ __('Tovább') }}
                </a>
            </div>

            @if($primaryHomeImage)
                <img src="{{ $primaryHomeImage }}" alt="{{ $primaryHome?->title ?? __('Önismereti csoport illusztráció') }}" class="w-full object-cover shadow-sm">
            @endif
        </div>
    </section>

    <section class="bg-gray-100 px-6 py-20 dark:bg-gray-900">
        <div class="mx-auto grid max-w-6xl items-center gap-12 md:grid-cols-2">
            @if($secondaryHomeImage)
                <img src="{{ $secondaryHomeImage }}" alt="{{ $secondaryHome?->title ?? __('Önismereti csoport illusztráció') }}" class="w-full object-cover shadow-sm">
            @endif

            <div class="space-y-6">
                <h2 class="text-3xl font-light leading-tight text-gray-900 dark:text-white">
                    {{ $secondaryHome?->title ?? __('Szépséggel, reménnyel, figyelemmel megélni az életet') }}
                </h2>
                <p class="text-base leading-8 text-gray-600 dark:text-gray-300">
                    <x-typography>
                        {!! $secondaryHome?->description ?? __('Az önismereti munka segít közelebb kerülni a saját érzésekhez, döntésekhez és kapcsolódásokhoz. A folyamat biztonságos, elfogadó környezetben történik.')  !!}
                    </x-typography>
                </p>
                <a href="{{ $secondaryHome?->url ?? route('contact') }}" class="inline-flex border-2 border-[#00aaba] bg-[#00aaba] px-8 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-[#008f9d]">
                    {{ __('Tovább') }}
                </a>
            </div>
        </div>
    </section>



    <section
        class="h-72 bg-cover bg-fixed bg-center sm:h-96"
        style="background-image: linear-gradient(rgba(17, 24, 39, .06), rgba(17, 24, 39, .06)) @if($secondaryFeatureImageUrl), url('{{ $secondaryFeatureImageUrl }}') @endif"
        aria-label="{{ __('Csendes természeti kép') }}"
    ></section>

    @if($articles->isNotEmpty())
        <section class="bg-gray-50 px-6 py-20 dark:bg-gray-900">
            <!-- Articles -->
            <div class="mx-auto max-w-6xl">
                <div class="text-center">
                    <h2 class="text-3xl font-light uppercase tracking-wide text-gray-800 dark:text-white">
                        <a href="{{ route('articles') }}" class="transition hover:text-[#00aaba]">
                            {{ __('Articles') }}
                        </a>
                    </h2>
                    <div class="mx-auto mt-5 h-0.5 w-16 bg-[#00aaba]"></div>
                </div>

                <div class="mt-10 grid gap-8 md:grid-cols-2">
                    @foreach($articles as $article)
                        <article class="border-r-4 border-[#00aaba] bg-white p-8 shadow-sm dark:bg-gray-950" wire:key="article-section-{{ $article->id }}">
                            <h3 class="text-2xl font-light leading-tight text-gray-900 dark:text-white">
                                <a href="{{ route('articles.show', ['article' => $article]) }}" class="transition hover:text-[#00aaba]">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="mt-5 leading-8 text-gray-600 dark:text-gray-300">
                                <x-typography>
                                    {!! $article->content->words(38) !!}
                                </x-typography>
                            </p>
                            <a href="{{ route('articles.show', ['article' => $article]) }}" class="mt-6 inline-flex text-sm font-semibold uppercase tracking-wide text-[#00aaba] hover:text-[#008f9d]">
                                {{ __('Tovább olvasom') }}
                            </a>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10 text-center">
                    <a href="{{ route('articles') }}" class="inline-flex border-2 border-[#00aaba] bg-[#00aaba] px-8 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-[#008f9d]">
                        {{ __('Összes cikk') }}
                    </a>
                </div>
            </div>
        </section>
    @endif

    <section
        class="h-72 bg-cover bg-fixed bg-center sm:h-96"
        style="background-image: linear-gradient(rgba(17, 24, 39, .06), rgba(17, 24, 39, .06)) @if($secondaryFeatureImageUrl), url('{{ $secondaryFeatureImageUrl }}') @endif"
        aria-label="{{ __('Csendes természeti kép') }}"
    ></section>

    @if($pages->isNotEmpty())

        <section class="bg-gray-100 px-6 py-20 dark:bg-gray-900">
            <div class="mx-auto grid max-w-6xl items-center gap-12 md:grid-cols-2">
                @foreach($pages as $page)
                    @php
                        $image = $page->images->first();
                    @endphp
                    <div class="space-y-6">
                        <h2 class="text-3xl font-light leading-tight text-gray-900 dark:text-white">
                            {{ $page->title }}
                        </h2>
                        <p class="text-base leading-8 text-gray-600 dark:text-gray-300">
                            <x-typography>
                                {!! $page->content->words(38) !!}
                            </x-typography>
                        </p>
                        <a href="{{ route('pages.show', ['page' => $page]) }}" class="inline-flex border-2 border-[#00aaba] bg-[#00aaba] px-8 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-[#008f9d]">
                            {{ __('Tovább') }}
                        </a>
                    </div>
                    @if($image)
                        <img src="{{ $image->url }}" alt="{{ $image->name }}" class="w-full object-cover shadow-sm">
                    @elseif($primaryFeatureImageUrl)
                        <img src="{{ $primaryFeatureImageUrl }}" alt="{{ __('Önismereti csoport illusztráció') }}" class="w-full object-cover shadow-sm">
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    <section
        class="flex h-72 items-center justify-center bg-cover bg-fixed bg-center px-6 text-center text-white sm:h-96"
        style="background-image: linear-gradient(rgba(17, 24, 39, .06), rgba(17, 24, 39, .06)) @if($quoteFeatureImageUrl), url('{{ $quoteFeatureImageUrl }}') @endif"
        aria-label="{{ __('Csendes természeti kép') }}"
    >
        <blockquote class="max-w-4xl text-3xl font-light leading-snug sm:text-5xl">
            {{ $featureImages[2]?->alt }}
        </blockquote>
    </section>

    @if($reviews->isNotEmpty())
        <section class="bg-white px-6 py-20 dark:bg-gray-950">
            <div class="mx-auto max-w-6xl">
                <div class="grid items-end gap-8 md:grid-cols-[1fr_auto]">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#00aaba]">{{ __('Vélemények') }}</p>
                        <h2 class="mt-4 text-3xl font-light leading-tight text-gray-900 dark:text-white">
                            {{ __('A közös munka visszhangjai') }}
                        </h2>
                    </div>

                    <a href="{{ route('reviews') }}" class="inline-flex border-2 border-[#00aaba] bg-[#00aaba] px-8 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-[#008f9d]">
                        {{ __('Összes vélemény') }}
                    </a>
                </div>

                <div class="mt-12 grid gap-6 lg:grid-cols-3">
                    @foreach($reviews as $review)
                        @php
                            $image = $review->images->first();
                            $reviewer = $review->is_anonymous ? $review->anonymous_name : $review->user?->name;
                        @endphp

                        <article class="flex h-full flex-col border-t-4 border-[#00aaba] bg-gray-50 p-7 shadow-sm dark:bg-gray-900" wire:key="home-review-{{ $review->id }}">
                            <div class="flex items-center gap-4">
                                @if($image)
                                    <img src="{{ $image->url }}" alt="{{ $image->name }}" class="h-14 w-14 object-cover">
                                @else
                                    <div class="flex h-14 w-14 items-center justify-center bg-[#00aaba] text-lg font-semibold text-white">
                                        {{ \Illuminate\Support\Str::of($reviewer ?: __('V'))->substr(0, 1)->upper() }}
                                    </div>
                                @endif

                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white">{{ $reviewer ?: __('Vendég') }}</h3>
                                    <div class="mt-1 flex">
                                        @for($i = 0; $i < $review->rating; $i++)
                                            <x-star-yellow />
                                        @endfor
                                    </div>
                                </div>
                            </div>

                            <p class="mt-6 flex-1 text-base leading-8 text-gray-600 dark:text-gray-300">
                                <x-typography>
                                    {!! $review->content->words(25) !!}
                                </x-typography>
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="bg-gray-100 px-6 py-20 dark:bg-gray-900">
        <div class="mx-auto max-w-6xl">
            <div class="text-center">
                <h2 class="text-4xl font-light text-gray-900 dark:text-white">{{ __('Kapcsolat') }}</h2>
                <p class="mt-4 text-gray-600 dark:text-gray-300">{{ __('Üzenet küldése vagy időpont egyeztetés') }}</p>
            </div>

            <div class="mt-12 grid gap-10 md:grid-cols-3">
                <div class="space-y-7 text-gray-700 dark:text-gray-300">
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ __('Telefon') }}:</p>
                        <a href="tel:+36706179465" class="mt-1 inline-flex items-center gap-2 text-[#00aaba]">
                            <x-icons.phone />
                            <span>06 70 617 9465</span>
                        </a>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ __('Email') }}:</p>
                        <a href="{{ route('contact') }}" class="mt-1 inline-flex items-center gap-2 text-[#00aaba]">
                            <x-icons.envelope />
                            <span>{{ __('Küldjön emailt') }}</span>
                        </a>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ __('Cím') }}:</p>
                        <p class="mt-1 leading-7">{{ __('Balansz Egészségfejlesztő Központ, 2. kerület Kút utca 3 fsz. 4') }}</p>
                    </div>
                </div>

                <form action="{{ route('contact') }}" class="space-y-4 md:col-span-2" x-data="{ accepted: false }">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="home-name" class="block text-sm font-semibold text-gray-800 dark:text-gray-200">{{ __('Név') }}</label>
                            <input id="home-name" type="text" class="mt-2 w-full border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-[#00aaba] focus:ring-[#00aaba] dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="home-email" class="block text-sm font-semibold text-gray-800 dark:text-gray-200">{{ __('E-mail') }}</label>
                            <input id="home-email" type="email" class="mt-2 w-full border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-[#00aaba] focus:ring-[#00aaba] dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <div>
                        <label for="home-message" class="block text-sm font-semibold text-gray-800 dark:text-gray-200">{{ __('Üzenet') }}</label>
                        <textarea id="home-message" rows="6" class="mt-2 w-full border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-[#00aaba] focus:ring-[#00aaba] dark:border-gray-700 dark:bg-gray-800 dark:text-white"></textarea>
                    </div>
                    <label class="flex items-start gap-3 text-sm leading-6 text-gray-600 dark:text-gray-300">
                        <input type="checkbox" class="mt-1 rounded border-gray-300 text-[#00aaba] focus:ring-[#00aaba]" x-model="accepted">
                        <span>{{ __('Az űrlap használatával elfogadom, hogy az adataim az adatkezelési tájékoztató szerint kerüljenek kezelésre.') }}</span>
                    </label>
                    <button type="submit" class="border-2 border-[#00aaba] bg-[#00aaba] px-8 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-[#008f9d] disabled:cursor-not-allowed disabled:opacity-50" x-bind:disabled="! accepted">
                        {{ __('Levélküldés') }}
                    </button>
                </form>
            </div>
        </div>
    </section>
</div>
