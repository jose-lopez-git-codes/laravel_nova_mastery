<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Laravel\Scout\Searchable;

class Review extends Model
{
    use HasFactory;
    use Searchable;

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    protected function makeAllSearchableUsing(EloquentBuilder $query): EloquentBuilder
    {
        return $query->with('reviewable');
    }

    public function toSearchableArray(): array
    {
        $array = $this->toArray();

        if ($this->reviewable instanceof \App\Models\Book) {
            $array['reviewable_title'] = $this->reviewable->title;
        } elseif ($this->reviewable instanceof \App\Models\Author) {
            $array['reviewable_title'] = $this->reviewable->name;
        }

        return $array;
    }

    public function reviewer(): MorphTo
    {
        return $this->morphTo();
    }

    public function reviewable(): MorphTo
    {
        return $this->morphTo();
    }
}
