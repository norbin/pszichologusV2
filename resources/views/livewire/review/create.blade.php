<div class="dark:bg-gray-800 dark:text-white">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
            {{ __('Create Review') }}
        </h2>
    </x-slot>
    <form wire:submit.prevent="store">
        <!-- Content -->
        <div>
            <x-label for="content" value="{{ __('Content') }}" class="py-3" />
            <x-textarea wire:model="form.content" />
            <x-input-error for="form.content" class="mt-2" />
        </div>
        <!-- is_anonymous -->
        <div class="pb-1.5">
            <x-label for="is_anonymous" value="{{ __('Anonymousity') }}" class="py-3"/>
            <x-checkbox id="is_anonymous" wire:model.live="form.is_anonymous"/>
            <x-input-error for="form.is_anonymous" class="mt-2"/>
        </div>
        @if($form->is_anonymous)
            <!-- Anonymous Name -->
            <div class="">
                <x-label for="anonymous_name" value="{{ __('Anonymous Name') }}" class="py-3" />
                <x-input class="w-full" id="anonymous_name" type="text" wire:model="form.anonymous_name" />
                <x-input-error for="form.anonymous_name" class="mt-2" />
            </div>
        @endif

        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>

        <!-- Image -->
        <div class="">
            @if (isset($form->image))
                <img src="{{ $form->image->temporaryUrl() }}" alt="Uploaded image preview">
            @endif
            <x-label for="image" value="{{ __('Image') }}"/>
            <input type="file" id="image" class="" wire:model.live="form.image" />
            <x-input-error for="form.image" class="mt-2"/>
        </div>

        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>


        <div class="flex items-center space-x-2 pt-3">
            <!-- Rating -->
            <label for="rating-1" class="group p-2 hover:bg-yellow-100 rounded-full">
                <input type="radio" name="rating" value="1" id="rating-1" wire:model.live="form.rating" class="rating-input hidden" />
                @if($form->rating >= 1)
                    <x-star-yellow />
                @else
                    <x-star />
                @endif
            </label>
            <label for="rating-2" class="group p-2 hover:bg-yellow-100 rounded-full">
                <input type="radio" name="rating" value="2" id="rating-2" wire:model.live="form.rating" class="rating-input hidden" />
                @if($form->rating >= 2)
                    <x-star-yellow />
                @else
                    <x-star />
                @endif
            </label>
            <label for="rating-3" class="group p-2 hover:bg-yellow-100 rounded-full">
                <input type="radio" name="rating" value="3" id="rating-3" wire:model.live="form.rating" class="rating-input hidden" />
                @if($form->rating >= 3)
                    <x-star-yellow />
                @else
                    <x-star />
                @endif
            </label>
            <label for="rating-4" class="group p-2 hover:bg-yellow-100 rounded-full">
                <input type="radio" name="rating" value="4" id="rating-4" wire:model.live="form.rating" class="rating-input hidden" />
                @if($form->rating >= 4)
                    <x-star-yellow />
                @else
                    <x-star />
                @endif
            </label>
            <label for="rating-5" class="group p-2 hover:bg-yellow-100 rounded-full">
                <input type="radio" name="rating" value="5" id="rating-5" wire:model.live="form.rating" class="rating-input hidden" />
                @if($form->rating >= 5)
                    <x-star-yellow />
                @else
                    <x-star />
                @endif
            </label>
        </div>

        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>

        <div class="pt-5">
            <x-button>
                <div wire:loading class="pr-1">
                    <x-icons.spin />
                </div>
                {{ __('Send') }}
            </x-button>
        </div>
    </form>
    @push('trix-script')
        <script>
            document.addEventListener("trix-change", function(event) {
            @this.set('form.content', event.target.value);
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
</div>
