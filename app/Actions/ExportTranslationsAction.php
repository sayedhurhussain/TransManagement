<?php

namespace App\Actions;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

class ExportTranslationsAction
{
    public function execute(string $locale): array
    {
        return Cache::remember("translations:export:$locale", 3600, function () use ($locale) {

            $result = [];

            Translation::query()
                ->select(['translation_keys.key', 'translations.content'])
                ->join('translation_keys', 'translations.translation_key_id', '=', 'translation_keys.id')
                ->join('locales', 'translations.locale_id', '=', 'locales.id')
                ->where('locales.code', $locale)
                ->orderBy('translation_keys.key')
                ->cursor()
                ->each(function ($row) use (&$result) {
                    data_set($result, $row->key, $row->content);
                });

            return $result;
        });
    }
}
