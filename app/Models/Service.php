<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'time',
        'image'
    ];

    //service menu blog
    public function serviceMenu()
    {
        return $this->belongsTo(ServiceMenu::class);
    }

    //service submenu blog  
    public function serviceSubmenu()
    {
        return $this->belongsTo(ServiceSubmenu::class);
    }



}