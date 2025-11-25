<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Exception;

class GoogleController extends Controller
{
    //
    public function googlePage()
    {
        return Socialite::driver('google')->redirect();
    }
    public function googlecallback()
    {
        try {

            $user = Socialite::driver('google')->user();
            $findUser = User::where('google_id', $user->id)->first();

            if ($findUser) {
                Auth::login($findUser);
                return redirect()->intended('dashboard');
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'password' => Hash::make('password'),
                ]);
                Auth::login($newUser);
                return redirect()->intended('dashboard');
            }

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong ! ' . $e->getMessage()
            ]);
        }
    }
}
