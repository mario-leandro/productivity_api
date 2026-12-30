<?php

namespace App\Services;

use App\Models\Usuario;
use App\Helpers\Helper;
use App\Controllers\AuthController;

class AuthService
{
    public function __construct(
        private Usuario $usuario,
        private Helper $helper,
        private AuthController $authController
    ) {}
}