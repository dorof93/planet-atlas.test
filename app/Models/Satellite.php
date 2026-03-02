<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satellite extends Model
{
    public function planet()
    {
        return $this->belongsTo(Planet::class, 'planet_id');
    }

    public function images()
    {
        return $this->hasMany(Image::class, 'entity_id')->where('entity', 'satellite');
    }
    
    public function getRouteKeyName(): string
    {
        return 'slug'; // поле в БД, которое будет использоваться в URL
    }
}
