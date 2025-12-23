<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    
    public function maker()
    {
        return $this->belongsTo(CarMaker::class, 'car_maker_id', 'id');
    }
}
