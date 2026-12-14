<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, MustVerifyEmailTrait;

    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'nombre',
        'apellido',
        'correo_institucional',
        'email_verified_at',
        'password',
        'carrera',
        'rol',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Convierte la contraseña a un hash al asignarla al modelo.
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'email_verified_at' => 'datetime',
        ];
    }

    public function getEmailForVerification(): string
    {
        return $this->correo_institucional;
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->correo_institucional;
    }

    public function routeNotificationForMail($notification = null): string
    {
        return $this->correo_institucional;
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new \App\Notifications\VerifyInstitutionalEmail);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\PasswordResetLink($token));
    }

    public function tutorApplication(): HasOne
    {
        return $this->hasOne(TutorApplication::class, 'student_id', 'id_usuario');
    }

    public function disponibilidadesTutor(): HasMany
    {
        return $this->hasMany(DisponibilidadTutor::class, 'tutor_id', 'id_usuario');
    }
}