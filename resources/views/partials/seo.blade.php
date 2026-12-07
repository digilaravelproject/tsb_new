@if ($seo || isset($seoContents))
    @php
        $pageTitle = $pageTitle ?? 'Home';
        if (! isset($seoImage)) {
            $seoImage = @$seoContents->image;
        }
        $metaKeywords = @$seoContents->keywords ?? @$seo->keywords ?? [];
        if (is_string($metaKeywords)) {
            $metaKeywords = array_filter(array_map('trim', explode(',', $metaKeywords)));
        }
        $fallbackImage = @$seo->image ? getImage(getFilePath('seo') . '/' . $seo->image) : siteLogo();
        $resolvedImage = $seoImage ?: $fallbackImage;
    @endphp

    <meta name="title" Content="{{ gs()->siteName(__($pageTitle)) }}">
    <meta name="description" content="{{ @$seoContents->description ?? @$seo->description }}">
    <meta name="keywords" content="{{ implode(',', (array) $metaKeywords) }}">
    <link rel="shortcut icon" href="{{ siteFavicon() }}" type="image/x-icon">

    {{-- <!-- Apple Stuff --> --}}
    <link rel="apple-touch-icon" href="{{ siteLogo() }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="{{ gs()->siteName($pageTitle) }}">
    {{-- <!-- Google / Search Engine Tags --> --}}
    <meta itemprop="name" content="{{ gs()->siteName($pageTitle) }}">
    <meta itemprop="description" content="{{ @$seoContents->description ?? @$seo->description }}">
    <meta itemprop="image" content="{{ $resolvedImage }}">
    {{-- <!-- Facebook Meta Tags --> --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ @$seoContents->social_title ?? @$seo->social_title ?? $pageTitle }}">
    <meta property="og:description" content="{{ @$seoContents->social_description ?? @$seo->social_description ?? @$seoContents->description }}">
    <meta property="og:image" content="{{ $resolvedImage }}">
    @php $imgExt = pathinfo((string) $resolvedImage, PATHINFO_EXTENSION) ?: 'png'; @endphp
    <meta property="og:image:type" content="image/{{ $imgExt }}">
    @php $socialImageSize = @$seoContents->image_size ? explode('x', @$seoContents->image_size) : explode('x', getFileSize('seo')); @endphp
    <meta property="og:image:width" content="{{ $socialImageSize[0] ?? 1000 }}">
    <meta property="og:image:height" content="{{ $socialImageSize[1] ?? 1000 }}">
    <meta property="og:url" content="{{ url()->current() }}">
    {{-- <!-- Twitter Meta Tags --> --}}
    <meta name="twitter:card" content="summary_large_image">
@endif
