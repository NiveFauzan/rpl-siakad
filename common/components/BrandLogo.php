<?php

declare(strict_types=1);

namespace common\components;

use yii\helpers\Html;

/**
 * Logo SIAKAD: perisai akademik dengan topi wisuda, buku terbuka, dan kilau emas.
 *
 * Dibuat sebagai SVG inline agar tajam di semua ukuran dan dapat memakai
 * identitas warna SIAKAD tanpa file gambar tambahan.
 */
final class BrandLogo
{
    private static int $instance = 0;

    /**
     * @param string $class kelas CSS untuk elemen svg
     * @param string $label label aksesibilitas
     */
    public static function svg(string $class = 'brand-emblem', string $label = 'SIAKAD'): string
    {
        self::$instance++;
        $id = 'siakad-logo-' . self::$instance;
        $classAttr = Html::encode($class);
        $labelAttr = Html::encode($label);

        return <<<SVG
<svg class="{$classAttr}" viewBox="0 0 64 64" role="img" aria-label="{$labelAttr}" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="{$id}-shield" x1="10" y1="4" x2="54" y2="60" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#cb2637"/>
            <stop offset="0.55" stop-color="#981321"/>
            <stop offset="1" stop-color="#5a0812"/>
        </linearGradient>
        <linearGradient id="{$id}-gold" x1="15" y1="7" x2="50" y2="58" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#ffe6a8"/>
            <stop offset="0.5" stop-color="#e5b559"/>
            <stop offset="1" stop-color="#b97c24"/>
        </linearGradient>
        <linearGradient id="{$id}-page" x1="14" y1="35" x2="32" y2="50" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#fffdf7"/>
            <stop offset="1" stop-color="#eadbbd"/>
        </linearGradient>
        <radialGradient id="{$id}-glow" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(23 20) rotate(52) scale(31)">
            <stop offset="0" stop-color="#ffd9a0" stop-opacity="0.34"/>
            <stop offset="1" stop-color="#ffd9a0" stop-opacity="0"/>
        </radialGradient>
    </defs>

    <path d="M32 2.5 57 11.5v18.2c0 13.9-9.5 23.6-25 29.8C16.5 53.3 7 43.6 7 29.7V11.5L32 2.5Z" fill="url(#{$id}-shield)"/>
    <path d="M32 2.5 57 11.5v18.2c0 13.9-9.5 23.6-25 29.8C16.5 53.3 7 43.6 7 29.7V11.5L32 2.5Z" fill="url(#{$id}-glow)"/>
    <path d="M32 2.5 57 11.5v18.2c0 13.9-9.5 23.6-25 29.8C16.5 53.3 7 43.6 7 29.7V11.5L32 2.5Z" fill="none" stroke="url(#{$id}-gold)" stroke-width="2.1" stroke-linejoin="round"/>
    <path d="M32 6.8 53.2 14.4v15.5c0 11.4-7.8 19.6-21.2 24.9C18.6 49.5 10.8 41.3 10.8 29.9V14.4L32 6.8Z" fill="none" stroke="#ffe9bd" stroke-opacity="0.26" stroke-width="0.8"/>

    <!-- Topi wisuda -->
    <path d="M21.5 23.7v4.2c0 2.35 4.7 4.25 10.5 4.25s10.5-1.9 10.5-4.25v-4.2L32 27.9 21.5 23.7Z" fill="#e7d4ae"/>
    <path d="M32 13.4 49 20 32 26.6 15 20 32 13.4Z" fill="url(#{$id}-page)" stroke="#f6d993" stroke-width="0.8" stroke-linejoin="round"/>
    <path d="M49 20v8.9" fill="none" stroke="#f4c96f" stroke-width="1.55" stroke-linecap="round"/>
    <circle cx="49" cy="30.1" r="1.9" fill="#f4c96f"/>

    <!-- Buku terbuka -->
    <path d="M12.5 37.2c6.4-2.4 13-1.6 19.5 1.8v10.8c-6.5-3.1-13.1-3.7-19.5-1.4V37.2Z" fill="url(#{$id}-page)" stroke="#b98d42" stroke-opacity="0.55" stroke-width="0.65" stroke-linejoin="round"/>
    <path d="M51.5 37.2c-6.4-2.4-13-1.6-19.5 1.8v10.8c6.5-3.1 13.1-3.7 19.5-1.4V37.2Z" fill="url(#{$id}-page)" stroke="#b98d42" stroke-opacity="0.55" stroke-width="0.65" stroke-linejoin="round"/>
    <path d="M32 39v10.8" fill="none" stroke="#b98d42" stroke-opacity="0.8" stroke-width="1" stroke-linecap="round"/>
    <g fill="none" stroke="#b48a4d" stroke-opacity="0.5" stroke-width="0.8" stroke-linecap="round">
        <path d="M17 40.5c3.3-.7 6.6-.3 9.7 1"/>
        <path d="M17 43.5c3.3-.7 6.6-.3 9.7 1"/>
        <path d="M17 46.5c3-.6 5.9-.3 8.7.8"/>
        <path d="M47 40.5c-3.3-.7-6.6-.3-9.7 1"/>
        <path d="M47 43.5c-3.3-.7-6.6-.3-9.7 1"/>
        <path d="M47 46.5c-3-.6-5.9-.3-8.7.8"/>
    </g>

    <!-- Kilau kecil -->
    <path d="M19.4 15.6l.7 1.6 1.6.7-1.6.7-.7 1.6-.7-1.6-1.6-.7 1.6-.7.7-1.6Z" fill="#ffe8b0" opacity="0.9"/>
    <circle cx="44.6" cy="16.2" r="0.95" fill="#ffe8b0" opacity="0.85"/>
</svg>
SVG;
    }
}
