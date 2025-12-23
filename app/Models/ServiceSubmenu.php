<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceSubmenu extends Model
{
    
    public function menu()
    {
        return $this->belongsTo(ServiceMenu::class, 'service_menu_id');
    }
}
