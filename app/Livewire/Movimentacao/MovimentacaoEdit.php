<?php

namespace App\Livewire\Movimentacao;

use App\Models\Movimentacao;
use Livewire\Component;

class MovimentacaoEdit extends Component
{
    public $nome_ferramenta;
    public $quantidade;
    public $entrada;
    public $saida;

    public function default($id)
    {
        $ferramenta = Movimentacao::find($id);

        $this->nome_ferramenta = $ferramenta->nome;
        $this->quantidade = $ferramenta->quantidade;
        $this->entrada = $ferramenta->entrada;
        $this->saida = $ferramenta->saida;
    }

    public function render()
    {
        return view('livewire.movimentacao.movimentacao-edit');
    }
}
