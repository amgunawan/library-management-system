<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function favoriteBooks()
    {
        return $this->belongsToMany(Book::class, 'wishlists');
    }
}
