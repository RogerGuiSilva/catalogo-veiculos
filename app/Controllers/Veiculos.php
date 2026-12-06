<?php

namespace App\Controllers;

use App\Models\MarcaModel;
use App\Models\PropostaModel;
use App\Models\VeiculoModel;

class Veiculos extends BaseController
{
    public function index()
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $veiculoModel = new VeiculoModel();
        $veiculos = $veiculoModel
            ->select('veiculos.*, marcas.nome as marca_nome')
            ->join('marcas', 'marcas.id = veiculos.marca_id')
            ->orderBy('veiculos.id', 'DESC')
            ->findAll();

        return view('admin_veiculos', ['veiculos' => $veiculos]);
    }

    public function novo()
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $marcaModel = new MarcaModel();
        return view('admin_veiculo_form', [
            'marcas'  => $marcaModel->findAll(),
            'veiculo' => null
        ]);
    }

    public function salvar()
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $veiculoModel = new VeiculoModel();

        $veiculoModel->insert([
            'modelo'        => $this->request->getPost('modelo'),
            'ano'           => $this->request->getPost('ano'),
            'preco'         => $this->request->getPost('preco'),
            'quilometragem' => $this->request->getPost('quilometragem'),
            'cambio'        => $this->request->getPost('cambio'),
            'combustivel'   => $this->request->getPost('combustivel'),
            'descricao'     => $this->request->getPost('descricao'),
            'imagem'        => $this->request->getPost('imagem'),
            'status'        => $this->request->getPost('status'),
            'marca_id'      => $this->request->getPost('marca_id'),
            'usuario_id'    => session()->get('usuario_id'),
        ]);

        return redirect()->to('/admin/veiculos')->with('sucesso', 'Veículo cadastrado!');
    }

    public function editar($id)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $veiculoModel = new VeiculoModel();
        $marcaModel   = new MarcaModel();

        return view('admin_veiculo_form', [
            'marcas'  => $marcaModel->findAll(),
            'veiculo' => $veiculoModel->find($id)
        ]);
    }

    public function atualizar($id)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $veiculoModel = new VeiculoModel();

        $veiculoModel->update($id, [
            'modelo'        => $this->request->getPost('modelo'),
            'ano'           => $this->request->getPost('ano'),
            'preco'         => $this->request->getPost('preco'),
            'quilometragem' => $this->request->getPost('quilometragem'),
            'cambio'        => $this->request->getPost('cambio'),
            'combustivel'   => $this->request->getPost('combustivel'),
            'descricao'     => $this->request->getPost('descricao'),
            'imagem'        => $this->request->getPost('imagem'),
            'status'        => $this->request->getPost('status'),
            'marca_id'      => $this->request->getPost('marca_id'),
        ]);

        return redirect()->to('/admin/veiculos')->with('sucesso', 'Veículo atualizado!');
    }

    public function excluir($id)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $veiculoModel = new VeiculoModel();
        $veiculoModel->delete($id);

        return redirect()->to('/admin/veiculos')->with('sucesso', 'Veículo excluído!');
    }

    public function propostas()
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $propostaModel = new PropostaModel();
        $propostas = $propostaModel
            ->select('propostas.*, veiculos.modelo as veiculo_modelo, marcas.nome as marca_nome')
            ->join('veiculos', 'veiculos.id = propostas.veiculo_id')
            ->join('marcas', 'marcas.id = veiculos.marca_id')
            ->orderBy('propostas.id', 'DESC')
            ->findAll();

        return view('admin_propostas', ['propostas' => $propostas]);
    }
}