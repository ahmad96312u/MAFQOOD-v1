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
        return ['name'];
    }

    public function translatedName(?string $locale = null): string
    {
        return $this->getTranslation('name', $locale) ?? $this->name;
    }
    protected $fillable = ['slug', 'name', 'icon', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
