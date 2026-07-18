<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments';

    protected $fillable = ['name', 'description', 'status', 'image_path'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
