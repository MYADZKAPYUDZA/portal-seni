<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use App\Models\Concerns\HasSlug;
use Database\Factories\ExhibitionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Exhibition extends Model
{
    /** @use HasFactory<ExhibitionFactory> */
    use HasFactory, HasMediaUrl, HasSlug;

    public const STATUS_UPCOMING = 'akan-datang';

    public const STATUS_ONGOING = 'berlangsung';

    public const STATUS_FINISHED = 'selesai';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'start_date',
        'end_date',
        'poster_path',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function artworks(): BelongsToMany
    {
        return $this->belongsToMany(Artwork::class, 'artwork_exhibition');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('start_date', '>', now()->toDateString());
    }

    public function scopeOngoing(Builder $query): Builder
    {
        return $query
            ->whereDate('start_date', '<=', now()->toDateString())
            ->whereDate('end_date', '>=', now()->toDateString());
    }

    public function scopeFinished(Builder $query): Builder
    {
        return $query->whereDate('end_date', '<', now()->toDateString());
    }

    public function getStatusAttribute(): string
    {
        $today = now()->toDateString();

        if ($this->start_date->toDateString() > $today) {
            return self::STATUS_UPCOMING;
        }

        if ($this->end_date->toDateString() < $today) {
            return self::STATUS_FINISHED;
        }

        return self::STATUS_ONGOING;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_UPCOMING => 'Akan Datang',
            self::STATUS_ONGOING => 'Berlangsung',
            default => 'Selesai',
        };
    }

    public function getDateRangeLabelAttribute(): string
    {
        $start = $this->start_date;
        $end = $this->end_date;

        if ($start->isSameDay($end)) {
            return $start->translatedFormat('d F Y');
        }

        if ($start->format('Y') !== $end->format('Y')) {
            return $start->translatedFormat('j F Y').' – '.$end->translatedFormat('j F Y');
        }

        if ($start->format('n') !== $end->format('n')) {
            return $start->translatedFormat('j F').' – '.$end->translatedFormat('j F Y');
        }

        return $start->format('j').' – '.$end->translatedFormat('j F Y');
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->poster_path);
    }
}
