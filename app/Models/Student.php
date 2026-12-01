<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $primaryKey = 'student_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = ['student_id', 'name', 'email', 'phone'];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'student_id', 'student_id');
    }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($w) use ($term) {
                $w->where('name', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%")
                  ->orWhere('student_id', 'like', "%{$term}%");
            });
        });
    }
}
