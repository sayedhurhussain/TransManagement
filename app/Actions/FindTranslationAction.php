<?php

namespace App\Actions;

use App\Models\Translation;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FindTranslationAction
{
    public function execute(int $id)
    {
        try {
            return Translation::with([
                'translationKey.tags',
                'locale'
            ])->findOrFail($id);

        } catch (ModelNotFoundException $e) {
            abort(response()->json([
                'message' => "Translation with ID {$id} was not found."
            ], 404));
        }
    }
}
