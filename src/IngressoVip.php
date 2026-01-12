<?php

namespace Unimar\TrabalhoGustavo;

class IngressoVip extends Ingresso {

    public function calcularValor(): float {
        return $this->getValorBase() * 1.25;
    }

    protected function getTipoIngresso(): string {
        return "VIP";
    }
}