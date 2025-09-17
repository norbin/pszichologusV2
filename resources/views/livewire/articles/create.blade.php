<div class="dark:bg-gray-800 dark:text-white">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
            {{ __('Create Article') }}
        </h2>
    </x-slot>
    <form wire:submit.prevent="save">
        <!-- Title -->
        <div class="">
            <x-label for="title" value="{{ __('Title') }}" class="py-3" />
            <x-input class="w-full" id="title" type="text" wire:model="form.title" required autocomplete="title" />
            <x-input-error for="form.title" class="mt-2" />
        </div>

        <!-- Content -->
        <div wire:ignore class="">
            <x-label for="content" value="{{ __('Content') }}" class="py-3" />
            <input id="content"  type="hidden" wire:model="form.content" name="content" class="relative" />
            <x-trix-editor />
            <x-input-error for="form.content" class="mt-2" />
        </div>

        <!-- Published -->
        <div class="pb-1.5">
            <x-label for="Active" value="{{ __('Published') }}" class="py-3"/>
            <x-checkbox id="active" wire:model="form.published"/>
            <x-input-error for="form.published" class="mt-2"/>
        </div>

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

        <!-- Link -->
        <div class="">
            <x-label for="name" value="Name of the URL" class="py-3"/>
            <x-input class="w-full" id="name" type="text" wire:model="form.name" autocomplete="name" />
            <x-input-error for="form.name" class="mt-2" />
        </div>

        <div class="">
            <x-label for="link_url" value="URL" class="py-3"/>
            <x-input class="w-full" id="link_url" type="text" wire:model="form.link_url" autocomplete="link_url" />
            <x-input-error for="form.link_url" class="mt-2" />
        </div>

        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>

        <!-- Seo -->
        <div class="">
            <x-label for="description" value="Description default value: 100 char of the content" class="py-3"/>
            <x-input class="w-full" id="description" type="text" wire:model="form.description" autocomplete="description" />
            <x-input-error for="form.description" class="mt-2" />
        </div>

        <div class="">
            <x-label for="keywords" value="Keywords default value: seo.keywords" class="py-3"/>
            <x-input class="w-full" id="keywords" type="text" wire:model="form.keywords" autocomplete="keywords" />
            <x-input-error for="form.keywords" class="mt-2" />
        </div>

        <div class="">
            <x-label for="robots" value="Robots default value: seo.robots" class="py-3"/>
            <x-input class="w-full" id="robots" type="text" wire:model="form.robots" autocomplete="robots" />
            <x-input-error for="form.robots" class="mt-2" />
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
