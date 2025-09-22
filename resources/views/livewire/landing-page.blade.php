<div class="flex-col relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
    <x-slot name="title">
        {{ __('Gáti Szilvia') }}
    </x-slot>
    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoForLandingPage()" />
        @endif
    @endpush
    <div class="bg-white">
        <div class="mx-auto max-w-7xl py-8 sm:px-6 sm:py-8 lg:px-8 bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:text-white">
            <div class="relative isolate overflow-hidden dark:bg-gray-900 px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
                <x-icons.landingpage />
                <div class="pb-10 mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                    <h2 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">{{ __('Bemutatkozás') }}</h2>
                    <p class="mt-6 text-lg leading-8 text-gray-950 dark:text-gray-300">Hiszek abban, hogy a nehézségek és megbotlások lehetőséget adnak a fejlődésre és az önismeretre. Pszichológusként hipnoterápia és családállítás segítségével támogatom a hozzám fordulókat, hogy megtalálják saját útjukat, és a felfedezés örömével lépjenek tovább. Saját küzdelmeimből és önismereti munkámból merítve, empátiával és szakértelemmel kísérlek a belső változások felé vezető úton.</p>
                    <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
                        <a href="{{ url('') }}" class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">{{ __('Bemutatkozas') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white">
        <div class="mx-auto max-w-7xl py-8 sm:px-6 sm:py-8 lg:px-8 bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:text-white">
            <div class="relative isolate overflow-hidden dark:bg-gray-900 px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
                <x-icons.landingpage />
                <div class="pb-10 mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                    <h2 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">{{ __('Miben segíthetek') }}</h2>
                    <p class="mt-6 text-lg leading-8 text-gray-950 dark:text-gray-300">Szakértő segítséget nyújtok az életvezetési nehézségek, az önismeret fejlesztése és a különféle krízishelyzetek megoldásában. Támogatóan kísérem a hozzám fordulókat a nehéz időszakokban, legyen szó kapcsolati problémákról, gyászról, döntési dilemmákról vagy a magány érzéséről. Célom, hogy segítsem az embereket a belső egyensúlyuk megtalálásában és a változások elfogadásában.</p>
                    <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
                        <a href="{{ url('') }}" class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">{{ __('Miben segíthetek') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white">
        <div class="mx-auto max-w-7xl py-8 sm:px-6 sm:py-8 lg:px-8 bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:text-white">
            <div class="relative isolate overflow-hidden dark:bg-gray-900 px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
                <x-icons.landingpage />
                <div class="pb-10 mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                    <h2 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">{{ __('Events') }}</h2>
                    <p class="mt-6 text-lg leading-8 text-gray-950 dark:text-gray-300">A családállítás technikáját alkalmazva a csoport tagjaival a közösen teremtjük meg a segítő teret, ahol lehetőség nyílik a fejlődésre, gyógyulásra és a változásra.</p>
                    <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
                        <a href="{{ route('events.lives') }}" class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">{{ __('Events') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white">
        <div class="mx-auto max-w-7xl py-8 sm:px-6 sm:py-8 lg:px-8 bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:text-white">
            <div class="relative isolate overflow-hidden dark:bg-gray-900 px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
                <x-icons.landingpage />
                <div class="pb-10 mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                    <h2 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">{{ __('Articles') }}</h2>
                    <p class="mt-6 text-lg leading-8 text-gray-950 dark:text-gray-300">Itt megtalálható az általam írt pszichológiai témájú cikkek, melyekből gyakorlati tanácsokat, inspirációkat kaphat. Remélem iránytűt jelentenek majd az emberi psziché bonyolultságaiban való eligazodáshoz.  Javára szolgálhatnak a személyes fejlődés terén. Jó olvasást kívánok!</p>
                    <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
                        <a href="{{ route('articles') }}" class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">{{ __('Articles') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white">
        <div class="mx-auto max-w-7xl py-8 sm:px-6 sm:py-8 lg:px-8 bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:text-white">
            <div class="relative isolate overflow-hidden dark:bg-gray-900 px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
                <x-icons.landingpage />
                <div class="pb-10 mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                    <h2 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">{{ __('Reviews') }}</h2>
                    <p class="mt-6 text-lg leading-8 text-gray-950 dark:text-gray-300">A visszajelzések fontosak számomra, mert tükrözik a közös munka eredményeit. Olvasson el néhány korábbi tapasztalatot azoktól, akik már részt vettek nálam terápián! Az őszinte visszajelzéseik megmutatják, hogyan segíthethetek a változásban és az élet kihívásainak kezelésében. </p>
                    <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
                        <a href="{{ route('reviews') }}" class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">{{ __('Reviews') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white">
        <div class="mx-auto max-w-7xl py-8 sm:px-6 sm:py-8 lg:px-8 bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:text-white">
            <div class="relative isolate overflow-hidden dark:bg-gray-900 px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
                <x-icons.landingpage />
                <div class="pb-10 mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                    <h2 class="text-3xl font-bold tracking-tight dark:text-white sm:text-4xl">{{ __('Contact') }}</h2>

                    <div>
                        <table class="table-auto mt-10 w-full text-lg leading-8 text-gray-950 dark:text-gray-300">
                            <tr>
                                <th>
                                    Telefonszám
                                </th>
                                <td>
                                    <div class="flex items-center space-x-2">
                                        <x-icons.phone />
                                        <a href="tel:+36706179465">06 70 617 9465</a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>
                                    <a href="{{ route('contact') }}">
                                        <div class="flex items-center space-x-2">
                                            <x-icons.envelope />
                                            <span>Küldjön emailt</span>
                                        </div>

                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Cím</th>
                                <td>
                                    Balansz Egészségfejlesztő Központ, 2. kerület Kút utca 3 fsz. 4
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
                        <a href="{{ route('contact') }}" class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">{{ __('Contact') }}</a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
