<?php

namespace App\Models;

use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'author',
        'category_id',
        'isbn',
        'publisher',
        'published_year',
        'description',
        'cover_image',
        'total_stock',
        'available_stock',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->cover_image
                ? (Str::startsWith($this->cover_image, ['http://', 'https://'])
                    ? $this->cover_image
                    : asset('storage/' . $this->cover_image))
                : null,
        );
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }
}
