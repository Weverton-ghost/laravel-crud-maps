<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $userId = $this->route('user');

        return [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . ($userId ? $userId->id : null),
            'password' => 'required|min:6',

            // Validação do endereço normal
            'cep' => 'required|max:9',
            'logradouro' => 'required|string|max:255',
            'numero' => 'required|string|max:10',
            'bairro' => 'required|string|max:255',
            'cidade' => 'required|string|max:255',
            'estado' => 'required|string|size:2',
            'complemento' => 'nullable|string|max:255',

            // Validação para latitude e longitude (opcional, mas se fornecido deve ser numeros)
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];
    }

    public function messages(): array
    {
        return[
            'name.required' => 'Campo nome é obrigatório!',
            'email.required' => 'Campo e-mail é obrigatório!',
            'email.email' => 'Necessário enviar e-mail válido!',
            'email.unique' => 'O e-mail já está cadastrado!',
            'password.required' => 'Campo senha é obrigatório!',
            'password.min' => 'Senha com no mínimo :min caracteres!',

            'cep.required' => 'Campo CEP é obrigatório!',
            'logradouro.required' => 'Campo Logradouro é obrigatório!',
            'numero.required' => 'Campo Número é obrigatório!',
            'bairro.required' => 'Campo Bairro é obrigatório!',
            'cidade.required' => 'Campo Cidade é obrigatório!',
            'estado.required' => 'Campo Estado é obrigatório!',
            'estado.size' => 'Campo Estado deve ter 2 caracteres ex: MT!',
        ];
    }
}
