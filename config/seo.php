<?php

return [
    /**
     * Use this setting to specify the path to the sitemap of your website.
     */
    'sitemap' => 'sitemap.xml',

    /**
     * Use this setting to specify the default value of the robots meta tag. `<meta name="robots" content="noindex">`
     * Overwrite it with the robots attribute of the SEOData object. `SEOData->robots = 'noindex, nofollow'`
     * "max-snippet:-1" Use n chars (-1: Search engine chooses) as a search result snippet.
     * "max-image-preview:large" Max size of a preview in search results.
     * "max-video-preview:-1" Use max seconds (-1: There is no limit) as a video snippet in search results.
     * See https://developers.google.com/search/docs/advanced/robots/robots_meta_tag
     * Default: 'max-snippet:-1, max-image-preview:large, max-video-preview:-1'
     */
    'robots' => 'max-snippet:-1,max-image-preview:large',
    'keywords' => 'Pszichológus, magánrendelés, pszichológia',
    'author' => 'Gáti Szilvia',
    'programs' => [
        'title' => 'Programs',
        'description' => 'Családállítás és egyéb események, programok',
        'image' => env('APP_URL').'/storage/reviews-images/review-google.jpeg',
    ],
    'reviews' => [
        'title' => 'Reviews',
        'description' => 'Rólam mondták',
        'image' => env('APP_URL').'/storage/reviews-images/review-google.jpeg',
    ],
    'articles' => [
        'title' => 'Publikált cikkeim',
        'description' => 'Üdvözlöm a lelki jólét szentélyében! Pszichológusokkal foglalkozó cikkeim iránytűt jelentenek az emberi psziché bonyolultságaiban való eligazodáshoz. Merüljön el az érzelmi rugalmasságról, az interperszonális dinamikáról és a teljes élethez szükséges stratégiákról szóló megvilágosító cikkeimben. Cikkeim által kínált bölcsességgel nyissa ki a mentális rugalmasság és az érzelmi intelligencia kapuit pszichológusként szakszerűen elkészített cikkeimel merüljön el olyan témákban, amelyek átfogják az emberi érzelmek, kapcsolatok és a személyes fejlődés spektrumát. Ezek a cikkek útmutatóként szolgálnak önmaga mélyebb megértéséhez, valamint a rugalmas és virágzó gondolkodásmód kialakításához szükséges eszközökhöz.',
    ],
    'landing_page' => [
        'title' => 'Pszichológus Gáti Szilvia',
        'description' => 'Üdvözlöm a lelki jólét szentélyében! Pszichológusokkal foglalkozó cikkeim iránytűt jelentenek az emberi psziché bonyolultságaiban való eligazodáshoz. Merüljön el az érzelmi rugalmasságról, az interperszonális dinamikáról és a teljes élethez szükséges stratégiákról szóló megvilágosító cikkeimben. Cikkeim által kínált bölcsességgel nyissa ki a mentális rugalmasság és az érzelmi intelligencia kapuit pszichológusként szakszerűen elkészített cikkeimel merüljön el olyan témákban, amelyek átfogják az emberi érzelmek, kapcsolatok és a személyes fejlődés spektrumát. Ezek a cikkek útmutatóként szolgálnak önmaga mélyebb megértéséhez, valamint a rugalmas és virágzó gondolkodásmód kialakításához szükséges eszközökhöz.',
    ],
];
