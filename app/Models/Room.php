<?php

namespace App\Models;

use App\Models\Hotel;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    public function hotel() {
        return $this->belongsTo(Hotel::class);
    }
    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}
