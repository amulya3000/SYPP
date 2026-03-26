<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\ReservationRequest;

class Table extends Model
{
    use HasFactory;
    
    protected $fillable = ['table_number', 'role', 'status', 'reserved_by_user_id'];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reservedBy()
    {
        return $this->belongsTo(User::class, 'reserved_by_user_id');
    }

    public function reservationRequests()
    {
        return $this->hasMany(ReservationRequest::class);
    }
}
