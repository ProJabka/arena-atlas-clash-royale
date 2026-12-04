<?php
namespace App\Http\Controllers;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AccountController extends Controller
{
    public function registerForm() { return view('portal.auth', ['register' => true]); }
    public function loginForm() { return view('portal.auth', ['register' => false]); }
    public function register(Request $request)
    {
        $data = $request->validate(['login' => ['required', 'string', 'min:3', 'max:40', 'unique:players,login'],
            'password' => ['required', 'string', 'min:8', 'confirmed']]);
        $player = Player::create(['login' => $data['login'], 'password' => Hash::make($data['password'])]);
        Auth::login($player);
        $request->session()->regenerate();
        return redirect()->route('home');
    }
    public function login(Request $request)
    {
        $data = $request->validate(['login' => ['required', 'string'], 'password' => ['required', 'string']]);
        if (!Auth::attempt($data)) return back()->withErrors(['login' => 'Неверный логин или пароль.'])->onlyInput('login');
        $request->session()->regenerate();
        return redirect()->route('home');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
