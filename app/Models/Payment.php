<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Payment extends Model
{
    protected $table = 'pembayaran';

    use HasFactory;

    protected $fillable = [
        'order_id',
        'reference_id',
        'provider',
        'payment_method',
        'channel_code',
        'provider_payment_id',
        'virtual_account',
        'qr_string',
        'checkout_url',
        'amount',
        'payment_status',
        'expired_at',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'expired_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->reference_id)) {
                $model->reference_id = static::generateReferenceId();
            }
        });
    }

    public static function generateReferenceId(): string
    {
        do {
            $ref = 'PAY-' . date('YmdHis') . '-' . strtoupper(Str::random(6));
        } while (static::where('reference_id', $ref)->exists());

        return $ref;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PaymentLog::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isExpired(): bool
    {
        return $this->payment_status === 'expired' || ($this->expired_at && $this->expired_at->isPast());
    }
}
