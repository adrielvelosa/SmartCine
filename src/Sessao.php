<?php

namespace Unimar\TrabalhoGustavo;

use Unimar\TrabalhoGustavo\Cliente;
use Unimar\TrabalhoGustavo\Filme;

class Sessao {
    private Filme $filme;
    private int $sala;
    private string $horario;
    private float $valorBase;
    private array $clientes = [];

    public function __construct(Filme $filme, int $sala, string $horario, float $valorBase, array $clientes) {
        $this->filme = $filme;
        $this->sala = $sala;
        $this->horario = $horario;
        $this->valorBase = $valorBase;
        $this->clientes = $clientes;
    }

    public function getFilme(): Filme {
        return $this->filme;
    }

    public function getSala(): int {
        return $this->sala;
    }

    public function getHorario(): string {
        return $this->horario;
    }

    public function getClientes(): array {
        return $this->clientes;
    }

    public function getValorBase(): float {
        return $this->valorBase;
    }

    public function setFilme(Filme $filme): void {
        $this->filme = $filme;
    }

    public function setSala(int $sala): void {
        $this->sala = $sala;
    }

    public function setHorario(string $horario): void {
        $this->horario = $horario;
    }

    public function setValorBase(float $valorBase): void {
        $this->valorBase = $valorBase;
    }

    public function adicionarCliente(Cliente $cliente): void {
        $this->clientes[] = $cliente;
        echo "Cliente " . $cliente->getNomeCompleto() . " adicionado.\n";
    }

    public function listarClientes(): void {
        echo "Pessoas que vão assistir à esse filme:\n";
        foreach ($this->clientes as $cliente) {
            echo $cliente->getNome() . "\n";
        }
    }

    public function retornarDados(): string {
        return "Sessão: " . $this->getFilme()->getTitulo() .
            " | Sala: {$this->getSala()} | Horário: {$this->getHorario()}\n";
    }
}