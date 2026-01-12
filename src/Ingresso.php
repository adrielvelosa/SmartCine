<?php

namespace Unimar\TrabalhoGustavo;

class Ingresso {

    private Sessao $sessao;
    private Pessoa $cliente;

    public function __construct(Sessao $sessao, Pessoa $cliente) {
        $this->sessao = $sessao;
        $this->cliente = $cliente;
    }

    protected function getValorBase(): float {
        return $this->sessao->getValorBase();
    }

    public function getSessao(): Sessao {
        return $this->sessao;
    }

    public function getCliente(): Pessoa {
        return $this->cliente;
    }

    public function calcularValor(): float {
        return $this->getValorBase();
    }

    protected function getTipoIngresso(): string {
        return "Inteiro";
    }

    public function exibirValor(): void {
        echo "O valor do ingresso (" . $this->getTipoIngresso() . ") é R$ " . number_format($this->calcularValor(), 2, ',', '.') . "\n";
    }

    public function exibirResumoPedido(): void {
        echo "\n--- RESUMO DO PEDIDO ---\n";
        echo "Filme: " . $this->sessao->getFilme()->getTitulo() . "\n";
        echo "Sessão: Sala " . $this->sessao->getSala() . " (" . $this->sessao->getHorario() . ")\n";
        echo "Cliente: " . $this->cliente->getNomeCompleto() . "\n";
        echo "Tipo: " . $this->getTipoIngresso() . "\n";
        echo "Valor a Pagar: R$ " . number_format($this->calcularValor(), 2, ',', '.') . "\n";
        echo "--------------------------\n";
    }
}