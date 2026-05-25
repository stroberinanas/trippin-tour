<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        $user = DB::table('user')
            ->where('username', $username)
            ->where('password', $password)
            ->first();

        if ($user) {
            Session::put('id', $user->id);
            Session::put('username', $user->username);

            if ($user->username == 'admin' && $user->password == 'admin') {
                Session::put('role', 'admin');
            } else {
                Session::put('role', 'user');
            }
            return redirect('/tour');
        } else {
            return redirect('/login?pesan=gagal');
        }
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login?pesan=berhasil_logout');
    }

    public function register(Request $request)
    {
        if ($request->username == 'admin') {
            return redirect('/register?pesan=gagal');
        }

        $username = $request->username;
        $password = $request->password;

        DB::table('user')->insert([
            'username' => $username,
            'password' => $password,
        ]);

        return redirect('/login?pesan=register_berhasil');
    }
}
