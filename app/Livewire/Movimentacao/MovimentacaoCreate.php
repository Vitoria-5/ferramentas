<?php

namespace App\Livewire\Movimentacao;

use App\Models\Movimentacao;
use Livewire\Component;

class MovimentacaoCreate extends Component
{
    public $nome_ferramenta;
    public $quantidade;
    public $entrada;
    public $saida;

    public function save()
    {
        Movimentacao::create([
            'nome_ferramenta' => $this->nome_ferramenta,
            'quantidade' => $this->quantidade,
            'entrada' => $this->entrada,
            'saida' => $this->saida,
        ]);
 
        return redirect()->to('/movimentacao');
    }


    public function render()
    {
        return view('livewire.movimentacao.movimentacao-create');
    }
}
