<?php

declare(strict_types=1);

namespace Application\Crawler\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class WebArticleCrawler
{
    /**
     * Scrape and extract readable content from a webpage URL.
     *
     * @return array{
     *     success: bool,
     *     title: string,
     *     featured_image: string|null,
     *     text_content: string,
     *     domain: string,
     *     word_count: int,
     *     error: string|null
     * }
     */
    public function crawlUrl(string $url): array
    {
        try {
            $parsedUrl = parse_url($url);
            $scheme = strtolower($parsedUrl['scheme'] ?? '');
            $host = $parsedUrl['host'] ?? '';

            if (! in_array($scheme, ['http', 'https'], true) || empty($host)) {
                return [
                    'success' => false,
                    'title' => '',
                    'featured_image' => null,
                    'text_content' => '',
                    'domain' => 'N/A',
                    'word_count' => 0,
                    'error' => 'URL không hợp lệ. Chỉ hỗ trợ giao thức HTTP và HTTPS.',
                ];
            }

            // SSRF Protection: Resolve host and block private, loopback, and link-local IP addresses
            $ip = gethostbyname($host);
            if (! filter_var($ip, FILTER_VALIDATE_IP)) {
                return [
                    'success' => false,
                    'title' => '',
                    'featured_image' => null,
                    'text_content' => '',
                    'domain' => $host,
                    'word_count' => 0,
                    'error' => "Không thể phân giải địa chỉ máy chủ [{$host}].",
                ];
            }

            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return [
                    'success' => false,
                    'title' => '',
                    'featured_image' => null,
                    'text_content' => '',
                    'domain' => $host,
                    'word_count' => 0,
                    'error' => 'URL bị từ chối: Không được phép cào dữ liệu từ địa chỉ IP mạng nội bộ (SSRF Protection).',
                ];
            }

            $domain = $host;

            $response = Http::timeout(12)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 TechHubBot/2.0',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'Accept-Language' => 'vi,en-US;q=0.9,en;q=0.8',
                ])
                ->get($url);

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'title' => '',
                    'featured_image' => null,
                    'text_content' => '',
                    'domain' => $domain,
                    'word_count' => 0,
                    'error' => "HTTP error code: {$response->status()}",
                ];
            }

            $html = $response->body();

            // Extract Title
            $title = '';
            if (preg_match('/<meta[^>]*property=["\']og:title["\'][^>]*content=["\']([^"\']+)["\']/i', $html, $m)) {
                $title = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
            } elseif (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
                $title = html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8');
            }

            // Extract Featured Image
            $featuredImage = $this->extractFeaturedImage($html, $url);

            // Clean HTML to extract pure readable text
            $cleanHtml = preg_replace('/<(script|style|nav|header|footer|aside|svg|noscript|iframe)[^>]*>.*?<\/\1>/is', '', $html);

            // Prefer <article> or <main> tag if present to avoid header/footer noise
            if (preg_match('/<article[^>]*>(.*?)<\/article>/is', (string) $cleanHtml, $articleMatch)) {
                $contentBody = $articleMatch[1];
            } elseif (preg_match('/<main[^>]*>(.*?)<\/main>/is', (string) $cleanHtml, $mainMatch)) {
                $contentBody = $mainMatch[1];
            } else {
                $contentBody = $cleanHtml;
            }

            $text = strip_tags((string) $contentBody);
            // Remove common noise like skip links
            $text = preg_replace('/(Skip to content|Skip to main content|Skip to footer|NỘI DUNG)/ui', '', (string) $text);
            $text = preg_replace('/\s+/', ' ', (string) $text);
            $text = trim((string) $text);

            $wordCount = str_word_count($text);

            return [
                'success' => true,
                'title' => $title ?: 'Tin tức công nghệ ' . date('d/m/Y'),
                'featured_image' => $featuredImage,
                'text_content' => mb_substr($text, 0, 8000), // Cap at 8,000 chars for prompt safety
                'domain' => $domain,
                'word_count' => $wordCount,
                'error' => null,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'title' => '',
                'featured_image' => null,
                'text_content' => '',
                'domain' => parse_url($url, PHP_URL_HOST) ?: 'N/A',
                'word_count' => 0,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Trích xuất ảnh đại diện đa tầng (OG/Twitter meta bất kể thứ tự thuộc tính, link image_src, JSON-LD, <img> trong <article>/<main>).
     */
    public function extractFeaturedImage(string $html, string $baseUrl): ?string
    {
        $candidates = [];

        // 1. <meta property="og:image..." content="..."> & đảo ngược <meta content="..." property="og:image...">
        $metaPatterns = [
            '/<meta\b[^>]*\b(?:property|name)=["\'](?:og:image(?::secure_url)?|twitter:image(?::src)?)["\'][^>]*\bcontent=["\']([^"\']+)["\']/i',
            '/<meta\b[^>]*\bcontent=["\']([^"\']+)["\'][^>]*\b(?:property|name)=["\'](?:og:image(?::secure_url)?|twitter:image(?::src)?)["\']/i',
            '/<link\b[^>]*\brel=["\']image_src["\'][^>]*\bhref=["\']([^"\']+)["\']/i',
            '/<link\b[^>]*\bhref=["\']([^"\']+)["\'][^>]*\brel=["\']image_src["\']/i',
        ];

        foreach ($metaPatterns as $pattern) {
            if (preg_match_all($pattern, $html, $matches)) {
                foreach ($matches[1] as $raw) {
                    $candidates[] = $raw;
                }
            }
        }

        // 2. JSON-LD <script type="application/ld+json">
        if (preg_match_all('/<script[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $ldMatches)) {
            foreach ($ldMatches[1] as $jsonRaw) {
                $decoded = json_decode(trim($jsonRaw), true);
                if (! is_array($decoded)) {
                    continue;
                }
                $img = $this->findImageInJsonLd($decoded);
                if (null !== $img) {
                    $candidates[] = $img;
                }
            }
        }

        // 3. Fallback: Ảnh đầu tiên nằm bên trong <article> hoặc <main> (tránh nav/header/footer)
        $cleanBody = preg_replace('/<(script|style|nav|header|footer|aside|svg|noscript)[^>]*>.*?<\/\1>/is', '', $html) ?? $html;
        if (preg_match('/<article\b[^>]*>(.*?)<\/article>/is', $cleanBody, $m)) {
            $cleanBody = $m[1];
        } elseif (preg_match('/<main\b[^>]*>(.*?)<\/main>/is', $cleanBody, $m)) {
            $cleanBody = $m[1];
        }

        if (preg_match_all('/<img\b[^>]*\b(?:src|data-src|data-lazy-src)=["\']([^"\']+)["\']/i', $cleanBody, $imgMatches)) {
            foreach ($imgMatches[1] as $raw) {
                $candidates[] = $raw;
            }
        }

        foreach ($candidates as $rawCandidate) {
            $normalized = $this->normalizeImageUrl(html_entity_decode(trim($rawCandidate), ENT_QUOTES, 'UTF-8'), $baseUrl);
            if (null !== $normalized && $this->isCleanFeaturedImage($normalized)) {
                return $normalized;
            }
        }

        return null;
    }

    /**
     * @param array<mixed> $data
     */
    private function findImageInJsonLd(array $data): ?string
    {
        if (isset($data['image'])) {
            $img = $data['image'];
            if (is_string($img)) {
                return $img;
            }
            if (is_array($img)) {
                if (isset($img['url']) && is_string($img['url'])) {
                    return $img['url'];
                }
                if (isset($img[0]) && is_string($img[0])) {
                    return $img[0];
                }
                if (isset($img[0]['url']) && is_string($img[0]['url'])) {
                    return $img[0]['url'];
                }
            }
        }

        if (isset($data['@graph']) && is_array($data['@graph'])) {
            foreach ($data['@graph'] as $node) {
                if (is_array($node)) {
                    $found = $this->findImageInJsonLd($node);
                    if (null !== $found) {
                        return $found;
                    }
                }
            }
        }

        return null;
    }

    private function normalizeImageUrl(string $rawUrl, string $baseUrl): ?string
    {
        if ('' === $rawUrl || str_starts_with(strtolower($rawUrl), 'data:')) {
            return null;
        }
        if (str_starts_with($rawUrl, 'http://') || str_starts_with($rawUrl, 'https://')) {
            return $rawUrl;
        }

        $parsed = parse_url($baseUrl);
        $scheme = $parsed['scheme'] ?? 'https';
        $host = $parsed['host'] ?? '';
        if ('' === $host) {
            return null;
        }

        if (str_starts_with($rawUrl, '//')) {
            return "{$scheme}:{$rawUrl}";
        }
        if (str_starts_with($rawUrl, '/')) {
            return "{$scheme}://{$host}{$rawUrl}";
        }

        return "{$scheme}://{$host}/" . ltrim($rawUrl, './');
    }

    private function isCleanFeaturedImage(string $url): bool
    {
        $lower = strtolower($url);
        foreach (['global-nav', 'logo', 'icon', 'avatar', 'sprite', 'pixel', 'tracking', 'blank', '1x1', '.svg', '.ico'] as $junk) {
            if (str_contains($lower, $junk)) {
                return false;
            }
        }

        return true;
    }
}
