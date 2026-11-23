<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trilhas extends Model
{
    protected $fillable = [
        'titulo',
        'description',
        'data_inicio',
        'data_fim',
        'ativo',
        'responsavel_id'
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'ativo' => 'boolean'
    ];

    public function responsavel() {
        return $this->belongsTo(User::class, 'responsavel_id');
    }

    public function possuiConteudos(): HasMany {
        return $this->hasMany(Conteudos::class, 'trilhas_id');
    }

    public function associados() {
        return $this->belongsToMany(
            User::class,
            'usuarios_has_trilhas',
            'trilhas_id',   
            'usuarios_id'  
        )->withTimestamps();
    }

}
