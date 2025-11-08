<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Borrow extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['borrowed', 'overdue']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getIsOverdueAttribute(): bool
    {
        if ($this->status === 'returned') {
            return false;
        }

        return $this->due_date && Carbon::now()->gt($this->due_date);
    }

    public function getDaysLateAttribute(): int
    {
        if (!$this->due_date) {
            return 0;
        }

        $endDate = $this->return_date ?? Carbon::now();
        $daysLate = $this->due_date->diffInDays($endDate, false);

        // ✅ Jika hasil negatif berarti belum lewat tenggat
        return $daysLate > 0 ? $daysLate : 0;
    }

    public function getFineAmountAttribute(): float
    {
        $finePerDay = 5000; // nominal denda harian
        return $this->days_late * $finePerDay;
    }

    public function canBeExtended(): bool
    {
        return $this->status === 'borrowed' && !$this->is_overdue;
    }

    /*
    |--------------------------------------------------------------------------
    | METHODS
    |--------------------------------------------------------------------------
    */

    // ✅ Tandai buku sudah dikembalikan
    public function markAsReturned(): void
    {
        $this->update([
            'status' => 'returned',
            'return_date' => Carbon::now(),
        ]);
    }

    // ✅ Tandai buku sebagai terlambat
    public function markAsOverdue(): void
    {
        if ($this->status === 'borrowed' && $this->is_overdue) {
            $this->update(['status' => 'overdue']);
        }
    }
}
