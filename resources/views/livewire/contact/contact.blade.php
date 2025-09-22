<div class="mx-auto max-w-7xl py-8 sm:px-6 sm:py-8 lg:px-8 bg-gray-100 dark:bg-dots-lighter dark:bg-gray-800 selection:text-white">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
            {{ __('Contact') }}
        </h2>
    </x-slot>
    <div class="'md:grid md:grid-cols-3 md:gap-6'">
        <form wire:submit="save">
            <div class="py-1.5 flex flex-col">
                <label for="name">
                    <div class="pl-1 flex items-center space-x-2 font-bold">
                        {{__('Name')}}
                    </div>
                </label>
                <x-input wire:model="form.name" id="name" class="mt-2 w-full" />
                <x-input-error for="form.name" />
            </div>
            <div class="py-1.5 flex flex-col">
                <label for="email">
                    <div class="pl-1 flex items-center space-x-2 font-bold">
                        {{__('Email')}}
                    </div>
                </label>
                <x-input wire:model="form.email" id="email" class="mt-2 w-full" />
                <x-input-error for="form.email" />
            </div>
            <div class="py-1.5 flex flex-col">
                <label for="message">
                    <div class="pl-1 flex items-center space-x-2 font-bold">
                        {{__('Message')}}
                    </div>
                </label>
                <x-textarea wire:model="form.message" id="message" class="mt-2 w-full" />
                <x-input-error for="form.message" />
            </div>
            <div class="flex flex-row">
                <x-button>
                    <div wire:loading class="pr-1">
                        <x-icons.spin />
                    </div>
                    {{ __('Send') }}
                </x-button>
            </div>
        </form>
    </div>
    <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>
    <h3 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">Rendelés</h3>
    <ul class="p-2">
        <li>Kedd 10:00 - 20:00</li>
        <li>Szerda 10:00 - 14:00</li>
        <li>Csütörtök 10:00 - 20:00</li>
    </ul>
    <div class="my-16 border-t border-gray-300 dark:border-gray-700"></div>
    <h3 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">Árak</h3>
    <ul>
        <li>Egyéni tanácsadás: 21 000 Ft/50 perc</li>
        <li>Egyéni családállítás: 25 000 Ft/1,5 óra</li>
        <li>Családállítás: 20 000 Ft</li>
        <li>Segítői részvétel: 8000 Ft</li>
        <li>Online tanácsadás is elérhető</li>
    </ul>
    <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>
    <table class="table-auto mt-10 w-full text-lg leading-8 text-gray-950 dark:text-gray-300">
        <tr>
            <td>
                Telefonszám
            </td>
            <td>
                <div class="flex items-center space-x-2">
                    <x-icons.phone />
                    <a href="tel:+36706179465">06 70 617 9465</a>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                Cím
            </td>
            <td>
                <div class="flex items-center space-x-2">
                    <x-icons.envelope />
                    <span>Balansz Egészségfejlesztő Központ, 2. kerület Kút utca 3 fsz. 4</span>
                </div>
            </td>
        </tr>
    </table>
    <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>
    <div class="w-full">
        <iframe height="500" width="600" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2694.751179083206!2d19.029255777020285!3d47.514236771181494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4741dc0fce1b8b5b%3A0x17dbd5ed624b3cb8!2zQmFsYW5zeiBFZ8Opc3pzw6lnZmVqbGVzenTFkSBLw7Z6cG9udA!5e0!3m2!1shu!2shu!4v1728848110583!5m2!1shu!2shu"  style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

</div>
