<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'student_number' => [
                'required',
                'string',
                'regex:/^\d{2}-\d{5}$/',
                'unique:users,student_number',
            ],
            'email'          => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'       => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'student_number.required' => 'Student number is required.',
            'student_number.regex'    => 'Student number must follow the format: YY-NNNNN (e.g. 23-71021).',
            'student_number.unique'   => 'This student number is already registered.',
        ]);

        $user = User::create([
            'name'           => $request->name,
            'student_number' => $request->student_number,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'is_approved'    => false,
            'is_admin'       => false,
        ]);

        event(new Registered($user));

        // Send welcome email
        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
            // Silently fail if email not configured
        }

        return redirect()->route('login')
            ->with('status', 'Registration successful! Please wait for an administrator to approve your account before logging in.');
    }
}