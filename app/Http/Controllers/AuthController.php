<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function loginUser(Request $request)
    {
        // return 1;

        $request->validate([
            'email' => 'email|required',
            'password' => "required|min:6"
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('web')->attempt($credentials)) {
            return redirect()->route('pages.dashborad');
        }
        return "Invalid Credentials";
    }

    public function register()
    {
        return view('pages.register');
    }
    public function registerUser(Request $request)
    {
        // return $request;

        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required',
            'address' => 'required',
            'phone_no' => 'required|numeric|digits:10'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'address' => $request->address,
            'phone_no' => $request->phone_no

        ];
        $created = User::create($data);
        if ($created) {
            return redirect()->back()->with(['message' => 'User Registered Successfully']);
        }
        return redirect()->back()->with(['message' => 'Unable to Register User']);
    }



    public function logoutUser()
    {
        Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerate();
        return redirect()->route('auth.login');
    }

    // Form banate hain
    // Form ka data controller pe bhejte hain POST se
    // Validate krte hain
    // Last me store kr dete hain table me
}
