<?php

class usuario {
    private $userName;
    private $userLogin;
    private $userSenha;

    public function __construct($userName, $userLogin, $userSenha) {
        $this->userName = $userName;
        $this->userLogin = $userLogin;
        $this->userSenha = $userSenha;
    }

    public function getUserName() {
        return $this->userName;
    }

    public function setUserName($userName) {
        $this->userName = $userName;
    }

    public function getUserLogin() {
        return $this->userLogin;
    }

    public function setUserLogin($userLogin) {
        $this->userLogin = $userLogin;
    }

    public function getUserSenha() {
        return $this->userSenha;
    }

    public function setUserSenha($userSenha) {
        $this->userSenha = $userSenha;
    }

}
