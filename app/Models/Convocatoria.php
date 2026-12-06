<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Convocatoria extends Model
{
    protected $fillable = [
        'image_path',
        'bases_pdf_path',
        'alt',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'assets/')) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function getBasesPdfUrlAttribute(): ?string
    {
        if (! $this->bases_pdf_path) {
            return null;
        }

        if (str_starts_with($this->bases_pdf_path, 'assets/')) {
            return asset($this->bases_pdf_path);
        }

        return Storage::disk('public')->url($this->bases_pdf_path);
    }
}
