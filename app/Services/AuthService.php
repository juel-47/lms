<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Register a new user.
     */
    public function register(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'status' => 'active',
            ]);

            // Create profile
            $user->profile()->create();

            // Assign Spatie Role (Assumes role name matches $data['role'])
            if ($user->role !== 'admin') {
                $user->assignRole($data['role']);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user,
                'token' => $token
            ];
        });
    }

    /**
     * Login user.
     */
    public function login(array $credentials)
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        if ($user->status !== 'active') {
            throw ValidationException::withMessages([
                'email' => ['Your account is ' . $user->status . '.'],
            ]);
        }

        // Update last login
        $user->update(['last_login_at' => now()]);
        
        // Revoke old tokens
        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Logout user.
     */
    public function logout($user)
    {
        $user->currentAccessToken()->delete();
        return true;
    }

    /**
     * Update user profile.
     */
    public function updateProfile($user, array $data)
    {
        return DB::transaction(function () use ($user, $data) {
            if (isset($data['name'])) {
                $user->update(['name' => $data['name']]);
            }

            $profileData = collect($data)->except(['name', 'avatar'])->toArray();
            
            if (isset($data['avatar']) && $data['avatar'] instanceof \Illuminate\Http\UploadedFile) {
                // Delete old avatar if exists
                if ($user->profile->avatar) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile->avatar);
                }
                $profileData['avatar'] = $data['avatar']->store('avatars', 'public');
            }

            $user->profile()->update($profileData);
            
            return $user->load('profile');
        });
    }

    /**
     * Forgot password logic.
     */
    public function forgotPassword(string $email)
    {
        // Implementation for sending reset link
        return true; 
    }

    /**
     * Reset password logic.
     */
    public function resetPassword(array $data)
    {
        // Implementation for resetting password with token
        return true;
    }
}
