<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSeo
{
    public function getSeoTitleAttribute()
    {
        $locale = app()->getLocale();


        if (is_array($this->meta_title ?? null)) {
            return $this->meta_title[$locale]
                ?? $this->meta_title['en']
                ?? $this->getFallbackTitle();
        }


        if (isset($this->meta_title_en)) {
            return $locale === 'ar'
                ? ($this->meta_title_ar ?? $this->meta_title_en ?? $this->getFallbackTitle())
                : ($this->meta_title_en ?? $this->getFallbackTitle());
        }

        return $this->getFallbackTitle();
    }

    public function getSeoDescriptionAttribute()
    {
        $locale = app()->getLocale();

        // ARRAY BASED
        if (is_array($this->meta_description ?? null)) {
            return $this->meta_description[$locale]
                ?? Str::limit($this->getFallbackDescription(), 160);
        }

        // COLUMN BASED
        if (isset($this->meta_description_en)) {
            return $locale === 'ar'
                ? ($this->meta_description_ar ?? Str::limit($this->getFallbackDescription(), 160))
                : ($this->meta_description_en ?? Str::limit($this->getFallbackDescription(), 160));
        }

        return Str::limit($this->getFallbackDescription(), 160);
    }

    /* ======================
       FALLBACK SYSTEM
    ====================== */

    protected function getFallbackTitle()
    {
        return $this->title['en']
            ?? $this->name_en
            ?? config('app.name');
    }

    protected function getFallbackDescription()
    {
        return strip_tags(
            $this->event_details['en']
                ?? $this->content['en']
                ?? $this->description['en']
                ?? $this->content_en
                ?? ''
        );
    }

    public function getSeoKeywordsAttribute()
    {
        if (isset($this->meta_keywords) && is_string($this->meta_keywords)) {
            return $this->meta_keywords;
        }
    }
    public function getSeoSchemaAttribute()
    {
        if (!empty($this->schema)) {
            return $this->schema;
        }
    }
}
