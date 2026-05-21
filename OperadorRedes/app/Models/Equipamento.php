<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Manutencao;
use App\Models\User;

class Equipamento extends Model
{
    protected $fillable = [
        'nome_funcionario', 'mac_andress', 'endereco_ip', 'voltagem',
        'codigo', 'fabricante', 'preco', 'quantidade'
    ];
    public function manutencao(){
        return $this -> hasMany(Manutencao::class);
    }
    public function users(){
        return $this -> belongsTo(User::class);
    }
}
