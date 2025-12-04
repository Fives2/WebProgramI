<?php


class calculadora {

    private $numero1;
    private $numero2;

    public function setNumero1($numero1) {
        $this->numero1 = $numero1;
    }

    public function setNumero2($numero2) {
        $this->numero2 = $numero2;
    }

    public function somar() {
        return $this->numero1 + $this->numero2;
    }

    public function subtrair() {
        return $this->numero1 - $this->numero2;
    }

    public function multiplicar() {
        return $this->numero1 * $this->numero2;
    }

    public function dividir() {
        if ($this->numero2 != 0) {
            return $this->numero1 / $this->numero2;
        } else {
            return "Divisão por zero não é permitida.";
        }
    }

}