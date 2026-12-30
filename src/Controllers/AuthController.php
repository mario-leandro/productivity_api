<?php

namespace App\Controllers;

use App\Models\Usuario;
use App\Helpers\Helper;

class AuthController
{
    public function __construct(
        private Usuario $usuario,
        private Helper $helper
    ) {}

    public function login(array $credentials): array
    {
        try {
            $dados = $this->helper->Request();

            $user = $this->usuario->findByEmail($credentials['email']);
            if (!$user) {
                return ['success' => false, 'message' => 'Usuário não encontrado'];
            }
            
            $this->helper->verifyPassword($credentials['password'], $user->password);
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
        return ['success' => true, 'message' => 'Login bem-sucedido'];
    }
}