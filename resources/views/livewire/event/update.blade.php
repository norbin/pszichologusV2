<div class="dark:bg-gray-800 dark:text-white">
    @if (session('message'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3000)"
            x-show="show"
            x-transition
            class="fixed top-5 right-5 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('message') }}
        </div>
    @endif
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
            {{ __('Update') }}
        </h2>
    </x-slot>
    <form wire:submit.prevent="update">
        <!-- Title -->
        <div class="">
            <x-label for="title" value="{{ __('Title') }}" class="py-3" />
            <x-input class="w-full" id="title" type="text" wire:model="eventForm.title" required autocomplete="title" />
            <x-input-error for="eventForm.title" class="mt-2" />
        </div>

        <!-- Description -->
        <div wire:ignore class="">
            <x-label for="content" value="{{ __('Content') }}" class="py-3" />
            <input id="content" wire:model="eventForm.description" type="hidden" name="content" class="relative">
            <x-trix-editor />
            <x-input-error for="eventForm.description" class="mt-2" />
        </div>

        <!-- Start Date -->
        <div wire:ignore class="">
            <x-label for="formDate" value="{{ __('Date') }}" class="py-3" />
            <x-input wire:model="eventForm.date" class="" name="form.date" id="formDate" placeholder="Pick a date"/>
            <x-input-error for="eventForm.date" class="mt-2"/>
        </div>

        <!-- Location -->
        <div class="">
            <x-label for="location" value="{{ __('Location') }}" class="py-3" />
            <x-input class="w-full" id="location" type="text" wire:model="eventForm.location" required />
            <x-input-error for="eventForm.location" class="mt-2" />
        </div>

        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>

        <!-- Image -->
        <div class="">
            @if ($imageForm->existingImage)
                <div class="relative inline-block">
                    <img src="{{ asset('storage/' . $imageForm->existingImage->path . $imageForm->existingImage->name) }}" alt="{{ $imageForm->existingImage->name }}"
                         width="300" height="300" class="block">
                    <span class="absolute top-0 right-0 bg-red-500 text-white text-xs font-bold rounded-full px-2 py-1 cursor-pointer"
                          wire:click="deleteImage">
                        X
                    </span>
                </div>
            @elseif(isset($imageForm->image))
                <img src="{{ $imageForm->image->temporaryUrl() }}" alt="Uploaded image preview">
            @endif
            <x-label for="image" value="{{ __('Image') }}"/>
            <input type="file" id="image" class="" wire:model.live="imageForm.image" />
            <x-input-error for="imageForm.image" class="mt-2"/>
        </div>

        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>

        <!-- Seo -->
        <div class="">
            <x-label for="description" value="Description" class="py-3"/>
            <x-input class="w-full" id="description" type="text" wire:model="seoForm.description" autocomplete="description" />
            <x-input-error for="seoForm.description" class="mt-2" />
        </div>

        <div class="">
            <x-label for="keywords" value="Keywords" class="py-3"/>
            <x-input class="w-full" id="keywords" type="text" wire:model="seoForm.keywords" autocomplete="keywords" />
            <x-input-error for="seoForm.keywords" class="mt-2" />
        </div>

        <div class="">
            <x-label for="robots" value="Robots" class="py-3"/>
            <x-input class="w-full" id="robots" type="text" wire:model="seoForm.robots" autocomplete="robots" />
            <x-input-error for="seoForm.robots" class="mt-2" />
        </div>

        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>

        <div class="pt-5">
            <x-button>
                <div wire:loading class="pr-1">
                    <x-icons.spin />
                </div>
                {{ __('Update') }}
            </x-button>
        </div>
    </form>
    @push('trix-script')
        <script>
            document.addEventListener("trix-change", function(event) {
            @this.set('eventForm.content', event.target.value);
            });

            // Prevent new lines from being automatically treated as list items
            document.addEventListener("keydown", function(event) {
                if (event.key === "Enter" && event.target.tagName.toLowerCase() === "trix-editor") {
                    // If it's the Enter key, prevent the default behavior
                    let editor = event.target;
                    let selection = editor.editor.getSelectedRange();
                    let currentElement = editor.editor.getSelectedElement();
                    // Check if the selection is inside a list (<ul> or <ol>)
                    if (currentElement && (currentElement.tagName === "UL" || currentElement.tagName === "OL")) {
                        // Allow Enter to create a new list item if inside a list
                        return;
                    }
                    if (selection[0] === selection[1] && event.target.innerHTML.indexOf("<ul>") === -1) {
                        // Allow the Enter key press for non-list content
                        return;
                    }
                    event.preventDefault();
                }
            });
        </script>
    @endpush
        @push('flatpickr')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    flatpickr('#formDate', {
                        enableTime: true,
                        dateFormat: "Y-m-d H:i:m",
                        minDate: "today",
                        defaultDate: "09:00",
                        onChange: function (selectedDates, dateStr) {
                            // Sync with Livewire
                        @this.set('eventForm.date', dateStr);
                        }
                    });
                });
            </script>
        @endpush
</div>

