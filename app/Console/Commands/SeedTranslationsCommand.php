<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Support\Facades\DB;

class SeedTranslationsCommand extends Command
{
    protected $signature = 'translations:seed {count=100000}';
    protected $description = 'Seed large translation dataset for performance testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = (int) $this->argument('count');

        $this->info("Seeding {$count} translations...");

        $locales = ['en', 'fr', 'es'];
        $tags = ['web', 'mobile', 'desktop'];

        DB::disableQueryLog();

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        for ($i = 1; $i <= $count; $i++) {

            $localeCode = $locales[array_rand($locales)];
            $tagName = $tags[array_rand($tags)];

            $locale = Locale::firstOrCreate([
                'code' => $localeCode
            ], [
                'name' => strtoupper($localeCode)
            ]);

            $key = TranslationKey::firstOrCreate([
                'key' => "key_$i"
            ]);

            $translation = Translation::updateOrCreate(
                [
                    'translation_key_id' => $key->id,
                    'locale_id' => $locale->id,
                ],
                [
                    'content' => "Sample translation content {$i}"
                ]
            );

            $tag = Tag::firstOrCreate([
                'name' => $tagName
            ]);

            $key->tags()->syncWithoutDetaching([$tag->id]);

            if ($i % 1000 === 0) {
                $this->info("Seeded: {$i}");
            }

            $bar->advance();
        }

        $bar->finish();

        $this->newLine();
        $this->info("Done! {$count} translations seeded successfully.");
    }
}
