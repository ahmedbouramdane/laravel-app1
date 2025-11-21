<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $dates = ["example"];

    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        "image"
    ];

    public function getRouteKeyName()
    {
        return 'id'; // Default key name in route model binding 
    }

    //* Set the default profile image
    function getImageAttribute($value) {
        return $value ?? '/profile_imgs/profile.png';
    }
}
