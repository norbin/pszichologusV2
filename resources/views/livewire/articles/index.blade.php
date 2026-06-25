<div>
    <x-slot name="title">
        {{ __('Articles') }}
    </x-slot>

    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoForArticles()" />
        @endif
    @endpush

    <x-public-page
        :eyebrow="__('Articles')"
        :title="__('Articles')"
        :description="__('Thoughts and practical guidance for self-knowledge, relationships, and emotional balance.')"
    >
        <div class="grid gap-6 md:grid-cols-2">
            @forelse($articles as $article)
                @php
                    $image = $article->images->first();
                @endphp

                <article class="flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-gray-700 dark:bg-gray-900">
                    @if($image)
                        <a href="{{ route('articles.show', ['article' => $article]) }}" class="block aspect-[16/9] overflow-hidden bg-gray-100 dark:bg-gray-800">
                            <img class="h-full w-full object-cover" src="{{ asset('storage/'.$image->path.$image->name) }}" alt="{{ $image->name }}">
                        </a>
                    @endif

                    <div class="flex flex-1 flex-col gap-5 p-6">
                        <div class="space-y-3">
                            <h2 class="text-xl font-semibold leading-7 text-gray-950 dark:text-white">
                                <a href="{{ route('articles.show', ['article' => $article]) }}" class="hover:text-teal-700 dark:hover:text-teal-300">
                                    {{ $article->title }}
                                </a>
                            </h2>

                            <p class="text-sm leading-7 text-gray-600 dark:text-gray-300">
                                {{ \Illuminate\Support\Str::of(strip_tags($article->content))->words(36) }}
                            </p>
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('articles.show', ['article' => $article]) }}" class="inline-flex items-center justify-center rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:bg-white dark:text-gray-950 dark:hover:bg-teal-100 dark:focus:ring-offset-gray-900">
                                {{ __('Read') }}
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="rounded-lg border border-dashed border-gray-300 p-8 text-center text-gray-600 dark:border-gray-700 dark:text-gray-300">
                    {{ __('There are no articles yet.') }}
                </p>
            @endforelse
        </div>
    </x-public-page>
</div>
