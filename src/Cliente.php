<?php

namespace Unimar\TrabalhoGustavo;

class Cliente extends Pessoa {

    private int $id;
    private bool $ehEstudante;

    public function __construct(int $idade, string $nome, string $sobrenome, int $id, bool $ehEstudante = false) {
        parent::__construct($idade, $nome, $sobrenome);
        $this->id = $id;
        $this->ehEstudante = $ehEstudante;
    }

    public function getId(): int {
        return $this->id;
    }

    protected function setId(int $id): void {
        $this->id = $id;
    }

    public function getEhEstudante(): bool {
        return $this->ehEstudante;
    }

    public function setEhEstudante(bool $ehEstudante): void {
        $this->ehEstudante = $ehEstudante;
    }

    public function mostrarInformacoes(): void {
        $status = $this->ehEstudante ? " (Estudante)" : "";
        echo "Cliente: {$this->getNome()} {$this->getSobrenome()}{$status}, Idade: {$this->getIdade()}, ID: {$this->id}\n";
    }
}