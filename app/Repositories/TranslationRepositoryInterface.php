<?php

namespace App\Repositories;

use App\Models\Translation;

interface TranslationRepositoryInterface
{
    public function create(array $data): Translation;

    public function search(array $filters);

    public function export(string $locale);
}
