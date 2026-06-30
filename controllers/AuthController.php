<?php

class AuthController {
    private $authModel;

    public function __construct($authModel) {
        $this->authModel = $authModel;
    }

    public function login($username, $password) {
        return $this->authModel->login($username, $password);
    }
}
