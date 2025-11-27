<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        if (! $user) {
            $user = User::first();
            if (! $user) {
                $user = User::create([
                    'name' => 'User',
                    'email' => 'user@example.com',
                    'password' => Hash::make('123'),
                ]);
            }
        }
        return view('home.user.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            $user = User::first();
            if (! $user) {
                $user = User::create([
                    'name' => 'User',
                    'email' => 'user@example.com',
                    'password' => Hash::make('123'),
                ]);
            }
        }

        // $user guaranteed exists here

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.($user->id ?? 'NULL')],
        ]);

        $user->fill($validated);

        $user->save();

        return back()->with('status', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            $user = User::first();
        }

        if (! $user) {
            return back()->withErrors(['user' => 'Tidak ada user untuk diperbarui.']);
        }

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (! Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah']);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return back()->with('status_password', 'Password berhasil diubah');
    }
}


