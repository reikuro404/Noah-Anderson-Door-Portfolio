@php
$map = [
    'seo-expert' => 'service_seo.html',
    'meta-ads' => 'service_meta.html',
    'google-ads' => 'service_google.html',
    'shopify-store-management' => 'service_shopify.html',
];
$file = resource_path('views/raw/' . ($map[$service['slug']] ?? 'service_seo.html'));
@endphp
{!! file_get_contents($file) !!}
