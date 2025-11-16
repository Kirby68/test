<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class organizations extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'building_id'];

    public function building()
    {
        return $this->belongsTo(buildings::class);
    }

    public function phones()
    {
        return $this->hasMany(organization_phones::class, 'organization_id');
    }
    
    public function activities()
    {
        return $this->belongsToMany(
            activities::class,
            'organization_activity',
            'organization_id',
            'activity_id'
        );
    }
}
