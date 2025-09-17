<content class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
    <x-slot name="title">
        {{ __('Articles') }}
    </x-slot>
    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoForArticles()" />
        @endif
    @endpush
    <div class="max-w-7xl mx-auto p-6 lg:p-8">
        @foreach($articles as $article)
            <div class="bg-white">
                <div class="mx-auto max-w-7xl py-8 sm:px-6 sm:py-8 lg:px-8 bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:text-white">
                    <div class="relative isolate overflow-hidden dark:bg-gray-900 px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">

                        <div class="pb-10 mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                            <h2 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">
                                <a href="{{ route('articles.show', ['article' => $article]) }}" >
                                    {{ $article->title }}
                                </a>
                            </h2>
                            <p class="mt-6 text-lg leading-8 text-gray-950 dark:text-gray-300">
                                {!! \Livewire\str($article->content)->words(60) !!}
                            </p>
                            <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
                                <x-button>
                                    <a href="{{ route('articles.show', ['article' => $article]) }}" >
                                        {{ __('Read') }}
                                    </a>
                                </x-button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</content>
