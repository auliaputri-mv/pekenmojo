<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('users.auth.login');
    }
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);
    $credentials['role'] = 'user';
    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
}

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

public function checkEmail(Request $request)
{
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    $email = strtolower(trim($request->email));

    $user = User::where('email', $email)->first();

    // Tolak email admin
    if ($user && $user->role === 'admin') {
        return back()
            ->withErrors([
                'email' => 'Email ini tidak dapat digunakan untuk login pengguna.'
            ])
            ->withInput();
    }

    // Bersihkan session sebelumnya
    session()->forget([
        'login_email',
        'register_email',
        'register_password',
        'password_mode',
    ]);

    // Jika email sudah terdaftar
    if ($user) {
        session([
            'login_email' => $email,
            'password_mode' => 'login',
        ]);
    }

    // Jika email belum terdaftar
    else {
        session([
            'register_email' => $email,
            'password_mode' => 'register',
        ]);
    }

    return redirect()->route('login.password');
}

public function processPassword(Request $request)
{
    $mode = session('password_mode');

    if (!in_array($mode, ['login', 'register'])) {
        return redirect()->route('login');
    }

    // MODE LOGIN
    if ($mode === 'login') {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt([
            'email' => session('login_email'),
            'password' => $validated['password'],
            'role' => 'user',
        ])) {
            $request->session()->regenerate();

            session()->forget([
                'login_email',
                'password_mode',
            ]);

            return redirect()->route('home');
        }

        return back()->withErrors([
            'password' => 'Password yang kamu masukkan salah.',
        ]);
    }

    // MODE REGISTER
    $validated = $request->validate([
        'password' => [
            'required',
            'confirmed',
            Password::min(8)->mixedCase()->numbers(),
        ],
    ], [
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    session([
        'register_password' => Hash::make($validated['password']),
    ]);

    session()->forget('password_mode');

    return redirect()->route('register.complete');
}
public function showPasswordForm()
{
    $mode = session('password_mode');

    if (!in_array($mode, ['login', 'register'])) {
        return redirect()->route('login');
    }

    $email = $mode === 'login'
        ? session('login_email')
        : session('register_email');

    if (!$email) {
        return redirect()->route('login');
    }

    return view('users.auth.register-password', compact('email', 'mode'));
}
}
