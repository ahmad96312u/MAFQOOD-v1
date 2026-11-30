<?php

namespace App\Models;

use App\Models\Concerns\HasSharedTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasSharedTranslations;

    public function getTranslatableAttributes(): array
    {
        return ['name_ar'];
    }

    protected $fillable = ['slug', 'name_ar', 'name_en', 'icon', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function getNameAttribute(): string
    {
        $translated = $this->getTranslation('name_ar');

        return app()->getLocale() === 'en' && $translated === $this->name_ar
            ? ($this->name_en ?: $this->name_ar) : $translated;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
