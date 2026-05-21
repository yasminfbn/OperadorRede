<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Equipamento;
use App\Models\User;

class Manutencao extends Model
{
    protected $fillable = [
        'equipamento_id',
        'status',
        'data_preventiva',
        'observacao',
        'funcionario'
    ];

    public function equipamento()
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}