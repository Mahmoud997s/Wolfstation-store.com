<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'track',
        'iframe',
        'shoo',
        'instok',
        'name',
        'phone',
        'email',
        'payment',
        'text_msg',
        'total_amount',
        'cost',
        'le',
        'img_pay',
        'invoice_file'
    ];

    protected $primaryKey = 'order_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function order_cons()
    {
        return $this->hasMany(Order_con::class, 'order_id', 'order_id');
    }

    /**
     * Generate Custom Order Number: WOLF-COUNTER-YEAR (e.g., WOLF-232-A)
     * A = 2026, B = 2027, etc.
     */
    public static function generateOrderNumber()
    {
        $baseYear = 2026;
        $currentYear = date('Y');
        $yearIndex = max(0, $currentYear - $baseYear);
        $yearLetter = chr(65 + $yearIndex); // 65 is ASCII for 'A'

        $latestOrder = self::latest('order_id')->first();
        $counter = 232; // Default start count

        if ($latestOrder) {
            if (preg_match('/WOLF-(\d+)-[A-Z]/', $latestOrder->order_number, $matches)) {
                $counter = intval($matches[1]) + 1;
            } else {
                $counter = $latestOrder->order_id + 232;
            }
        }

        return "WOLF-{$counter}-{$yearLetter}";
    }
}
