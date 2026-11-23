<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',
        'tipos_id',
        'image'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tipo() {
        return $this->belongsTo(Tipos::class, 'tipos_id');
    }

    public function isGestor() {
        return $this->tipo?->nome == 'gestor';
    }

    public function isAssociado() {
        return $this->tipo?->nome == 'associado';
    }

    public function trilhasParticipantes() {
        return $this->belongsToMany(
            Trilhas::class,
            'usuarios_has_trilhas',
            'usuarios_id',
            'trilhas_id'
        )->withTimestamps();
    }

}
