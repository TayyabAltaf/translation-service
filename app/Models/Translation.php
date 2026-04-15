<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Translation extends Model
{
    use HasFactory;

    protected $fillable = [
        'locale',
        'key',
        'value',
    ];

    /**
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'translation_tag');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['locale'])) {
            $query->where('locale', $filters['locale']);
        }

        if (! empty($filters['key'])) {
            $key = trim((string) $filters['key']);

            // Prefix search allows index use on key column.
            $query->where('key', 'like', $key.'%');
        }

        if (! empty($filters['content'])) {
            $query->where('value', 'like', '%'.$filters['content'].'%');
        }

        if (! empty($filters['tags']) && is_array($filters['tags'])) {
            $query->whereHas('tags', function (Builder $builder) use ($filters): void {
                $builder->whereIn('name', $filters['tags']);
            });
        }

        return $query;
    }
}
