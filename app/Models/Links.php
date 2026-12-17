<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Links extends Model
{
    protected $table = 'links';
    protected $fillable = [
        'text',
        'url',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // class Font Awesome => label
    public const ICONS = [
        'fa-brands fa-whatsapp'   => 'WhatsApp',
        'fa-brands fa-instagram'  => 'Instagram',
        'fa-brands fa-facebook'   => 'Facebook',
        'fa-brands fa-tiktok'     => 'TikTok',
        'fa-brands fa-youtube'    => 'YouTube',
        'fa-brands fa-x-twitter'  => 'X (Twitter)',
        'fa-brands fa-linkedin'   => 'LinkedIn',
        'fa-brands fa-line'       => 'LINE',
        'fa-brands fa-telegram'   => 'Telegram',
        'fa-solid fa-bag-shopping' => 'Belanja / Marketplace',
        'fa-solid fa-tags'        => 'Daftar Harga',
        'fa-solid fa-location-dot' => 'Lokasi',
        'fa-solid fa-comments'    => 'Konsultasi',
        'fa-solid fa-phone'       => 'Telepon',
        'fa-solid fa-envelope'    => 'Email',
        'fa-solid fa-globe'       => 'Website',
        'fa-solid fa-link'        => 'Link Umum',
    ];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    /** Saran icon dari domain URL. */
    public static function suggestIcon(?string $url): ?string
    {
        $host = strtolower(parse_url((string) $url, PHP_URL_HOST) ?? '');

        return match (true) {
            str_contains($host, 'whatsapp'), str_contains($host, 'wa.me') => 'fa-brands fa-whatsapp',
            str_contains($host, 'instagram') => 'fa-brands fa-instagram',
            str_contains($host, 'facebook')  => 'fa-brands fa-facebook',
            str_contains($host, 'tiktok')    => 'fa-brands fa-tiktok',
            str_contains($host, 'youtube'), $host === 'youtu.be' => 'fa-brands fa-youtube',
            $host === 'x.com', str_contains($host, 'twitter') => 'fa-brands fa-x-twitter',
            str_contains($host, 'linkedin')  => 'fa-brands fa-linkedin',
            str_contains($host, 'line.me')   => 'fa-brands fa-line',
            str_contains($host, 't.me')      => 'fa-brands fa-telegram',
            str_contains($host, 'shopee'), str_contains($host, 'tokopedia') => 'fa-solid fa-bag-shopping',
            str_contains($host, 'maps')      => 'fa-solid fa-location-dot',
            default => null,
        };
    }
}