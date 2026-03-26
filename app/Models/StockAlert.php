<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_item_id',
        'created_by_user_id',
        'requested_quantity',
        'available_quantity',
        'message',
    ];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
