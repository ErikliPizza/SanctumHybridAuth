<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\hasMany;
class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_code',
        'name',
    ];

    public function districts(): hasMany
    {
        return $this->hasMany(District::class);
    }
}
