<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'location',
        'duration',
        'duration_text',
        'max_people',
        'status',
        'image_url',
        'transport',
        'departure_note',
        'tagline',
        'badge',
        'season',
        'departure_schedule',
        'meeting_point',
        'curator_note',
        'curator_name',
        'included_items',
        'promise_items',
        'overview_cards',
        'highlights',
        'itinerary',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'included_items' => 'array',
            'promise_items' => 'array',
            'overview_cards' => 'array',
            'highlights' => 'array',
            'itinerary' => 'array',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'ACTIVE');
    }
}
