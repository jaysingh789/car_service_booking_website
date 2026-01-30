<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMenu extends Model
{
    //service has many
    public function services()
    {
        return $this->hasMany(Service::class)->orderBy('short_order', 'DESC');
    }

    public function submenus()
    {
        return $this->hasMany(ServiceSubmenu::class)->orderBy('short_order', 'DESC');
    }


}
