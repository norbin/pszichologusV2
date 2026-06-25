@props([
    'eyebrow' => null,
    'title' => null,
    'description' => null,
])

<section {{ $attributes->merge(['class' => 'mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8']) }}>
    @if($eyebrow || $title || $description)
        <header class="mx-auto mb-10 max-w-3xl text-center">
            @if($eyebrow)
                <p class="text-sm font-semibold uppercase tracking-wide text-teal-700 dark:text-teal-300">
                    {{ $eyebrow }}
                </p>
            @endif

            @if($title)
                <h1 class="mt-3 text-3xl font-semibold text-gray-950 dark:text-white sm:text-4xl">
                    {{ $title }}
                </h1>
            @endif

            @if($description)
                <p class="mt-4 text-base leading-8 text-gray-600 dark:text-gray-300">
                    {{ $description }}
                </p>
            @endif
        </header>
    @endif

    {{ $slot }}
</section>
