<?php

namespace App\Services;

use App\Actions\CreateTranslationAction;
use App\Actions\UpdateTranslationAction;
use App\Actions\FindTranslationAction;
use App\Actions\ExportTranslationsAction;
use App\Queries\TranslationSearchQuery;

class TranslationService
{
    public function create(array $data)
    {
        return app(CreateTranslationAction::class)->execute($data);
    }

    public function update(int $id, array $data)
    {
        return app(UpdateTranslationAction::class)->execute($id, $data);
    }

    public function find(int $id)
    {
        return app(FindTranslationAction::class)->execute($id);
    }

    public function search(array $filters)
    {
        return app(TranslationSearchQuery::class)->execute($filters);
    }

    public function export(string $locale)
    {
        return app(ExportTranslationsAction::class)->execute($locale);
    }
}
