<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function login(Request $request)
    {
        $credentials = $request->validate(['email'=>'required|email','password'=>'required|string']);
        $remember = $request->boolean('remember');
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $destination = Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard');
            return redirect()->intended($destination)->with('success', 'Welcome back to SkillBridge!');
        }
        return back()->withErrors(['email'=>'The provided credentials do not match our records.'])->onlyInput('email');
    }
    public function register(Request $request)
    {
        $data = $request->validate(['name'=>'required|string|max:100','email'=>'required|email|max:150|unique:users','password'=>['required','confirmed',Password::min(8)],'location'=>'nullable|string|max:120']);
        $user = User::create([...$data,'role'=>'user']);
        Auth::login($user); $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success','Your SkillBridge account is ready.');
    }
    public function logout(Request $request)
    {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('home')->with('success','You have been logged out.');
    }
}
