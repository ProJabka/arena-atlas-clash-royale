<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
class OfficialNews
{
    public function __construct(private ContentLocalization $localization) {}

    public function get(): array
    {
        $path = storage_path('app/official-news.json');
        $cached = is_file($path) ? json_decode(file_get_contents($path), true) : null;
        if (is_array($cached) && isset($cached['items']) && time() - ($cached['fetched_at'] ?? 0) < 3600) return $this->localize($cached);
        try {
            $request = Http::timeout(8);
            $bundle = config('services.supercell.ca_bundle');
            if (is_string($bundle) && is_file($bundle)) {
                $request = $request->withOptions(['verify' => $bundle]);
            }
            $html = $request->get('https://supercell.com/en/games/clashroyale/blog/')->throw()->body();
            $dom = new \DOMDocument();
            @$dom->loadHTML($html);
            $xpath = new \DOMXPath($dom);
            $items = [];
            foreach ($xpath->query('//*[@data-test-class="archived-article"]') as $node) {
                $link = $xpath->query('.//a[contains(@href, "/games/clashroyale/blog/") and not(contains(@href, "/page/"))]', $node)->item(0);
                $date = $xpath->query('.//*[@data-test-id="publish-date-text"]', $node)->item(0);
                $image = $xpath->query('.//img', $node)->item(0);
                if (!$link || !$date) continue;
                $href = $link->getAttribute('href');
                if (!str_starts_with($href, '/en/games/clashroyale/blog/')) continue;
                $items[] = ['title' => trim($link->textContent), 'date' => trim($date->textContent),
                    'url' => 'https://supercell.com'.$href, 'image' => $image?->getAttribute('src') ?: null,
                    'update' => str_contains($href, '/release-notes/')];
            }
            if (count($items) > 0) {
                $cached = ['items' => $items, 'fetched_at' => time()];
                file_put_contents($path, json_encode($cached, JSON_UNESCAPED_UNICODE));
                return $this->localize($cached);
            }
        } catch (\Throwable $e) { report($e); }
        return $this->localize(is_array($cached) ? $cached : ['items' => [], 'fetched_at' => null]);
    }

    private function localize(array $feed): array
    {
        $feed['items'] = array_map($this->localization->news(...), $feed['items'] ?? []);
        return $feed;
    }
}
