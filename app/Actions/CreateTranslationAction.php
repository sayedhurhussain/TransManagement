<?php

namespace App\Actions;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CreateTranslationAction
{
    public function execute(array $data): Translation
    {
        return DB::transaction(function () use ($data) {

            $locale = Locale::firstOrCreate(
                ['code' => $data['locale']],
                ['name' => $data['locale']]
            );

            $key = TranslationKey::firstOrCreate([
                'key' => $data['key']
            ]);

            $translation = Translation::updateOrCreate(
                [
                    'translation_key_id' => $key->id,
                    'locale_id' => $locale->id,
                ],
                [
                    'content' => $data['content'],
                ]
            );

            if (!empty($data['tags'])) {
                $tagIds = collect($data['tags'])->map(
                    fn ($tag) => Tag::firstOrCreate(['name' => $tag])->id
                );

                $key->tags()->syncWithoutDetaching($tagIds);
            }

            Cache::forget("translations:export:{$locale->code}");

            return $translation;
        });
    }
}
