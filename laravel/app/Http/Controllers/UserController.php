<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function login(Request $request) {
        $incomingFields = $request->validate([
            'loginemail' => ['required','email'],
            'loginpassword' => ['required']
        ], [
            // Custom error messages
            'loginemail.required' => 'An email address is required.',
            'loginemail.email' => 'Please enter a valid email address.',

            'loginpassword.required' => 'A password is required.'
        ]);
        
    }
    public function logout(Request $request) {
        auth()->guard()->logout();
        return redirect('/'); 
    }
    public function register(Request $request) {
        $incomingFields = $request->validate([
            'name' => ['required', 'min:3', 'max:10', Rule::unique('users', 'name')],   
            'email' => ['required','email', Rule::unique('users', 'email')],
            'password' => ['required', 'min:8', 'max:30',]
        ], [
            // Custom error messages
            'name.required' => 'Your name is required.',
            'name.min' => 'Your name must be at least 3 characters.',
            'name.max' => 'Your name cannot exceed 10 characters.',

            'email.required' => 'An email address is required.',
            'email.email' => 'Please enter a valid email address.',

            'password.required' => 'A password is required.',
            'password.min' => 'Your password must be at least 8 characters long.',
            'password.max' => 'Your password cannot exceed 30 characters.'
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']);
        $user = User::create($incomingFields);
        auth()->guard()->login($user);

        return redirect('/');
    }
}
