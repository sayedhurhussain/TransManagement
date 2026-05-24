<?php

namespace Tests\Feature;

use App\Models\Locale;
use App\Models\Translation;
use App\Models\TranslationKey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationPerformanceTest extends TestCase
{
    use RefreshDatabase;

    private function seedTranslations(int $count = 1000)
    {
        $locale = Locale::create([
            'code' => 'en',
            'name' => 'English'
        ]);

        for ($i = 1; $i <= $count; $i++) {
            $key = TranslationKey::create([
                'key' => "key_$i"
            ]);

            Translation::create([
                'translation_key_id' => $key->id,
                'locale_id' => $locale->id,
                'content' => "sample translation text $i login"
            ]);
        }

        return $locale;
    }

    public function test_export_endpoint_performance()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $locale = $this->seedTranslations(300);

        $start = hrtime(true);

        $response = $this->getJson('/api/translations/export/en');

        $durationMs = (hrtime(true) - $start) / 1e6;

        $response->assertStatus(200);

        $this->assertIsArray($response->json());

        $this->assertLessThan(
            500,
            $durationMs,
            "Export exceeded 500ms"
        );
    }

    public function test_search_endpoint_performance()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $this->seedTranslations(1000);

        $start = hrtime(true);

        $response = $this->getJson('/api/translations?content=login');

        $durationMs = (hrtime(true) - $start) / 1e6;

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'data',
            'links',
        ]);

        $this->assertLessThan(
            200,
            $durationMs,
            "Search exceeded 200ms"
        );
    }
}
