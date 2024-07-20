<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Show Register/Create Form
    public function create() {
        return view('user.register');
    }
    // Create New User
    public function store(Request $request) {
        $formFields = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', Rule::unique('users', 'email')], //assumes table names
            'password' => 'required|confirmed|min:6' //needs to be or ... or
        ]);

        // Hash Password
        $formFields['password'] = bcrypt($formFields['password']);

        // Create User
        $user = User::create($formFields);

        // Login
        auth()->login($user);

        return redirect('/home')->with('message', 'User created and logged in');
    }

    // Logout User
    public function logout(Request $request) {
        auth()->logout();

        $request->session()->invalidate(); //clears their session 
        $request->session()->regenerateToken(); //regenerates their @csrf token

        return redirect('/home')->with('logout-message', 'You have been logged out!');

    }

    // Show Login Form
    public function login() {
        return view('user.login');
    }

   // Authenticate User
    public function authenticate(Request $request) {
        $formFields = $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required'
        ]);

         if(auth()->attempt($formFields)) {  //attempt is a method to try logging in
            $request->session()->regenerate();

            return redirect('/home')->with('login-message', 'You are now logged in!');
        }
        // Show issue in error code of login form, general to avoid revealing useful data
        return back()->withErrors(['email' => 'Invalid Credentials'])->onlyInput('email');
        // Appears only in email field, onlyInput() = flash an array of input to the session.
    }
}
