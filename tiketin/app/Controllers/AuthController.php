<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function login(): string
    {
        return view('auth/login', [
            'title' => 'Masuk Akun — TIKETIN',
        ]);
    }

    public function register(): string
    {
        return view('auth/register', [
            'title' => 'Daftar Akun — TIKETIN',
        ]);
    }
}
