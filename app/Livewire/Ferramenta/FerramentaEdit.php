<?php

namespace App\Livewire\Ferramenta;

use App\Models\Ferramenta;
use Livewire\Component;

class FerramentaEdit extends Component
{
    public $nome;
    public $tipo;
    public $quantidade;
    public $peso;
    public $preco;

    public function default($id)
    {
        $ferramenta = Ferramenta::find($id);

        $this->nome = $ferramenta->nome;
        $this->tipo = $ferramenta->tipo;
        $this->quantidade = $ferramenta->quantidade;
        $this->peso = $ferramenta->peso;
        $this->preco = $ferramenta->preco;
    }

    public function render()
    {
        return view('livewire.ferramenta.ferramenta-edit');
    }
}
