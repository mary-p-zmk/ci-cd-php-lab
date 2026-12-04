<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'duration',
        'price',
        'description',
        'user_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function clientMemberships(): HasMany
    {
        return $this->hasMany(ClientMembership::class);
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(
            Client::class,
            'client_memberships',
            'membership_id',
            'client_id'
        )->withPivot([
            'id',
            'start_date',
            'end_date',
            'status',
        ])->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
