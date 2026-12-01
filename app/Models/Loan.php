<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    public const BORROWED = 'Borrowed';
    public const RETURNED = 'Returned';
    public const LOAN_DAYS = 14;

    protected $primaryKey = 'loan_id';

    protected $fillable = [
        'student_id', 'book_id', 'borrow_date', 'due_date', 'return_date', 'status',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }

    public function scopeBorrowed($query)
    {
        return $query->where('status', self::BORROWED);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', self::BORROWED)
                     ->whereDate('due_date', '<', today());
    }

    /** Number of days late (0 if on time). Uses return date, or today if not returned yet. */
    public function getLateDaysAttribute(): int
    {
        $end = ($this->return_date ?? today())->copy()->startOfDay();
        $due = $this->due_date->copy()->startOfDay();

        return $end->gt($due)
            ? (int) round(($end->getTimestamp() - $due->getTimestamp()) / 86400)
            : 0;
    }

    /** Days left until the due date (negative when overdue). */
    public function getDaysLeftAttribute(): int
    {
        $today = today()->startOfDay();
        $due = $this->due_date->copy()->startOfDay();

        return (int) round(($due->getTimestamp() - $today->getTimestamp()) / 86400);
    }
}
