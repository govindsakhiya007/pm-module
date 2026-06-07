<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\AuditLogService;

use App\Models\User;

class AuthController extends Controller
{
    // Register a new user and create a token
    public function register(Request $request)
    {
        try {
            // Validate the incoming request data
            $inputs = $request->validate([
                'name' => 'required|string|min:5|max:255',
                'email' => 'required|email|unique:users|max:255',
                'password' => 'required|min:6|max:100',
                'company_id' => 'required|exists:companies,id',
                'role' => 'required|in:admin,manager,employee'
            ]);

            $inputs['password'] = bcrypt($inputs['password']);
            $user = User::create($inputs);

            // Log the registration action
            AuditLogService::log(
                'register',
                'user',
                $user->id,
                null,
                [
                    'email' => $user->email
                ]
            );

            return response()->json([
                'message' => 'Registration successfully.',
                'token' => $user->createToken('token')->plainTextToken],
                200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    // Login the user and create a token
    public function login(Request $request) {
        try {
            // Validate the incoming request data
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (!Auth::attempt($request->only('email', 'password'))) {
                return response()->json([
                    'message' => 'Invalid credentials.'
                ], 500);
            }
            
            $user = Auth::user();

            // Log the login action
            AuditLogService::log(
                'login',
                'user',
                $user->id,
                null,
                [
                    'email' => $user->email
                ]
            );

            return response()->json([
                'message' => 'LoggedIn successfully.',
                'role' => $user->role,
                'token' => $user->createToken('token')->plainTextToken],
                200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
                ],500);
        }
    }
    
    // Logout the user and revoke all tokens
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->tokens()->delete();

            // Log the logout action
            AuditLogService::log(
                'logout',
                'user',
                $user->id,
                null,
                [
                    'email' => $user->email
                ]
            );
        }

        return response()->json([
            'message' => 'Logged out successfully'
        ], 200);
    }
}
