<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Endereco extends Model
{
    use HasFactory;

    // Define quais campos o Laravel permite salvar em massa (Mass Assignment)
    protected $fillable = [
        'user_id',
        'cep',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'latitude',
        'longitude'
    ];

    // Diz que este endereço pertence a um Usuário
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

