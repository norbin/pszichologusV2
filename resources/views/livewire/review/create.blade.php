<div>
    <x-slot name="title">
        {{ __('Create Review') }}
    </x-slot>

    <x-public-page
        :eyebrow="__('Reviews')"
        :title="__('Create Review')"
        :description="__('Share your experience and help future clients understand what working together is like.')"
    >
        <form wire:submit="store" class="mx-auto max-w-3xl space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <x-form-field for="review-content" :label="__('Review')" error="form.content">
                <x-trix-editor id="review-content" model="form.content" />
            </x-form-field>

            <x-form-field for="rating" :label="__('Rating')" error="form.rating">
                <div class="flex items-center gap-2 pt-3">
                    @foreach (range(1, 5) as $rating)
                        <label
                            for="rating-{{ $rating }}"
                            class="group rounded-full p-2 transition hover:bg-yellow-100 focus-within:bg-yellow-100 dark:hover:bg-yellow-900/30 dark:focus-within:bg-yellow-900/30"
                        >
                            <input
                                type="radio"
                                name="rating"
                                value="{{ $rating }}"
                                id="rating-{{ $rating }}"
                                wire:model.live="form.rating"
                                class="sr-only"
                            />

                            @if($form->rating >= $rating)
                                <x-star-yellow />
                            @else
                                <x-star />
                            @endif
                        </label>
                    @endforeach
                </div>
            </x-form-field>

            <div x-data="{ isAnonymous: @entangle('form.is_anonymous') }">
                <label class="flex items-center gap-3">
                    <x-checkbox
                        id="is_anonymous"
                        wire:model="form.is_anonymous"
                        x-model="isAnonymous"
                    />

                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                        {{ __('Post anonymously') }}
                    </span>
                </label>

                <div
                    x-show="!isAnonymous"
                    x-transition
                    x-cloak
                >
                    <x-form-field
                        for="anonymous_name"
                        :label="__('Display name')"
                        error="form.anonymous_name"
                    >
                        <x-input
                            wire:model="form.anonymous_name"
                            id="anonymous_name"
                            class="w-full"
                        />
                    </x-form-field>
                </div>
            </div>

            <x-form-field for="image" :label="__('Image')" error="form.image">
                <x-input wire:model="form.image" id="image" type="file" class="w-full" accept="image/*" />
            </x-form-field>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('reviews') }}" class="text-sm font-semibold text-gray-600 transition hover:text-gray-950 dark:text-gray-300 dark:hover:text-white">
                    {{ __('Cancel') }}
                </a>

                <button
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-gray-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 disabled:cursor-wait disabled:opacity-70 dark:bg-white dark:text-gray-950 dark:hover:bg-teal-100 dark:focus:ring-offset-gray-900"
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="store,form.image"
                >
                    <span wire:loading wire:target="store,form.image">
                        <x-icons.spin />
                    </span>
                    {{ __('Send Review') }}
                </button>
            </div>
        </form>
    </x-public-page>
</div>
