<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $table = 'pesanan';

    use HasFactory;

    protected $fillable = [
        'pendaftaran_id',
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'total_amount',
        'order_status',
    ];

    protected $casts = [
        'total_amount' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->order_number)) {
                $model->order_number = static::generateOrderNumber();
            }
        });
    }

    public static function generateOrderNumber(): string
    {
        $dateCode = date('Ymd');
        $prefix = 'ORD-' . $dateCode . '-';

        $last = static::where('order_number', 'LIKE', $prefix . '%')
            ->orderBy('order_number', 'desc')
            ->first();

        $next = 1;
        if ($last) {
            $parts = explode('-', $last->order_number);
            $lastNum = (int) end($parts);
            $next = $lastNum + 1;
        }

        $candidate = $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);

        while (static::where('order_number', $candidate)->exists()) {
            $next++;
            $candidate = $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }
}
