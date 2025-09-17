<div class="scale-100 p-6 bg-white dark:bg-gray-800 rounded-lg shadow-lg transition-all duration-300 ease-in-out transform hover:scale-105 focus:outline focus:outline-2 focus:outline-red-500">
    <x-slot name="title">
        {{ $article->title }}
    </x-slot>
    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoData($article)" />
        @endif
    @endpush
    <h2 class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white text-center">
        {{ $article->title }}
    </h2>
    <div class="mt-4 text-gray-700 dark:text-gray-300">
        <div class="float-none sm:float-none md:float-none lg:float-left pr-6 mr-6">
            @if(isset($article->images))
                @foreach($article->images as $key => $image)
                    @if($loop->first)
                        <img class="w-full lg:w-auto lg:max-w-sm" src="{{ asset('storage/' . $image->path . $image->name) }}" alt="{{ $image->name }}">
                    @endif
                @endforeach
            @endif
        </div>
        <div id="content" class="mt-1.5">
            {!! $article->content !!}
        </div>
    </div>

    @if(isset($article->links))
        @foreach($article->links as $key => $link)
            @if($loop->first)
                <div class="mt-4 text-gray-700 dark:text-green-300">
                    <a href="{{ $link->url }}">{{ $link->name }}</a>
                </div>
            @endif
        @endforeach
    @endif
    @push('styles')
        <style>
            #content ul {
                list-style-type: disc;
                margin-top: 1.25em;
                margin-bottom: 1.25em;
                padding-left: 1.6em;
            }
        </style>
    @endpush
</div>
