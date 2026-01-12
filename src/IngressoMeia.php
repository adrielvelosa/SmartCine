<?php

namespace Unimar\TrabalhoGustavo;

class IngressoMeia extends Ingresso {

    public function calcularValor(): float {
        return $this->getValorBase() / 2;
    }

    protected function getTipoIngresso(): string {
        return "Meia";
    }
}