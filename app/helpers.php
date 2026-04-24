<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function svg_placeholder(string $text, int $width = 800, int $height = 420, string $bg = '#dbeafe'): string
{
    $safeText = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $svg = "
    <svg xmlns='http://www.w3.org/2000/svg' width='{$width}' height='{$height}' viewBox='0 0 {$width} {$height}'>
        <rect width='100%' height='100%' fill='{$bg}'/>
        <rect x='20' y='20' width='" . ($width - 40) . "' height='" . ($height - 40) . "' rx='20' fill='white' stroke='#93c5fd' stroke-width='4'/>
        <text x='50%' y='50%' text-anchor='middle' dominant-baseline='middle'
              font-family='Arial, sans-serif' font-size='30' fill='#1f2937'>{$safeText}</text>
    </svg>";

    return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function photo_or_placeholder(?string $photo, string $fallbackText, int $width = 140, int $height = 100): string
{
    $photo = trim((string)$photo);

    if ($photo !== '') {
        return e($photo);
    }

    return svg_placeholder($fallbackText, $width, $height, '#dcfce7');
}