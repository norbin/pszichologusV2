@props(['data'])

<!-- Meta Tags -->
<meta name="description" content="{{ $data['description'] }}">
<meta name="keywords" content="{{ $data['keywords'] }}">
<meta name="author" content="{{ $data['author'] }}">
<meta name="robots" content="{{ $data['robots'] }}">
@if($data['image'])
    <meta name="image" content="{{ $data['image'] }}">
@endif
<link rel="canonical" href="{{ $data['canonical'] }}">

<!-- Open Graph Tags -->
<meta property="og:title" content="{{ $data['og']['title'] }}">
<meta property="og:description" content="{{ $data['og']['description'] }}">
<meta property="og:url" content="{{ $data['og']['url'] }}">
<meta property="og:type" content="{{ $data['og']['type'] }}">
<meta property="og:site_name" content="{{ $data['og']['site_name'] }}">
<meta property="og:locale" content="{{ $data['og']['locale'] }}">
@if($data['og']['image'])
    <meta property="og:image" content="{{ $data['og']['image'] }}">
    <meta property="og:image:secure_url" content="{{ $data['og']['image'] }}" />
@endif
