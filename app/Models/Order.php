<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'customer_name',
        'table_number',
        'total',
        'payment_status',
        'status',
        'is_archived',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'is_archived' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->order_code,
            'dbId' => $this->id,
            'customerName' => $this->customer_name,
            'tableNumber' => $this->table_number,
            'total' => $this->total,
            'paymentStatus' => $this->payment_status,
            'status' => $this->status,
            'isArchived' => $this->is_archived,
            'createdAt' => $this->created_at?->toIso8601String(),
            'items' => $this->relationLoaded('items')
                ? $this->items->map(fn (OrderItem $item) => [
                    'id' => $item->product_id,
                    'name' => $item->product_name,
                    'price' => $item->price,
                    'qty' => $item->qty,
                    'subtotal' => $item->subtotal,
                ])->values()->all()
                : [],
        ];
    }
}
