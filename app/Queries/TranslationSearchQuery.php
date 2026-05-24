<?php

namespace App\Queries;

use App\Models\Translation;
use Illuminate\Support\Facades\DB;

class TranslationSearchQuery
{
    public function execute(array $filters)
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

            ->when($filters['key'] ?? null, function ($q, $key) {
                $q->where('translation_keys.key', 'like', $key . '%');
            })

            ->when($filters['content'] ?? null, function ($q, $content) {

                $driver = $q->getConnection()->getDriverName();

                if ($driver === 'mysql') {
                    $q->whereRaw(
                        "MATCH(translations.content) AGAINST (? IN NATURAL LANGUAGE MODE)",
                        [$content]
                    );
                } else {
                    $q->where('translations.content', 'like', "%{$content}%");
                }
            })

            ->when($filters['tag'] ?? null, function ($q, $tag) {
                $q->whereExists(function ($sub) use ($tag) {
                    $sub->select(DB::raw(1))
                        ->from('translation_tags')
                        ->join('tags', 'tags.id', '=', 'translation_tags.tag_id')
                        ->whereColumn('translation_tags.translation_key_id', 'translation_keys.id')
                        ->where('tags.name', $tag);
                });
            })

            ->orderByDesc('translations.id')
            ->paginate(50);
    }
}
