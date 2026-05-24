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

    public function test_export_endpoint_performance()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum');

        $locale = Locale::create([
            'code' => 'en',
            'name' => 'English'
        ]);

        for ($i = 1; $i <= 300; $i++) {
            $key = TranslationKey::create([
                'key' => "key_$i"
            ]);

            Translation::create([
                'translation_key_id' => $key->id,
                'locale_id' => $locale->id,
                'content' => "translation $i"
            ]);
        }

        $start = hrtime(true);

        $response = $this->getJson('/api/translations/export/en');

        $durationMs = (hrtime(true) - $start) / 1e6;

        $response->assertStatus(200);

        $this->assertLessThan(500, $durationMs);
    }

    public function test_search_endpoint_performance()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum'); // ✅ FIX HERE

        $locale = Locale::create(['code' => 'en', 'name' => 'English']);

        for ($i = 1; $i <= 1000; $i++) {
            $key = TranslationKey::create(['key' => "key_$i"]);

            Translation::create([
                'translation_key_id' => $key->id,
                'locale_id' => $locale->id,
                'content' => "login text $i"
            ]);
        }

        $start = hrtime(true);

        $response = $this->getJson('/api/translations?content=login');

        $durationMs = (hrtime(true) - $start) / 1e6;

        $response->assertStatus(200);

        $this->assertLessThan(
            200,
            $durationMs,
            "Search exceeded 200ms"
        );
    }
}
