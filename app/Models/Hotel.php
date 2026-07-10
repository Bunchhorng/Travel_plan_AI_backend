<?php

namespace App\Models;

use App\Models\Room;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    public function rooms() {
        return $this->hasMany(Room::class);
    }
}
