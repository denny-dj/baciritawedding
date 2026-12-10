<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'whatsapp_number',
        'whatsapp_button_text',
        'whatsapp_default_message',
        'instagram_url',
        'is_whatsapp_active',
    ];

    /**
     * Nilai default saat model baru dibuat (mis. dari form Create Filament).
     */
    protected $attributes = [
        'whatsapp_button_text' => 'Konsultasi via WhatsApp',
        'is_whatsapp_active'   => true,
    ];

    protected $appends = [
        'formatted_whatsapp',
    ];

    protected function casts(): array
    {
        return [
            'is_whatsapp_active' => 'boolean',
        ];
    }

    /**
     * Accessor: $setting->formatted_whatsapp
     * Mengubah "0812-3456-7890" / "+62 812 3456 7890" / "812..." menjadi "6281234567890".
     */
    protected function formattedWhatsapp(): Attribute
    {
        return Attribute::make(
            get: fn () => static::normalizePhone($this->whatsapp_number),
        );
    }

    /**
     * Normalisasi nomor telepon ke format internasional Indonesia untuk wa.me.
     */
    public static function normalizePhone(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '00')) {        // 0062812... -> 62812...
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {         // 0812... -> 62812...
            $digits = '62' . ltrim($digits, '0');
        } elseif (str_starts_with($digits, '8')) {   // 812... -> 62812...
            $digits = '62' . $digits;
        }

        return strlen($digits) >= 9 ? $digits : null;
    }

    /**
     * Tombol WA hanya dianggap aktif jika toggle admin ON dan nomor valid.
     */
    public function isWhatsappEnabled(): bool
    {
        return (bool) $this->is_whatsapp_active && filled($this->formatted_whatsapp);
    }

    /**
     * Link wa.me lengkap. $extra ditambahkan di bawah template pesan default.
     */
    public function whatsappUrl(?string $extra = null): ?string
    {
        if (! $this->isWhatsappEnabled()) {
            return null;
        }

        $message = trim((string) $this->whatsapp_default_message);

        if (filled($extra)) {
            $message = trim($message . "\n\n" . $extra);
        }

        return 'https://wa.me/' . $this->formatted_whatsapp
            . ($message !== '' ? '?text=' . rawurlencode($message) : '');
    }
}
