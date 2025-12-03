<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tickets';

    protected $fillable = [
        'name',
        'price',
        'description',
        'location',       // Tambah field lokasi
        'type',           // Tambah field tipe
        'quota',          // Tambah field kuota
        'is_active',      // Tambah field status aktif
        'start_date',     // Tambah field tanggal mulai
        'end_date'        // Tambah field tanggal berakhir
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quota' => 'integer',
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    protected $attributes = [
        'is_active' => true,
        'quota' => null
    ];

    // Relationships
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function isAvailable($visitDate, $quantity)
    {
        $used = $this->transactions()
            ->where('visit_date', $visitDate)
            ->sum('quantity');

        if ($this->quota === null){
            return true;

        }
        $available = $this->quota - $used;
        return $available >= $quantity;
    }
}
