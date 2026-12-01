<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $primaryKey = 'book_id';

    protected $fillable = ['title', 'author', 'category', 'quantity'];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'book_id', 'book_id');
    }

    public function isAvailable(): bool
    {
        return $this->quantity > 0;
    }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($w) use ($term) {
                $w->where('title', 'like', "%{$term}%")
                  ->orWhere('author', 'like', "%{$term}%")
                  ->orWhere('category', 'like', "%{$term}%");
            });
        });
    }
}
