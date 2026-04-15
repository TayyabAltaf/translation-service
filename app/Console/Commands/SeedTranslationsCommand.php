<?php

namespace App\Console\Commands;

use App\Models\Tag;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SeedTranslationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translations:seed-bulk {--count=100000} {--chunk=1000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed translations with large volume for performance testing';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = (int) $this->option('count');
        $chunkSize = (int) $this->option('chunk');
        $chunkSize = max(100, min($chunkSize, 5000));

        $locales = config('translations.allowed_locales', ['en', 'fr', 'es']);
        $tagNames = ['mobile', 'desktop', 'web'];

        $this->info("Seeding {$count} translation rows...");

        $tagIds = collect($tagNames)->mapWithKeys(function (string $name): array {
            return [$name => Tag::query()->firstOrCreate(['name' => $name])->id];
        });

        $createdRows = 0;

        while ($createdRows < $count) {
            $currentBatch = min($chunkSize, $count - $createdRows);
            $now = now();
            $rows = [];

            for ($i = 0; $i < $currentBatch; $i++) {
                $globalIndex = $createdRows + $i + 1;
                $locale = $locales[$globalIndex % count($locales)];

                $rows[] = [
                    'locale' => $locale,
                    'key' => "bulk.key.{$globalIndex}",
                    'value' => "Bulk seeded value {$globalIndex}",
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('translations')->insertOrIgnore($rows);

            $newTranslations = DB::table('translations')
                ->select(['id', 'key'])
                ->whereIn('key', array_column($rows, 'key'))
                ->get();

            $pivotRows = [];
            foreach ($newTranslations as $translation) {
                $tagName = $tagNames[$translation->id % count($tagNames)];
                $pivotRows[] = [
                    'translation_id' => $translation->id,
                    'tag_id' => $tagIds[$tagName],
                ];
            }

            if ($pivotRows !== []) {
                DB::table('translation_tag')->insertOrIgnore($pivotRows);
            }

            $createdRows += $currentBatch;
            $this->line("Seeded {$createdRows}/{$count}");
        }

        $this->info('Bulk seed complete.');

        return self::SUCCESS;
    }
}
