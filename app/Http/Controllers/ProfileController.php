<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $stats = [
            'total'       => $user->tasks()->count(),
            'pending'     => $user->tasks()->where('status', 'pending')->count(),
            'in_progress' => $user->tasks()->where('status', 'in_progress')->count(),
            'completed'   => $user->tasks()->where('status', 'completed')->count(),
            'overdue'     => $user->tasks()
                                ->where('due_date', '<', now())
                                ->where('status', '!=', 'completed')
                                ->count(),
            'high'        => $user->tasks()->where('priority', 'high')->where('status', '!=', 'completed')->count(),
        ];

        return view('profile.show', compact('user', 'stats'));
    }

    public function edit(): View
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'student_number' => [
                'required',
                'string',
                'regex:/^\d{2}-\d{5}$/',
                'unique:users,student_number,' . $user->id,
            ],
            'email'          => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ], [
            'student_number.regex'  => 'Student number must follow the format: YY-NNNNN (e.g. 23-71021).',
            'student_number.unique' => 'This student number is already registered.',
        ]);

        $user->update([
            'name'           => $request->name,
            'student_number' => $request->student_number,
            'email'          => $request->email,
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::defaults()],
        ], [
            'current_password.current_password' => 'The current password you entered is incorrect.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('profile.show')
            ->with('success', 'Password changed successfully!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.current_password' => 'The password you entered is incorrect.',
        ]);

        $user = Auth::user();
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')
            ->with('status', 'Your account has been deleted.');
    }
}