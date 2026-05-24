<?php

namespace App\Services;

use App\Models\Translation;
use App\Repositories\TranslationRepositoryInterface;

class TranslationService
{
    public function __construct(
        protected TranslationRepositoryInterface $repository
    ) {}

    public function create(array $data): Translation
    {
        return $this->repository->create($data);
    }

    public function search(array $filters)
    {
        return $this->repository->search($filters);
    }

    public function export(string $locale): array
    {
        $translations = $this->repository->export($locale);

        $result = [];

        foreach ($translations as $translation) {
            data_set(
                $result,
                $translation['key'],   // ✅ array access
                $translation['content']
            );
        }

        return $result;
    }
}
