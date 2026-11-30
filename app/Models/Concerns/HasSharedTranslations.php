<?php

namespace App\Models\Concerns;

use Melbedran\Multira\Traits\Translatable;

trait HasSharedTranslations
{
    use Translatable;

    protected static function bootTranslatable(): void
    {
        // Source-text keys are shared. Record deletion must not erase translations
        // used by other records. Explicit deletion remains available in admin forms.
    }
}
