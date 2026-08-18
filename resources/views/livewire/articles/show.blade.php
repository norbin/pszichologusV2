<article>
    <x-slot name="title">
        {{ $article->title }}
    </x-slot>

    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoData($article)" />
        @endif
    @endpush

    @php
        $image = $article->images->first();
        $link = $article->links->first();
        $pageLinkUrl = $article->link ?? $link?->url;
        $pageLinkLabel = $link?->name ?: $pageLinkUrl;
    @endphp

    <x-public-page :title="$article->title">
        @if($image)
            <div class="mb-10 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-900">
                <img class="max-h-[34rem] w-full object-cover" src="{{ $image->url }}" alt="{{ $image->name }}">
            </div>
        @endif

        <div class="mx-auto max-w-3xl">
            <x-typography>
                {!! $article->content !!}
            </x-typography>

            @if($pageLinkUrl)
                <div class="mt-10 border-t border-gray-200 pt-6 dark:border-gray-700">
                    <a href="{{ $pageLinkUrl }}" class="inline-flex items-center text-sm font-semibold text-teal-700 hover:text-teal-900 dark:text-teal-300 dark:hover:text-teal-100">
                        {{ $pageLinkLabel }}
                    </a>
                </div>
            @endif
        </div>
    </x-public-page>
</article>
