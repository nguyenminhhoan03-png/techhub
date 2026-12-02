<?php

declare(strict_types=1);

namespace Application\Article\Services;

use Illuminate\Support\Str;

class ArticleCoverImageService
{
    private const WIDTH = 1200;
    private const HEIGHT = 630;

    /**
     * Trả về URL ảnh đã crawl nếu hợp lệ và không phải ảnh rác; ngược lại tự tạo ảnh bìa PNG 1200x630.
     */
    public function ensureFeaturedImage(
        string $title,
        string $slug,
        ?string $crawledUrl = null,
        ?string $categoryTag = null,
    ): string {
        $candidate = trim((string) $crawledUrl);
        if ('' !== $candidate && $this->isUsableImageUrl($candidate)) {
            return $candidate;
        }

        return $this->generateCoverPng($title, $slug, $categoryTag);
    }

    /**
     * Tạo ảnh bìa chuẩn OpenGraph 1200x630 PNG bằng PHP GD + font tiếng Việt DejaVuSans.
     */
    public function generateCoverPng(
        string $title,
        string $slug,
        ?string $categoryTag = null,
        bool $force = false,
    ): string {
        $safeSlug = Str::slug($slug) ?: ('article-' . md5($title));
        $safeSlug = mb_substr($safeSlug, 0, 120);

        $dir = public_path('images/articles');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $relativePath = "/images/articles/{$safeSlug}.png";
        $fullPath = public_path('images/articles/' . $safeSlug . '.png');

        if (! $force && is_file($fullPath) && filesize($fullPath) > 0) {
            return $relativePath;
        }

        $theme = $this->detectTopicTheme($title, $categoryTag);

        if (! function_exists('imagecreatetruecolor')) {
            return '/images/techhub-og.png';
        }

        $img = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        if (false === $img) {
            return '/images/techhub-og.png';
        }

        imagealphablending($img, true);
        imagesavealpha($img, true);

        // 1. Nền gradient dọc mượt mà
        [$r1, $g1, $b1] = $theme['bg_top'];
        [$r2, $g2, $b2] = $theme['bg_bottom'];
        for ($y = 0; $y < self::HEIGHT; $y++) {
            $ratio = $y / self::HEIGHT;
            $r = (int) round($r1 + ($r2 - $r1) * $ratio);
            $g = (int) round($g1 + ($g2 - $g1) * $ratio);
            $b = (int) round($b1 + ($b2 - $b1) * $ratio);
            $lineColor = imagecolorallocate($img, $r, $g, $b);
            if (false !== $lineColor) {
                imageline($img, 0, $y, self::WIDTH, $y, $lineColor);
            }
        }

        // 2. Lưới kỹ thuật mờ tinh tế
        $gridColor = imagecolorallocatealpha($img, 255, 255, 255, 118);
        if (false !== $gridColor) {
            for ($gx = 0; $gx < self::WIDTH; $gx += 48) {
                imageline($img, $gx, 0, $gx, self::HEIGHT, $gridColor);
            }
            for ($gy = 0; $gy < self::HEIGHT; $gy += 48) {
                imageline($img, 0, $gy, self::WIDTH, $gy, $gridColor);
            }
        }

        // 3. Khối sáng trang trí bên phải
        [$ar, $ag, $ab] = $theme['accent'];
        $glow1 = imagecolorallocatealpha($img, $ar, $ag, $ab, 96);
        $glow2 = imagecolorallocatealpha($img, $ar, $ag, $ab, 108);
        $ringColor = imagecolorallocatealpha($img, 255, 255, 255, 104);
        if (false !== $glow1) {
            imagefilledellipse($img, 1040, 140, 420, 420, $glow1);
        }
        if (false !== $glow2) {
            imagefilledellipse($img, 1100, 470, 320, 320, $glow2);
        }
        if (false !== $ringColor) {
            imageellipse($img, 1040, 140, 340, 340, $ringColor);
            imageellipse($img, 1040, 140, 220, 220, $ringColor);
        }

        // 4. Thanh nhấn dọc bên trái
        $accentColor = imagecolorallocate($img, $ar, $ag, $ab);
        if (false !== $accentColor) {
            imagefilledrectangle($img, 0, 0, 14, self::HEIGHT, $accentColor);
        }

        $boldFont = resource_path('fonts/DejaVuSans-Bold.ttf');
        $regularFont = resource_path('fonts/DejaVuSans.ttf');
        $hasTtf = is_file($boldFont) && is_file($regularFont) && function_exists('imagettftext');

        $white = imagecolorallocate($img, 255, 255, 255);
        $softSlate = imagecolorallocate($img, 203, 213, 225);
        $pillBg = imagecolorallocatealpha($img, $ar, $ag, $ab, 78);
        $pillBorder = imagecolorallocatealpha($img, $ar, $ag, $ab, 30);
        $dividerColor = imagecolorallocatealpha($img, 255, 255, 255, 95);

        $badgeText = mb_strtoupper($theme['badge'], 'UTF-8');

        if ($hasTtf && false !== $white && false !== $softSlate) {
            // 5. Badge ngành/chủ đề ở trên cùng
            $badgeBox = imagettfbbox(15, 0, $boldFont, $badgeText);
            $badgeWidth = is_array($badgeBox) ? (int) abs($badgeBox[2] - $badgeBox[0]) : 220;
            $pillX1 = 76;
            $pillY1 = 72;
            $pillX2 = $pillX1 + $badgeWidth + 36;
            $pillY2 = $pillY1 + 42;
            if (false !== $pillBg) {
                imagefilledrectangle($img, $pillX1, $pillY1, $pillX2, $pillY2, $pillBg);
            }
            if (false !== $pillBorder) {
                imagerectangle($img, $pillX1, $pillY1, $pillX2, $pillY2, $pillBorder);
            }
            imagettftext($img, 14, 0, $pillX1 + 18, $pillY1 + 27, $white, $boldFont, $badgeText);

            // 6. Tiêu đề bài viết tiếng Việt xuống dòng thông minh (tối đa 3 dòng)
            $cleanTitle = trim(preg_replace('/\s+/', ' ', strip_tags($title)) ?? $title);
            $fontSize = mb_strlen($cleanTitle, 'UTF-8') > 65 ? 34 : 40;
            $lines = $this->wrapTtfText($cleanTitle, $boldFont, $fontSize, 1020, 3);

            $startY = 195;
            $lineHeight = (int) round($fontSize * 1.48);
            foreach ($lines as $idx => $line) {
                imagettftext($img, $fontSize, 0, 76, $startY + ($idx * $lineHeight), $white, $boldFont, $line);
            }

            // 7. Dòng mô tả phụ & chân trang thương hiệu
            $subtitle = 'Phân tích kiến trúc & hướng dẫn kỹ thuật  •  TechHub Editorial';
            imagettftext($img, 17, 0, 76, 495, $softSlate, $regularFont, $subtitle);

            if (false !== $dividerColor) {
                imageline($img, 76, 535, 1124, 535, $dividerColor);
            }

            imagettftext($img, 18, 0, 76, 580, $white, $boldFont, 'TECHHUB');
            imagettftext($img, 15, 0, 222, 579, $softSlate, $regularFont, '|   muabanwebsite.io.vn');
        } elseif (false !== $white) {
            imagestring($img, 5, 76, 80, $badgeText, $white);
            imagestring($img, 5, 76, 220, Str::ascii(mb_substr($title, 0, 75)), $white);
            imagestring($img, 4, 76, 560, 'TECHHUB | muabanwebsite.io.vn', $white);
        }

        imagepng($img, $fullPath, 6);
        imagedestroy($img);

        return $relativePath;
    }

    public function isUsableImageUrl(string $url): bool
    {
        $trimmed = trim($url);
        if ('' === $trimmed) {
            return false;
        }
        if (! str_starts_with($trimmed, 'http://') && ! str_starts_with($trimmed, 'https://') && ! str_starts_with($trimmed, '/')) {
            return false;
        }

        $lower = strtolower($trimmed);
        foreach (['global-nav', 'sprite', '1x1', 'pixel', 'blank.', 'spacer', 'data:image', '.svg', '.ico'] as $junk) {
            if (str_contains($lower, $junk)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return list<string>
     */
    private function wrapTtfText(string $text, string $fontFile, int $fontSize, int $maxWidth, int $maxLines): array
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = '' === $current ? $word : "{$current} {$word}";
            $box = imagettfbbox($fontSize, 0, $fontFile, $candidate);
            $width = is_array($box) ? (int) abs($box[2] - $box[0]) : mb_strlen($candidate) * $fontSize;

            if ($width <= $maxWidth) {
                $current = $candidate;
            } else {
                if ('' !== $current) {
                    $lines[] = $current;
                }
                $current = $word;
                if (count($lines) >= $maxLines) {
                    break;
                }
            }
        }

        if ('' !== $current && count($lines) < $maxLines) {
            $lines[] = $current;
        }

        if (count($lines) === $maxLines && count($words) > 0) {
            $joined = implode(' ', $lines);
            if (mb_strlen($joined, 'UTF-8') < mb_strlen($text, 'UTF-8')) {
                $lastIdx = $maxLines - 1;
                $lines[$lastIdx] = rtrim(mb_substr($lines[$lastIdx], 0, max(1, mb_strlen($lines[$lastIdx], 'UTF-8') - 3), 'UTF-8')) . '...';
            }
        }

        return $lines;
    }

    /**
     * @return array{bg_top: array{int,int,int}, bg_bottom: array{int,int,int}, accent: array{int,int,int}, badge: string}
     */
    private function detectTopicTheme(string $title, ?string $categoryTag): array
    {
        $haystack = mb_strtolower($title . ' ' . ($categoryTag ?? ''), 'UTF-8');

        if (preg_match('/vpn|ssl|tls|pki|bảo mật|security|firewall/u', $haystack)) {
            return [
                'bg_top'    => [10, 25, 47],
                'bg_bottom' => [6, 78, 59],
                'accent'    => [16, 185, 129],
                'badge'     => 'SECURITY & NETWORK',
            ];
        }

        if (preg_match('/ci\/cd|docker|cdn|cân bằng tải|load balanc|cloud|devops|kubernetes/u', $haystack)) {
            return [
                'bg_top'    => [15, 23, 42],
                'bg_bottom' => [30, 58, 138],
                'accent'    => [56, 189, 248],
                'badge'     => 'CLOUD & DEVOPS',
            ];
        }

        if (preg_match('/llm|rag|prompt|ai|tác tử|agent|mcp|vibe coding|ngôn ngữ lớn/u', $haystack)) {
            return [
                'bg_top'    => [24, 24, 56],
                'bg_bottom' => [88, 28, 135],
                'accent'    => [168, 85, 247],
                'badge'     => 'AI & ENGINEERING',
            ];
        }

        if (preg_match('/sql|api|rest|database|backend|kiến trúc/u', $haystack)) {
            return [
                'bg_top'    => [17, 24, 39],
                'bg_bottom' => [120, 53, 15],
                'accent'    => [245, 158, 11],
                'badge'     => 'BACKEND & ARCHITECTURE',
            ];
        }

        if (preg_match('/seo|core web vitals|sitemap|robots|google/u', $haystack)) {
            return [
                'bg_top'    => [12, 34, 68],
                'bg_bottom' => [3, 105, 161],
                'accent'    => [14, 165, 233],
                'badge'     => 'SEO & WEB PERFORMANCE',
            ];
        }

        return [
            'bg_top'    => [15, 23, 42],
            'bg_bottom' => [49, 46, 129],
            'accent'    => [99, 102, 241],
            'badge'     => $categoryTag ?: 'TECHHUB INSIGHTS',
        ];
    }
}
