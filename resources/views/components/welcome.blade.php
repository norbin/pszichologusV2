<div class="p-6 lg:p-8 bg-white dark:bg-gray-800 dark:bg-gradient-to-bl dark:from-gray-700/50 dark:via-transparent border-b border-gray-200 dark:border-gray-700">
    <x-application-logo class="block h-12 w-auto" />

    <h1 class="mt-8 text-2xl font-medium text-gray-900 dark:text-white">
        {{ __('Welcome to my application!') }}
    </h1>

    <p class="mt-6 text-gray-500 dark:text-gray-400 leading-relaxed">
        <span>Az applikációmban betekintést nyerhet pszichológiai magánrendelésem világába. Célom, hogy biztonságos és támogató környezetet biztosítsak mindazok számára, akik lelki egészségük javításán szeretnének dolgozni. Szolgáltatásaim között megtalálhatók az egyéni konzultációk, párkapcsolati tanácsadás, stresszkezelési technikák és önismereti tréningek. Mindegyik alkalom személyre szabott, hogy az Ön egyedi helyzetére és céljaira koncentráljunk.</span><br><br>
        <span>Legyen szó életvezetési nehézségekről, szorongásról, depresszióról vagy kapcsolati problémákról, nálam megtalálja azt a szakmai támogatást, amely segít eligazodni a nehéz időszakokon. Tapasztalt pszichológusként fontosnak tartom, hogy együttérzéssel és ítélkezés nélkül közelítsek minden hozzám fordulóhoz, hiszen a gyógyulás alapja az őszinte és bizalmas légkör.</span><br><br>
        <span>Ha szeretne többet megtudni a szolgáltatásokról vagy időpontot foglalni, az applikációban könnyedén elérhet és kapcsolatba léphet velem. Kezdjen egy lépést önmaga felé, és fedezze fel, hogyan segíthet a pszichológiai tanácsadás lelki egyensúlya visszaállításában és fenntartásában. Várom szeretettel!</span>
    </p>
</div>

<div class="bg-gray-200 dark:bg-gray-800 bg-opacity-25 grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 p-6 lg:p-8">
    <div>
        <div class="flex items-center">
            <x-icons.newspaper />
            <h2 class="ms-3 text-xl font-semibold text-gray-900 dark:text-white">
                <a href="{{ route('programs.index') }}">{{__('Programs')}}</a>
            </h2>
        </div>

        <p class="mt-4 text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
            <span>Az applikáció segítségével könnyedén feliratkozhat különféle eseményekre, amelyek támogatják személyes fejlődését és lelki jólétét. Legyen szó workshopokról, előadásokról vagy csoportos foglalkozásokról, az események célja, hogy értékes tudást és gyakorlati eszközöket nyújtsanak a mindennapi élet kihívásainak kezeléséhez. Az eseményekre való regisztráció egyszerűen elvégezhető az alkalmazáson belül, ahol részletes információkat is találhat az időpontokról, helyszínekről és a részvétel feltételeiről. Ne hagyja ki a lehetőséget, hogy csatlakozzon egy inspiráló közösséghez, és tegyen egy lépést önmaga felé!</span>
        </p>

        <p class="mt-4 text-sm">
            <a href="{{ route('programs.index') }}" class="inline-flex items-center font-semibold text-indigo-700 dark:text-indigo-300">
                {{ __('Explore the live Programs') }}

                <x-icons.link-arrow />
            </a>
        </p>
    </div>

    <div>
        <div class="flex items-center">
            <x-icons.review />
            <h2 class="ms-3 text-xl font-semibold text-gray-900 dark:text-white">
                <a href="https://laracasts.com">{{ __('Contact and Reviews') }}</a>
            </h2>
        </div>

        <p class="mt-4 text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
            <span>Ha kérdése van, további információra van szüksége, vagy időpontot szeretne egyeztetni, kérem, lépjen kapcsolatba velem az applikáción keresztül – örömmel állok rendelkezésére! Amennyiben elégedett a szolgáltatásaimmal, kérem, ossza meg tapasztalatait másokkal is, hogy még többen részesülhessenek a lelki egyensúlyt támogató segítségben. Az Ön visszajelzése nemcsak számomra értékes, hanem azoknak is, akik még csak most keresnek megoldást a kihívásaikra. Köszönöm bizalmát és ajánlását!</span>
        </p>

        <p class="mt-4 text-sm">
            <a href="{{ route('reviews') }}" class="inline-flex items-center font-semibold text-indigo-700 dark:text-indigo-300">
                {{ __('Reviews') }}
                <x-icons.link-arrow />
            </a>
        </p>
    </div>
</div>
