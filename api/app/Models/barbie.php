<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barbie extends Model
{
    // O ponto e vírgula (;) deve fechar a linha. 
    // Não pode ter uma { solta embaixo dele.
    protected $fillable = ['nome', 'profissao', 'preco'];
}