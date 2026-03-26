<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = ['table_id', 'menu_item_id', 'item_name', 'quantity', 'price'];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}
