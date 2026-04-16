<?php

namespace App\Livewire\Ferramenta;

use App\Models\Ferramenta;
use Livewire\Component;

class FerramentaCreate extends Component
{
    public $nome;
    public $tipo;
    public $quantidade;
    public $peso;
    public $preco;

    public function save()
    {
        Ferramenta::create([
            'nome' => $this->nome,
            'tipo' => $this->tipo,
            'quantidade' => $this->quantidade,
            'peso' => $this->peso,
            'preco' => $this->preco,
        ]);
 
        return redirect()->to('/ferramenta');
    }

    public function render()
    {
        return view('livewire.ferramenta.ferramenta-create');
    }
}
