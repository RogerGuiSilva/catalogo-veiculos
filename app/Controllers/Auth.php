<?php

namespace  App\Controllers;

use App\Models\UsuarioModel ;


class  Auth extends BaseController
{
    public function login()
    {

         if (session()->get('logado')) {
            return redirect()-> to( '/admin/veiculos');
        }

        return view ('login') ;
    }

    public function autenticar()
    {
        $usuarioModel = new UsuarioModel();

        $email  =  $this->request->getPost('email');
        $senha  =  $this->request->getPost('senha');

        $usuario =  $usuarioModel->where('email', $email)->first();

         if ($usuario && password_verify($senha, $usuario['senha'])) {
            session()->set([
                'usuario_id'   => $usuario['id'],
                'usuario_nome' => $usuario['nome'],
                'logado'       => true,
            ]);

            return redirect()->to('/admin/veiculos');
        }

        return redirect()->back()->with ('erro',  ' o Email ou senha inválidos.');
    }

    public function cadastro()
    {
        return view('cadastro');
    }

    public function registrar()

    {
        $usuarioModel = new UsuarioModel();

        $nome  =  $this->request->getPost ('nome');
        $email =  $this->request->getPost ('email');
        $senha =  $this->request->getPost ('senha');

        if ($usuarioModel->where('email', $email)->first()) {
            return redirect()->back()->with('erro', 'Este Email já está cadastrado.');
        }

        $usuarioModel->insert([

            'nome'  => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT),

        ]);

        return redirect()->to('/login')->with('sucesso', 'Conta criada, Já pode fazer login.');
    }

     public function logout()
    {
         session()->destroy();
         return redirect()->to('/login');
    }
}