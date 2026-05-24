<?php

namespace App\Actions;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

class UpdateTranslationAction
{
    public function execute(int $id, array $data): Translation
    {
        $translation = Translation::with('translationKey', 'locale')
            ->findOrFail($id);

        $translation->update([
            'content' => $data['content'] ?? $translation->content,
        ]);

        if (!empty($data['key'])) {
            $translation->translationKey->update([
                'key' => $data['key']
            ]);
        }

        if (!empty($data['locale'])) {
            $locale = Locale::firstOrCreate([
                'code' => $data['locale']
            ]);

            $translation->update([
                'locale_id' => $locale->id
            ]);
        }

        if (isset($data['tags'])) {
            $tagIds = collect($data['tags'])->map(
                fn ($tag) => Tag::firstOrCreate(['name' => $tag])->id
            );

            $translation->translationKey->tags()->sync($tagIds);
        }

        Cache::forget("translations:export:{$translation->locale->code}");

        return $translation;
    }
}
