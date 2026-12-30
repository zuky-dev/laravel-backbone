<?php

namespace App\Core\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Constants\Database\DbConstants;
use Attribute;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends AbstractAuthenticatable implements FilamentUser
{
    use SoftDeletes;

    protected $connection = DbConstants::CONNECTION_MAIN;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'account',
        'first_name',
        'last_name',
        'title_before',
        'title_after',
        'email',
        // 'password'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected function activityLogExcept(): array
    {
        return [
            'password',
            'remember_token',
        ];
    }

    /**
     * Every user may enter the panel (home and profile), the rest is guarded by `canAccess()` of each resource and page
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getDisplayNameAttribute(): string
    {
        if (isset($this->firstName) || isset($this->lastName)) {
            return trim(
                sprintf(
                    '%s %s %s %s',
                    $this->getAttribute('titleBefore'),
                    $this->getAttribute('firstName'),
                    $this->getAttribute('lastName'),
                    $this->getAttribute('titleAfter')
                )
            );
        }

        return $this->account;
    }

    public function getNameAttribute(): string
    {
        return $this->getDisplayNameAttribute();
    }
}
