<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\App;

trait HasTranslations
{
    /**
     * Get a translated value with fallback to Ukrainian (base field).
     *
     * @param  string  $field  Base field name (e.g. 'title', 'body')
     * @return string|null
     */
    public function translated(string $field): ?string
    {
        $locale = App::getLocale();

        if ($locale === 'uk') {
            return $this->$field;
        }

        $localizedField = $field.'_'.$locale;

        if (property_exists($this, $localizedField) || isset($this->attributes[$localizedField])) {
            return filled($this->$localizedField) ? $this->$localizedField : $this->$field;
        }

        return $this->$field;
    }
}
