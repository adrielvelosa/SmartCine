<?php

namespace Unimar\TrabalhoGustavo;

class Cardapio {

    private string $combo;

    private string $comida;

    private string $bebida;

    private string $doce;


    public function __construct(string $combo,string $comida, string $bebida, string $doce) {
        $this->combo = $combo;
        $this->comida = $comida;
        $this->bebida = $bebida;
        $this->doce = $doce;

    }

    public function getCombo(): string{
        return $this->combo;
    }
   
    public function getBebida(): string{
        return $this->bebida;
    }
   
    public function getComida(): string{
        return $this->comida;
    }
   
    public function getDoce(): string{
        return $this->doce;
    }

    public function setCombo(string $combo): void {
        $this->combo = $combo;
    }

    public function setComida(string $comida): void {
        $this->comida = $comida;
    }

    public function setBebida(string $bebida): void {
        $this->bebida = $bebida;
    }

    public function setDoce(string $doce): void {
        $this->doce = $doce;
    }
}