<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        if ($username == "admin" && $password == "12345") {
            return "Login Berhasil";
        } else {
            return back()->with('error', 'Username atau Password salah');
        }
    }
}