<?php

namespace App\Models;

use App\Jobs\DeleteUserWithRecipes;
use App\Traits\HasUuidOrId;
use Hidehalo\Nanoid\Client;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, HasUuidOrId, HasUuids, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'public_url',
        'default_language',
        'default_visibility',
        'is_admin',
        'is_activated',
        'is_early_bird',
        'activation_denied_reason',
        'activation_denied_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_activated' => 'boolean',
            'is_early_bird' => 'boolean',
            'activation_denied_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (! $user->public_url) {
                $client = new Client;
                $alphabet = '0123456789';
                $suffix = $client->formattedId($alphabet, 6);
                $name = Str::slug($user->name);
                $name = Str::limit($name, 39, '');
                $user->public_url = $name.'-'.$suffix;
            }
            if (! $user->default_language) {
                $user->default_language = app()->getLocale();
            }
            if (! $user->default_visibility) {
                $user->default_visibility = 'private';
            }
            if (! isset($user->is_activated)) {
                $user->is_activated = false;
            }
        });

        static::deleted(function (User $user) {
            if (! $user->isForceDeleting()) {
                DeleteUserWithRecipes::dispatch($user->id);
            }
        });
    }

    public function recipes()
    {
        return $this->hasMany(\App\Models\Recipe::class);
    }
}
