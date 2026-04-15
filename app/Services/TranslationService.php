<?php

namespace App\Services;

use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TranslationService
{
    public function list(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Translation::query()
            ->select(['id', 'locale', 'key', 'value', 'created_at', 'updated_at'])
            ->filter($filters)
            ->orderBy('id');

        // Keep list endpoint fast by loading tags only when explicitly requested.
        if (! empty($filters['include_tags'])) {
            $query->with(['tags:id,name']);
        }

        return $query
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $payload): Translation
    {
        return DB::transaction(function () use ($payload): Translation {
            $translation = Translation::query()->create([
                'locale' => $payload['locale'],
                'key' => $payload['key'],
                'value' => $payload['value'],
            ]);

            $this->syncTags($translation, $payload['tags'] ?? []);

            return $translation->load('tags:id,name');
        });
    }

    public function update(Translation $translation, array $payload): Translation
    {
        return DB::transaction(function () use ($translation, $payload): Translation {
            $translation->fill([
                'locale' => $payload['locale'] ?? $translation->locale,
                'key' => $payload['key'] ?? $translation->key,
                'value' => $payload['value'] ?? $translation->value,
            ])->save();

            if (array_key_exists('tags', $payload)) {
                $this->syncTags($translation, $payload['tags']);
            }

            return $translation->load('tags:id,name');
        });
    }

    /**
     * @param  array<int, string>  $tags
     */
    public function syncTags(Translation $translation, array $tags): void
    {
        $tagIds = collect($tags)
            ->filter(fn (mixed $name): bool => is_string($name) && $name !== '')
            ->map(fn (string $name): string => mb_strtolower(trim($name)))
            ->unique()
            ->values()
            ->map(function (string $name): int {
                return Tag::query()->firstOrCreate(['name' => $name])->id;
            })
            ->all();

        $translation->tags()->sync($tagIds);
    }
}
