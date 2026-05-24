<?php

namespace App\Actions;

use App\Models\Translation;

class FindTranslationAction
{
    public function execute(int $id): Translation
    {
        return Translation::with([
            'translationKey.tags',
            'locale'
        ])->findOrFail($id);
    }
}
