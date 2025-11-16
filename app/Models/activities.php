<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class activities extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'parent_id', 'level'];

    public function parent()
    {
        return $this->belongsTo(activities::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(activities::class, 'parent_id');
    }

    public function organizations()
    {
        return $this->belongsToMany(organizations::class, 'organization_activity');
    }

    public function scopeWithChildren($query, $maxLevel = 3)
    {
        return $query->with(['children' => function ($query) use ($maxLevel) {
            if ($maxLevel > 1) {
                $query->withChildren($maxLevel - 1);
            }
        }]);
    }

    public function getDescendantsAndSelf()
    {
        $activities = collect([$this]);
        
        if ($this->level < 3) {
            foreach ($this->children as $child) {
                $activities = $activities->merge($child->getDescendantsAndSelf());
            }
        }
        
        return $activities;
    }
}