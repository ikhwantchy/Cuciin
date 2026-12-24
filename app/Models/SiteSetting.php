<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** Saved values on top of the defaults in config/dosbros.php. */
    public static function values(): array
    {
        return array_merge(config('dosbros.site'), static::pluck('value', 'key')->map(fn ($value) => (string) $value)->all());
    }

    public static function get(string $key): string
    {
        return static::values()[$key] ?? '';
    }

    /** wa.me link; local numbers starting with 0 become 62. */
    public static function whatsappUrl(string $message = ''): string
    {
        $number = preg_replace('/^0/', '62', preg_replace('/\D/', '', static::get('whatsapp')));

        return 'https://wa.me/' . $number . ($message ? '?text=' . rawurlencode($message) : '');
    }
}
