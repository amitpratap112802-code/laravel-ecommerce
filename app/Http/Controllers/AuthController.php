<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
 public function loginForm(){ return view('auth.login'); }
 public function login(Request $r){ $c=$r->validate(['email'=>'required|email','password'=>'required']);
  if(Auth::attempt($c,$r->boolean('remember'))){ $r->session()->regenerate(); return redirect()->intended(Auth::user()->is_admin?route('admin.dashboard'):route('home'))->with('success','Welcome back, '.Auth::user()->name.' 👋'); }
  return back()->withErrors(['email'=>'Wrong email or password'])->onlyInput('email'); }
 public function registerForm(){ return view('auth.register'); }
 public function register(Request $r){ $d=$r->validate(['name'=>'required|max:80','email'=>'required|email|unique:users','password'=>'required|min:8|confirmed']);
  $u=User::create(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password'])]); Auth::login($u); return redirect()->route('home')->with('success','Account created. Happy shopping! 🎉'); }
 public function logout(Request $r){ Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect()->route('home'); }
}
