<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasSharedTranslations;
class Country extends Model
{
    use HasSharedTranslations;
    protected $fillable = ['code', 'name', 'phone_code'];

    public function getTranslatableAttributes(): array
    {
        return ['name'];
    }
    public function regions(): HasMany
    {
        return $this->hasMany(Region::class);
    }

}
