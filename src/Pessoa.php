<?php

namespace Unimar\TrabalhoGustavo;

abstract class Pessoa {

    private int $idade;
    private string $nome;
    private string $sobrenome;

    public function __construct(int $idade, string $nome, string $sobrenome) {
        $this->idade = $idade;
        $this->nome = $nome;
        $this->sobrenome = $sobrenome;
    }

    public function getIdade(): int {
        return $this->idade;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function getSobrenome(): string {
        return $this->sobrenome;
    }

    public function getNomeCompleto(): string {
        return "$this->nome $this->sobrenome";
    }

    public function setIdade(int $idade): void {
        $this->idade = $idade;
    }

    public function setNome(string $nome): void {
        $this->nome = $nome;
    }

    public function setSobrenome(string $sobrenome): void {
        $this->sobrenome = $sobrenome;
    }

    abstract public function mostrarInformacoes(): void;
}