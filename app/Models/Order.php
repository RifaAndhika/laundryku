<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'code',
        'customer_id',
        'user_id',
        'total_price',
        'status',
        'order_date',

    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class)
            ->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function getPaidAmountAttribute(): int
        {
            return (int) $this->payments()->sum('amount');
        }

        public function getRemainingAmountAttribute(): int
        {
            return max(
                0,
                (int) $this->total_price - $this->paid_amount
            );
        }

        public function getPaymentStatusAttribute(): string
        {
            if ($this->remaining_amount === 0) {
                return 'paid';
            }

            if ($this->paid_amount > 0) {
                return 'partial';
            }

            return 'unpaid';
}
}
