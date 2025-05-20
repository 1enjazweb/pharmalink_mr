<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['medicine_id', 'pharmacy_id', 'supplier_id', 'status'
      , 'payment_method', // طريقة الدفع
        'payment_proof', // صورة إثبات الدفع
        'total_price',
        ];

    public function medicine()
    {
        return $this->belongsTo(Medicaments::class, 'medicine_id');
    }

    public function pharmacy()
    {
        return $this->belongsTo(User::class, 'pharmacy_id');
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }
}
