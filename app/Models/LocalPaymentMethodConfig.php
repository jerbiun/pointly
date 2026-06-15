<?php

namespace App\Models;

use App\Enums\LocalPaymentMethod;
use Illuminate\Database\Eloquent\Model;

class LocalPaymentMethodConfig extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'enabled',
        'sort_order',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'settings' => 'array',
            'slug' => LocalPaymentMethod::class,
        ];
    }

    public function scopeEnabled($query)
    {
        return $query->where('enabled', true)->orderBy('sort_order');
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }

    public function instructions(): string
    {
        $locale = app()->getLocale();
        $key = $locale === 'ar' ? 'instructions_ar' : 'instructions_fr';

        return (string) $this->setting($key, '');
    }
}
