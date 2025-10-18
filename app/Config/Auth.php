<?php

namespace Config;

use CodeIgniter\Shield\Config\Auth as ShieldAuth;

class Auth extends ShieldAuth
{
    // Misal override tampilan login/register
    public array $views = [
        'login'    => 'App\Views\Auth\login',
        'register' => 'App\Views\Auth\register',
    ];

    public string $registerRedirect = 'login';

    public string $LoginRedirect = '/dashboard';

}
