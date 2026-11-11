<div>
    <x-slot name="title">
        {{ __('Contact') }}
    </x-slot>

    <x-public-page
        :title="__('Contact')"
        :description="__('Send a message or find the current consultation times, prices, and location.')"
    >
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <form wire:submit="save" class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900" x-data="{ accepted: false }">
                <input
                    type="text"
                    wire:model="form.website"
                    class="hidden"
                    tabindex="-1"
                    autocomplete="off"
                />
                <x-form-field for="name" :label="__('Name')" error="form.name">
                    <x-input wire:model="form.name" id="name" class="w-full" autocomplete="name" />
                </x-form-field>

                <x-form-field for="email" :label="__('Email')" error="form.email">
                    <x-input wire:model="form.email" id="email" class="w-full" autocomplete="email" type="email" />
                </x-form-field>

                <x-form-field for="message" :label="__('Message')" error="form.message">
                    <x-textarea wire:model="form.message" id="message" class="min-h-40 w-full" />
                </x-form-field>

                <label class="flex items-start gap-3 text-sm leading-6 text-gray-600 dark:text-gray-300">
                    <input type="checkbox" class="mt-1 rounded border-gray-300 text-[#00aaba] focus:ring-[#00aaba]" x-model="accepted">
                    <span>{{ __('By using this form, I agree that my data will be processed in accordance with the privacy notice.') }}</span>
                </label>

                <button
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-gray-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 disabled:cursor-wait disabled:opacity-70 dark:bg-white dark:text-gray-950 dark:hover:bg-teal-100 dark:focus:ring-offset-gray-900"
                    type="submit"
                    x-bind:disabled="! accepted"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >
                    <span wire:loading wire:target="save">
                        <x-icons.spin />
                    </span>
                    {{ __('Send') }}
                </button>
            </form>

            <aside class="space-y-6">
                <section class="rounded-lg border border-gray-200 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-900">
                    <h2 class="text-lg font-semibold text-gray-950 dark:text-white">{{ __('Consultation hours') }}</h2>
                    <dl class="mt-4 space-y-3 text-sm text-gray-600 dark:text-gray-300">
                        <div class="flex justify-between gap-4">
                            <dt>{{ __('Tuesday') }}</dt>
                            <dd class="font-medium text-gray-950 dark:text-white">10:00 - 20:00</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt>{{ __('Wednesday') }}</dt>
                            <dd class="font-medium text-gray-950 dark:text-white">10:00 - 14:00</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt>{{ __('Thursday') }}</dt>
                            <dd class="font-medium text-gray-950 dark:text-white">10:00 - 20:00</dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-lg border border-gray-200 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-900">
                    <h2 class="text-lg font-semibold text-gray-950 dark:text-white">Árak</h2>
                    <ul class="mt-4 space-y-3 text-sm leading-6 text-gray-600 dark:text-gray-300">
                        @foreach ($serviceCosts as $serviceCost)
                            <li wire:key="service-cost-{{ $serviceCost->id }}">
                                {{ $serviceCost->name }}: {{ $serviceCost->formatted_price }}
                            </li>
                        @endforeach
                        <li>Online tanácsadás is elérhető</li>
                    </ul>
                </section>
            </aside>
        </div>

        <section class="mt-10 grid gap-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900 lg:grid-cols-[22rem_1fr]">
            <div class="space-y-5 text-sm text-gray-600 dark:text-gray-300">
                <div>
                    <h2 class="text-lg font-semibold text-gray-950 dark:text-white">{{ __('Location') }}</h2>
                </div>
                <div class="flex items-center gap-3">
                    <x-icons.phone />
                    <a href="tel:+36706179465" class="font-semibold text-teal-700 hover:text-teal-900 dark:text-teal-300 dark:hover:text-teal-100">06 70 617 9465</a>
                </div>
                <div class="flex items-start gap-3">
                    <x-icons.envelope />
                    <span>{{ __('Balansz Health Development Centre, Kút Street 3, Ground Floor 4, District 2') }}</span>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                <iframe class="h-80 w-full border-0 lg:h-96" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2694.751179083206!2d19.029255777020285!3d47.514236771181494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4741dc0fce1b8b5b%3A0x17dbd5ed624b3cb8!2zQmFsYW5zeiBFZ8Opc3pzw6lnZmVqbGVzenTFkSBLw7Z6cG9udA!5e0!3m2!1shu!2shu!4v1728848110583!5m2!1shu!2shu" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
    </x-public-page>
</div>
