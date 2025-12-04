<?php


class Computador {

    private $nome;

    public $status;

    public function __construct($nome) {
        $this->nome = $nome;
    }

    public function ligar() {
        if ($this->status == "ligado") {
            echo "O " . $this->nome . " já está ligado.<br>";
        } else {
            $this->status = "ligado";
            echo "O " . $this->nome . " foi ligado.<br>";
        }
    }

    public function desligar() {
        if ($this->status == "desligado") {
            echo "O " . $this->nome . " já está desligado.<br>";
        } else {
            $this->status = "desligado";
            echo "O " . $this->nome . " foi desligado.<br>";
        }
        
    }

    public function status() {
        if (!isset($this->status)) {
            $this->status = "desligado";
        }
        echo "O " . $this->nome . " está " . $this->status . ".<br>";
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }
}