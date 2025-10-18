<?php
namespace App\Controllers\Auth;

use CodeIgniter\Shield\Controllers\LoginController as ShieldLogin;

class LoginController extends ShieldLogin
{
    public function loginView()
    {
        return view('auth/login'); // pakai view custom
    }
}
//tidak digunakan