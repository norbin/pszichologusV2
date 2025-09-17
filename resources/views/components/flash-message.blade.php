@props(['type'])

<div
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 3000)"
    x-show="show"
    x-transition
    @class([
        'fixed top-5 right-5 px-6 py-3 rounded-lg shadow-lg z-50 text-white',
        'bg-blue-500' => $type === 'success',
        'bg-red-500' => $type === 'danger',
    ])>
    {{ session('message') }}
</div>
