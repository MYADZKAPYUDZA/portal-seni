<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory, HasMediaUrl;

    protected $fillable = [
        'name',
        'description',
        'image_path',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->image_path);
    }
}
