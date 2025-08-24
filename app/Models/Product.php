<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Product extends Model
{
    //

    use HasFactory;

    protected $fillable=[
        'name',
          'quantity',
        'price',
    ];

      protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2'
    ];

    public function getTotalValueAttribute()
    {
        return $this->quantity * $this->price;
    }
       // Scope for ordering by creation date
    public function scopeOrderByDate($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

}
