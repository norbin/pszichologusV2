@props([
    'id',
    'model',
])

<div
    wire:ignore
    x-data="trixEditor($wire.entangle(@js($model)))"
    {{ $attributes->only('class') }}
>
    <input id="{{ $id }}" type="hidden" x-ref="input">

    <trix-editor
        input="{{ $id }}"
        x-ref="editor"
        x-on:trix-file-accept.prevent
        class="min-h-40 w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
    ></trix-editor>
</div>
