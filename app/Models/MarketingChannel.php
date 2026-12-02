<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MarketingChannel extends Model
{
    protected $fillable = ['code', 'name', 'sort_order', 'is_active'];
    protected $table = 'zhpicture.marketing_channels';
    protected $casts = ['is_active' => 'boolean'];

    private static ?array $labels = null;

    public function scopeActive($q)  { return $q->where('is_active', true); }
    public function scopeOrdered($q) { return $q->orderBy('sort_order')->orderBy('name'); }

    /** Kosong / "none" / "null" / "-" dianggap Tidak Diketahui. */
    public static function isUnknown(?string $code): bool
    {
        return $code === null || in_array(strtolower(trim($code)), ['', 'none', 'null', '-'], true);
    }

    /** Label dari kode channel (dipakai accessor Customer::readable_channel). */
    public static function labelFor(?string $code): string
    {
        if (self::isUnknown($code)) return 'Tidak Diketahui';
        self::$labels ??= static::pluck('name', 'code')->all();
        return self::$labels[$code] ?? Str::title(str_replace('_', ' ', $code));
    }

    protected static function booted(): void
    {
        static::saved(fn() => self::$labels = null);
        static::deleted(fn() => self::$labels = null);
    }
}