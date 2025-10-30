<?php

namespace App\Livewire\Usuarios;

use App\Models\User;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UsuarioCreate extends Component
{

    public $nome;
    public $email;
    public $password;

    protected $rules = [
        'nome' => 'required|string|min:4|max:80',
        'email' => 'required|unique:users,email',
        'password' => 'required|string|min:6',
    ];

    protected $messages = [
        'nome.required' => 'campo nome é obrigatorio',
        'nome.string' => 'O nome deve ser um texto válido',
        'nome.min' => 'o campo nome tem um minimo de 4 caracteres',
        'nome.max' => 'campo nome tem um maximo de 80 caracteres',

        'email.required' => 'campo email é obrigatorio',
        'email.unique' => 'o campo email é unico',
        'email.email' => 'o campo email esta escrito de forma incorreta',

        'password.required' => 'campo senha é obrigatorio',
        'password.min' => 'campo senha tem um minimo de 6 caracteres'
    ];

    public function create()
    {

        $this->validate();

        $user = User::create([
            'password' => Hash::make($this->password),
            'email' => $this -> email,
        ]);

        Usuario::create([
            'user_id' =>$user->id,
            'nome' => $this->nome,
        ]);

        session()->flash('message', 'Usuario criado com sucesso.');
        $this->reset(['nome', 'email', 'password']);
        return redirect()->route('usuario.index');
    }
    
    public function render()
    {
        return view('livewire.usuarios.usuario-create');
    }
}
