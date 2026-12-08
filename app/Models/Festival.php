<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Festival extends Model
{
    protected $fillable = [
        'name',
        'description',
        'location',
        'start_date',
        'end_date',
        'status',
    ];

    public function ticketCategories(): HasMany
    {
        return $this->hasMany(TicketCategory::class);
    }
}