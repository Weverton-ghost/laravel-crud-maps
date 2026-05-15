<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    public function index()
    {

        // Recuperar os registros do banco dados
        $users = User::orderByDesc('id')->get();

        // Carregar a VIEW
        return view('users.index', ['users' => $users]);
    }

    public function show(User $user)
    {
        return view('users.show', ['user' => $user]);
    }

    public function create()
    {
        // Carregar a VIEW
        return view('users.create');
    }

    public function store(UserRequest $request)
    {
        // 1. Pega apenas os dados validados
        $data = $request->validated();

        // 2. Inicia uma transação para garantir que salva os dois ou nenhum
        DB::beginTransaction();

        try {
            // 3. Cadastrar o usuário
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'], // Lembre-se do bcrypt para segurança!
            ]);

            // 4. Cadastrar o endereço vinculado ao usuário
            // Usamos a relação endereco() que definimos no Model User
            $user->endereco()->create([
                'cep' => $data['cep'],
                'logradouro' => $data['logradouro'],
                'numero' => $data['numero'],
                'bairro' => $data['bairro'],
                'cidade' => $data['cidade'],
                'estado' => $data['estado'],
                'complemento' => $data['complemento'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
            ]);
            

            // Se chegou até aqui sem erros, confirma no banco
            DB::commit();

            return redirect()->route('user.index')->with('success', 'Usuário e endereço cadastrados com sucesso!');
        } catch (\Exception $e) {
            // Se der qualquer erro (banco fora, erro de digitação, etc), desfaz tudo
            DB::rollBack();

            return back()->with('error', 'Erro ao cadastrar: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(User $user)
    {

        return view('users.edit', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user)
    {

        // Validar o formulário
        $request->validated();

        // Editar as informações do registro no banco de dados
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        // Redirecionar o usuário, enviar a mensagem de sucesso
        return redirect()->route('user.show', ['user' => $user->id])->with('success', 'Usuário editado com sucesso!');
    }

    public function destroy(User $user)
    {

        // Apagar o registro no BD
        $user->delete();

        // Redirecionar o usuário, enviar a mensagem de sucesso
        return redirect()->route('user.index')->with('success', 'Usuário apagado com sucesso!');
    }
}
