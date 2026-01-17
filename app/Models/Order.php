<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_note',
        'status',
        'total_price'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function whatsappMessage(): string
    {
        $lines = [];

        $lines[] = "New Order #{$this->id}";
        $lines[] = "--------------------";
        $lines[] = "Customer: {$this->customer_name}";
        $lines[] = "Phone: {$this->customer_phone}";
        $lines[] = "";

        foreach ($this->orderItems as $item) {
            $productName = $item->product->name ?? 'Product deleted';
            $lines[] = "- {$productName} x {$item->quantity}";
        }

        $lines[] = "";
        $lines[] = "Total: {$this->total_price} $";

        if ($this->customer_note) {
            $lines[] = "";
            $lines[] = "Note:";
            $lines[] = $this->customer_note;
        }

        return implode("\n", $lines);
    }
}
