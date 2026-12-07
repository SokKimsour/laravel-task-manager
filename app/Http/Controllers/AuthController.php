<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the registration form to the user.
     * 
     * Handles: GET /register
     * Returns: The Blade view located at resources/views/auth/register.blade.php
     */
    public function showRegister(Request $request)
    {
        return view('auth.register');
    }

    /**
     * Handle the registration form submission.
     * 
     * Handles: POST /register
     */
    public function register(Request $request)
    {

        // 1. VALIDATION
        // Check incoming form data. If any rule fails, Laravel automatically redirects
        // back to the form and puts error messages into $errors in Blade.
        $validated = $request->validate([
            // 'required' = cannot be blank | 'string' = must be text | 'max:255' = max 255 chars
            'name' => ['required', 'string', 'max:255'],

            // 'email' = valid email format | 'unique:users,email' = checks table 'users', column 'email' to prevent duplicates
            'email' => ['required', 'email', 'unique:users,email'],

            // 'min:8' = minimum 8 chars | 'confirmed' = automatically checks that the form has a matching 'password_confirmation' field
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 2. CREATE USER
        // Save the new user record into the 'users' database table.
        // Hash::make() encrypts the plain-text password using Bcrypt so it is never stored plainly.
        $User = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // 3. LOG IN USER
        // Immediately authenticate the newly registered user into the application.
        Auth::login($User);

        // 4. PREVENT SESSION FIXATION
        // Regenerates the session ID to protect against session fixation security attacks.
        $request->session()->regenerate();

        // 5. REDIRECT
        // Send the user to the tasks listing page after a successful registration.
        return redirect()->route('tasks.index');
    }

    /**
     * Show the login form to the user.
     * 
     * Handles: GET /login
     * Returns: The Blade view located at resources/views/auth/login.blade.php
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle the login form submission.
     * 
     * Handles: POST /login
     */
    public function login(Request $request)
    {
        // 1. VALIDATION
        // Ensure both email and password were provided and email has valid format.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. ATTEMPT AUTHENTICATION
        // Auth::attempt() does several things automatically:
        //  - Finds the user by email in the database.
        //  - Verifies the plain password against the hashed password in the database.
        //  - If match: logs the user in and returns true.
        //  - If no match: returns false.
        if (Auth::attempt($credentials)) {
            // Regenerate session ID for security upon successful login.
            $request->session()->regenerate();

            // redirect()->intended(...) sends the user to the URL they originally tried to visit
            // before being redirected to login by an auth middleware. Defaults to tasks.index.
            return redirect()->intended(route('tasks.index'));
        }

        // 3. AUTHENTICATION FAILED
        // back() returns the user back to the login page.
        // withErrors() attaches an error message to the 'email' field in Blade ($errors).
        // onlyInput('email') preserves the typed email in the input field (old('email'))
        // so the user does not have to retype it (passwords are excluded for security).
        return back()
            ->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])
            ->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     * 
     * Handles: POST /logout
     */
    public function logout(Request $request)
    {
        // 1. Clear authentication information from the user's session
        Auth::logout();

        // 2. Invalidate the current session and wipe all session data
        $request->session()->invalidate();

        // 3. Regenerate the CSRF token to prevent Cross-Site Request Forgery attacks
        $request->session()->regenerateToken();

        // 4. Redirect the logged-out user back to the login page
        return redirect()->route('login');
    }
}
