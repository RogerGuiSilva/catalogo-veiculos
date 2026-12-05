<?php

namespace App\Models;

use CodeIgniter\Model;

class PropostaModel extends Model
{
    protected $table = 'propostas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nome_interessado',
        'telefone',
        'email',
        'mensagem',
        'veiculo_id'
    ];
}