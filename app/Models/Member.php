<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'gender',
        'status',
        'join_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'join_date'  => 'date',
    ];

    /**
     * Relasi ke model Borrow
     */
    public function borrows()
    {
        return $this->hasMany(Borrow::class, 'member_id');
    }

    /**
     * Scope untuk anggota aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Aktif');
    }

    /**
     * Accessor: usia berdasarkan tanggal lahir
     */
    public function getAgeAttribute()
    {
        return $this->birth_date
            ? Carbon::parse($this->birth_date)->age
            : null;
    }

    /**
     * Accessor: warna badge status
     */
    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'Aktif'    => 'bg-success',
            'Nonaktif' => 'bg-danger',
            default    => 'bg-secondary',
        };
    }

    /**
     * Accessor: teks jenis kelamin
     */
    public function getGenderTextAttribute()
    {
        return match ($this->gender) {
            'Laki-laki' => 'Laki-laki',
            'Perempuan' => 'Perempuan',
            default      => 'Tidak diketahui',
        };
    }

    /**
     * Accessor: durasi keanggotaan (hari)
     */
    public function getMembershipDurationAttribute()
    {
        return $this->join_date
            ? $this->join_date->diffInDays(now()) . ' hari'
            : null;
    }

    /**
     * Boot model: set default saat membuat anggota baru
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (is_null($member->join_date)) {
                $member->join_date = now();
            }

            // hanya set default jika status belum ada sama sekali
            if (is_null($member->status)) {
                $member->status = 'Aktif';
            }
        });
    }
}
