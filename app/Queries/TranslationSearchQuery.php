<?php

namespace App\Queries;

use App\Models\Translation;
use Illuminate\Support\Facades\DB;

class TranslationSearchQuery
{
    /**
     * Execute search query for translations
     *
     * Supported filters:
     * - key (translation key search)
     * - content (fulltext search)
     * - tag (tag filter)
     */
    public function execute(array $filters)
    {
        return Translation::query()
            ->select([
                'translations.id',
                'translation_keys.key',
                'locales.code as locale',
                'translations.content',
                'translations.created_at',
            ])

            // JOINS (optimized for read queries)
            ->join(
                'translation_keys',
                'translation_keys.id',
                '=',
                'translations.translation_key_id'
            )
            ->join(
                'locales',
                'locales.id',
                '=',
                'translations.locale_id'
            )

            /*
            |--------------------------------------------------------------------------
            | KEY SEARCH (FAST INDEX SEARCH)
            |--------------------------------------------------------------------------
            | Uses prefix matching for index efficiency
            */
            ->when($filters['key'] ?? null, function ($query, $key) {
                $query->where('translation_keys.key', 'like', $key . '%');
            })

            /*
            |--------------------------------------------------------------------------
            | CONTENT SEARCH (FULLTEXT INDEX)
            |--------------------------------------------------------------------------
            | High performance search for large datasets (100k+ records safe)
            */
            ->when($filters['content'] ?? null, function ($query, $content) {
                $query->whereRaw(
                    "MATCH(translations.content) AGAINST (? IN NATURAL LANGUAGE MODE)",
                    [$content]
                );
            })

            /*
            |--------------------------------------------------------------------------
            | TAG FILTER (MANY TO MANY RELATIONSHIP)
            |--------------------------------------------------------------------------
            | Filters translations by tag name via pivot table
            */
            ->when($filters['tag'] ?? null, function ($query, $tag) {
                $query->whereExists(function ($subQuery) use ($tag) {
                    $subQuery->select(DB::raw(1))
                        ->from('translation_tag')
                        ->join('tags', 'tags.id', '=', 'translation_tag.tag_id')
                        ->whereColumn(
                            'translation_tag.translation_key_id',
                            'translation_keys.id'
                        )
                        ->where('tags.name', $tag);
                });
            })

            /*
            |--------------------------------------------------------------------------
            | SORTING (LATEST FIRST)
            |--------------------------------------------------------------------------
            */
            ->orderByDesc('translations.id')

            /*
            |--------------------------------------------------------------------------
            | PAGINATION (PERFORMANCE SAFE)
            |--------------------------------------------------------------------------
            */
            ->paginate(50);
    }
}
