<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'email',
        'numero',
        'adresse',
        'role',
        'admin_role',
        'password',
        'otp_code',
        'otp_expire_at',
        'statut',
    ];

    /** Rôles réservés aux comptes avec role = admin (back-office). */
    public const ADMIN_ROLES = [
        'super_admin',
        'gestionnaire',
        'lecteur',
    ];

    public static function adminRoleLabels(): array
    {
        return [
            'super_admin' => 'Super administrateur',
            'gestionnaire' => 'Gestionnaire',
            'lecteur' => 'Lecteur (consultation)',
        ];
    }

    public function adminRoleLabel(): string
    {
        $key = $this->admin_role;

        return self::adminRoleLabels()[$key] ?? ($key ?: '—');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'admin' && $this->admin_role === 'super_admin';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'otp_expire_at' => 'datetime',
        ];
    }

    public function commandesMagasin()
    {
        return $this->hasMany(CommandesMagasin::class);
    }

    public function prestations()
    {
        return $this->hasMany(Prestation::class);
    }

    public function userNotifications()
    {
        return $this->hasMany(UserNotification::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }
}
