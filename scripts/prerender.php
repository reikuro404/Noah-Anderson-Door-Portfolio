<?php
/**
 * Pre-renders every public Laravel Blade route + Vite React build into ./dist
 * so the site can be deployed as fast static assets on Cloudflare Workers (`cf deploy ./dist`).
 */
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$dist = __DIR__ . '/../dist';

// Wipe old dist
if (is_dir($dist)) {
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dist, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($dist);
}
mkdir($dist, 0777, true);

$routes = [
    '/' => 'index.html',
    '/seo-expert' => 'seo-expert/index.html',
    '/meta-ads' => 'meta-ads/index.html',
    '/google-ads' => 'google-ads/index.html',
    '/shopify-store-management' => 'shopify-store-management/index.html',
    '/results' => 'results/index.html',
    '/pricing' => 'pricing/index.html',
    '/process' => 'process/index.html',
    '/playbooks' => 'playbooks/index.html',
    '/about' => 'about/index.html',
    '/contact' => 'contact/index.html',
    '/audit' => 'audit/index.html',
    '/legal' => 'legal/index.html',
];

foreach ($routes as $uri => $outFile) {
    $request = Illuminate\Http\Request::create($uri, 'GET');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    if ($status !== 200) {
        fwrite(STDERR, "FAIL $uri -> HTTP $status\n");
        exit(1);
    }
    $html = $response->getContent();
    $html = str_replace('http://localhost/', '/', $html);
    $html = str_replace('http://localhost', '', $html);

    $target = $dist . '/' . $outFile;
    $dir = dirname($target);
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    file_put_contents($target, $html);
    echo "Rendered $uri -> dist/$outFile (" . strlen($html) . " B)\n";
    $kernel->terminate($request, $response);
}

// Copy public/build, public/images, public/fonts, favicon
function copyDir(string $src, string $dst): void {
    if (!is_dir($src)) return;
    if (!is_dir($dst)) mkdir($dst, 0777, true);
    foreach (scandir($src) as $f) {
        if ($f === '.' || $f === '..') continue;
        $s = "$src/$f";
        $d = "$dst/$f";
        is_dir($s) ? copyDir($s, $d) : copy($s, $d);
    }
}

$public = __DIR__ . '/../public';
copyDir("$public/build", "$dist/build");
copyDir("$public/images", "$dist/images");
copyDir("$public/fonts", "$dist/fonts");
copyDir("$public/vendor", "$dist/vendor");
foreach (['favicon.ico', 'apple-touch-icon.png', 'icon-192.png', 'og.jpg'] as $f) {
    if (file_exists("$public/$f")) copy("$public/$f", "$dist/$f");
}

// Add home/ alias for convenience
mkdir("$dist/home", 0777, true);
copy("$dist/index.html", "$dist/home/index.html");

// Strong caching headers
file_put_contents("$dist/_headers", <<<HDR
/build/assets/*
  Cache-Control: public, max-age=31536000, immutable

/fonts/*
  Cache-Control: public, max-age=31536000, immutable

/images/*
  Cache-Control: public, max-age=604800, stale-while-revalidate=86400
HDR);

echo "Static Cloudflare dist/ export complete!\n";
