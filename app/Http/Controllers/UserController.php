<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    // Show Registration Form
    public function showLoginForm(){
        return view('register');
    }

    // User Login
    public function userLogin(Request $request)
    {
        Log::info('Login attempt started', [
            'email' => $request->email
        ]);

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $userDetails = UserModel::where('email', $credentials['email'])->first();

        if ($userDetails) {

                Log::info('User found for login', [
                    'user_id' => $userDetails->id,
                    'email' => $userDetails->email
                ]);

                if (!Hash::check($credentials['password'], $userDetails->password)) {

                    Log::warning('Invalid password attempt', [
                        'email' => $credentials['email']
                    ]);

                    return response()->json([
                        'message' => 'Invalid password',
                        'userName' => $userDetails->userName
                    ], 422);
                }

                Log::info('Login successful', [
                    'user_id' => $userDetails->id
                ]);

                return response()->json([
                    'message' => 'Login successful',
                    'user' => $userDetails
                ], 200);
            }

            Log::warning('Login failed - invalid email', [
                'email' => $credentials['email']
            ]);

            return response()->json([
                'message' => 'Invalid email address'
            ], 422);
    }


    //User Registration
    public function userRegister(Request $registerrequest)
    {
        Log::info('User registration attempt', [
            'email' => $registerrequest->email,
            'username' => $registerrequest->username
        ]);

        $registerObj = $registerrequest->validate([
            'username' => 'required|string',
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $checkAlreadyuserInaDatabase = UserModel::where('userName', $registerObj['username'])->first();

        if ($checkAlreadyuserInaDatabase) {

            Log::warning('Registration failed - username already taken', [
                'username' => $registerObj['username']
            ]);

            return response()->json([
                'message' => 'Username already taken',
                'userName' => $registerObj['username']
            ], 422);
        }

        $user = UserModel::create([
            'userName' => $registerObj['username'],
            'email' => $registerObj['email'],
            'password' => bcrypt($registerObj['password']),
        ]);

        if (!$user) {

            Log::error('Registration failed - database error', [
                'email' => $registerObj['email']
            ]);

            return response()->json([
                'message' => 'Registration failed'
            ], 422);
        }

        Log::info('Registration successful', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

        return response()->json([
            'message' => 'Registration Successful',
            'user' => $user
        ], 200);
    }

}
