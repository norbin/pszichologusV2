<div>
    <x-slot name="title">
        {{ __('Programs') }}
    </x-slot>

    <x-public-page
        :eyebrow="__('Programs')"
        :title="__('Programs')"
        :description="__('Upcoming workshops and appointments you can join.')"
    >
        @if($programs->isEmpty())
            <p class="rounded-lg border border-dashed border-gray-300 p-8 text-center text-gray-600 dark:border-gray-700 dark:text-gray-300">
                {{ __('There are no active programs.') }}
            </p>
            @if($pastPrograms->isNotEmpty())
                <h2 class="mt-8 text-2xl font-semibold text-gray-950 dark:text-white">{{ __('Past programs') }}</h2>
            @endif
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            @foreach($programs->isEmpty() ? $pastPrograms : $programs as $program)
                @php
                    $image = $program->images->first();
                @endphp

                <article class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                    @if($image)
                        <a href="{{ route('programs.show', ['program' => $program]) }}" class="block aspect-[16/9] overflow-hidden bg-gray-100 dark:bg-gray-800">
                            <img class="h-full w-full object-cover" src="{{ $image->url }}" alt="{{ $image->name }}">
                        </a>
                    @else

                    @endif

                    <div class="space-y-5 p-6">
                        <div class="space-y-3">
                            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                                {{ $program->title }}
                            </h2>

                            <p class="text-sm leading-7 text-gray-600 dark:text-gray-300">
                                <x-typography>
                                    {!! $program->description !!}
                                </x-typography>
                            </p>
                        </div>

                        <dl class="grid gap-3 text-sm text-gray-600 dark:text-gray-300 sm:grid-cols-2">
                            <div>
                                <dt class="font-semibold text-gray-950 dark:text-white">{{ __('Start Date') }}</dt>
                                <dd>{{ \Carbon\Carbon::make($program->date)->translatedFormat('Y F d l H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-gray-950 dark:text-white">{{ __('Location') }}</dt>
                                <dd>{{ $program->location }}</dd>
                            </div>
                        </dl>

                        <a href="{{ route('programs.show', ['program' => $program]) }}" class="inline-flex items-center justify-center rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:bg-white dark:text-gray-950 dark:hover:bg-teal-100 dark:focus:ring-offset-gray-900">
                            {{ __('Go to program') }}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </x-public-page>
</div>
