<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class organization_phones extends Model
{
    use HasFactory;

    protected $fillable = ['organization_id', 'phone'];

    public function organization()
    {
        return $this->belongsTo(organizations::class, 'organization_id');
    }
}
