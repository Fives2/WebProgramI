<?php

class session {
    private $sessionId;
    private $usuario;
    private $status;
    private $dataHoraInicio;
    private $dataHoraFim;

    public function __construct($sessionId, usuario $usuario) {
        $this->iniciaSession();
        $this->sessionId = $sessionId;
        $this->usuario = $usuario;
        $this->dataHoraInicio = null;
        $this->dataHoraFim = null;
    }

    public function getSessionId() {
        return $this->sessionId;
    }

    public function setSessionId($sessionId) {
        $this->sessionId = $sessionId;
    }

    public function getUsuarioSessao() {
        return $this->usuario;
    }

    public function isActive() {
        echo "Status da sessão " . $this->sessionId . ": " . $this->status . "<br>";
    }

    public function iniciaSession() {
        session_start();
        
        // if(isset($_SESSION['usuario'])) {
        // //Recupera dados da sessao
        // $this->dataHoraInicio = $this->recuperaDadosSessao('dataHoraInicio');
        // $this->dataHoraUltimoAcesso = date('Y-m-d H:i:s');
        // $this->usuario = $this->recuperaDadosSessao('usuario');
        // } else {
        //     $this->dataHoraInicio = date('Y-m-d H:i:s');
        // }

        $this->status = 'ativa';
        $this->dataHoraInicio = date('Y-m-d H:i:s');
        echo "Sessão iniciada para o usuário: " . $this->usuario->getUserName() . " - " . $this->dataHoraInicio . "<br>";
    }

    public function finalizaSession() {
        $this->dataHoraFim = date('Y-m-d H:i:s');
        $this->gravaDadosSessao('dataHoraInicio', $this->dataHoraInicio);
        $this->gravaDadosSessao('dataHoraFim', $this->dataHoraFim);
        $this->gravaDadosSessao('usuario', $this->usuario->getUserName());

        session_unset();
        session_destroy();
        
        $this->status = 'inativa';
        echo "Sessão finalizada para o usuário: " . $this->usuario->getUserName() . " - " . $this->dataHoraFim . "<br>";
    }

    public function gravaDadosSessao($chave, $valor) {
        $_SESSION[$chave] = $valor;
    }

    public function recuperaDadosSessao($chave) {
        return isset($_SESSION[$chave]) ? $_SESSION[$chave] : null;
    }

}