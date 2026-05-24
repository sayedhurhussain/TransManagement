<?php

namespace App\Repositories;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Repositories\TranslationRepositoryInterface;

class TranslationRepository implements TranslationRepositoryInterface
{
    public function create(array $data): Translation
    {
        return DB::transaction(function () use ($data) {

            $locale = Locale::firstOrCreate(
                ['code' => $data['locale']],
                ['name' => $data['locale']]
            );

            $translationKey = TranslationKey::firstOrCreate([
                'key' => $data['key']
            ]);

            $translation = Translation::updateOrCreate(
                [
                    'translation_key_id' => $translationKey->id,
                    'locale_id' => $locale->id,
                ],
                [
                    'content' => $data['content'],
                ]
            );

            if (!empty($data['tags'])) {
                $tagIds = collect($data['tags'])->map(function ($tag) {
                    return Tag::firstOrCreate(['name' => $tag])->id;
                });

                $translationKey->tags()->syncWithoutDetaching($tagIds);
            }

            Cache::forget("translations:{$locale->code}");

            return $translation;
        });
    }

    public function search(array $filters)
    {
        return Translation::query()
            ->select([
                'translations.id',
                'translation_keys.key',
                'locales.code as locale',
                'translations.content'
            ])
            ->join('translation_keys', 'translation_keys.id', '=', 'translations.translation_key_id')
            ->join('locales', 'locales.id', '=', 'translations.locale_id')

            // 🔎 search by key
            ->when($filters['key'] ?? null, function ($query, $key) {
                $query->where('translation_keys.key', 'like', "%{$key}%");
            })

            // 🔎 search by content (SAFE instead of FULLTEXT)
            ->when($filters['content'] ?? null, function ($query, $content) {
                $query->where('translations.content', 'like', "%{$content}%");
            })

            ->orderByDesc('translations.id')
            ->paginate(50);
    }

    public function export(string $locale): array
    {
        return Cache::remember("translations:export:$locale", 3600, function () use ($locale) {

            return Translation::query()
                ->join('translation_keys', 'translations.translation_key_id', '=', 'translation_keys.id')
                ->join('locales', 'translations.locale_id', '=', 'locales.id')
                ->where('locales.code', $locale)
                ->get()
                ->map(function ($row) {
                    return [
                        'key' => $row->key,
                        'content' => $row->content,
                    ];
                })
                ->toArray();
        });
    }
}
