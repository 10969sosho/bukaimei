<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // Tambahkan logging untuk debugging
        \Log::info('Login attempt:', $request->all());
    
        // Ubah validasi sesuai form
        $credentials = $request->validate([
            'username' => 'required',  // Ubah dari email ke username
            'password' => 'required',
        ]);
    
        // Debug credentials yang digunakan
        \Log::info('Credentials being used:', array_merge(
            $credentials,
            ['password' => '[HIDDEN]']
        ));
    
        if (Auth::guard('admin')->attempt($credentials)) {
            // Debug successful login
            \Log::info('Login successful for username:', [
                'username' => $request->username
            ]);
    
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }
    
        // Debug failed login
        \Log::info('Login failed for username:', [
            'username' => $request->username
        ]);
    
        return back()->withErrors([
            'username' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ])->withInput($request->except('password'));
    }
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}