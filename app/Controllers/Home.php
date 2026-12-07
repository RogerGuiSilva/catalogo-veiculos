<?php

namespace App\Controllers;

use App\Models\PropostaModel;
use App\Models\VeiculoModel;

class Home extends BaseController
{
    public function index()
    {
        $veiculoModel = new VeiculoModel();
        $veiculos = $veiculoModel
            ->select('veiculos.*, marcas.nome as marca_nome')
            ->join('marcas', 'marcas.id = veiculos.marca_id')
            ->where('veiculos.status', 'disponivel')
            ->orderBy('veiculos.id', 'DESC')
            ->findAll();

        return view('vitrine', ['veiculos' => $veiculos]);
    }

    public function detalhes($id)
    {
        $veiculoModel = new VeiculoModel();
        $veiculo = $veiculoModel
            ->select('veiculos.*, marcas.nome as marca_nome')
            ->join('marcas', 'marcas.id = veiculos.marca_id')
            ->find($id);

        if (!$veiculo) {
            return redirect()->to('/');
        }

        return view('detalhes_veiculo', ['veiculo' => $veiculo]);
    }

    public function enviarProposta($id)
    {
        $propostaModel = new PropostaModel();

        $propostaModel->insert([
            'nome_interessado' => $this->request->getPost('nome_interessado'),
            'email'            => $this->request->getPost('email'),
            'telefone'         => $this->request->getPost('telefone'),
            'mensagem'         => $this->request->getPost('mensagem'),
            'veiculo_id'       => $id,
        ]);

        return redirect()->to('/veiculo/' . $id)->with('sucesso', 'Proposta enviada com sucesso! Em breve entraremos em contato.');
    }
}