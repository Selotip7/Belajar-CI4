<?php

namespace App\Controllers;

// use CodeIgniter\Controller;
class User extends BaseController
// class User extends Controller
{
    public function index()
    {
        return view('user/index');
    }

     public function registr()
    {
        return view('Views/auth/register');
    }
    
     public function login()
    {
        return view('Views/auth/login');
    }
  
}

