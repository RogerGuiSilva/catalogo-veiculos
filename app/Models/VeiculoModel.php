<?php

namespace App\Models;

use CodeIgniter\Model;

class VeiculoModel extends Model
{
    protected $table = 'veiculos';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'modelo',
        'ano',
        'preco',
        'quilometragem',
        'cambio',
        'combustivel',
        'descricao',
        'imagem',
        'status',
        'marca_id',
        'usuario_id'
    ];
}