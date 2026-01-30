<?php

namespace App\Controllers;


use App\Models\User;
use App\Helpers\Auth;
use App\Helpers\Validator;

/**
 * Authentication Controller
 */
class AuthController extends Controller
{

    /**
     * Show login form
     */
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect(Auth::isAdmin() ? 'admin' : '');
        }
        $this->view('auth.login');
    }

    /**
     * Process login
     */
    public function login(): void
    {
        $this->validateCsrf();

        $validator = new Validator($_POST);
        $validator->required('email')->email('email')->required('password');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect('login');
        }

        $user = User::findByEmail($this->input('email'));

        if (!$user || !password_verify($this->input('password'), $user['password'])) {
            flash('error', 'Invalid email or password');
            redirect('login');
        }

        Auth::login($user);
        flash('success', 'Welcome back, ' . $user['name'] . '!');

        // Redirect to intended URL or default
        $intended = $_SESSION['intended_url'] ?? null;
        unset($_SESSION['intended_url']);

        if ($intended) {
            header('Location: ' . $intended);
            exit;
        }

        redirect($user['role'] === 'admin' ? 'admin' : '');
    }

    /**
     * Show registration form
     */
    public function registerForm(): void
    {
        if (Auth::check()) {
            redirect('');
        }
        $this->view('auth.register');
    }

    /**
     * Process registration
     */
    public function register(): void
    {
        $this->validateCsrf();

        $validator = new Validator($_POST);
        $validator
            ->required('name')->min('name', 2)->max('name', 100)
            ->required('email')->email('email')->unique('email', 'users', 'email')
            ->required('password')->min('password', 6)
            ->required('password_confirm')->matches('password_confirm', 'password', 'Passwords do not match');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            flash('old', $_POST);
            redirect('register');
        }

        $userId = User::create([
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'password' => $this->input('password'),
            'phone' => $this->input('phone')
        ]);

        // TODO: Send verification email

        flash('success', 'Registration successful! Please login.');
        redirect('login');
    }

    /**
     * Logout
     */
    public function logout(): void
    {
        Auth::logout();
        flash('success', 'You have been logged out');
        redirect('login');
    }

    /**
     * Show forgot password form
     */
    public function forgotPasswordForm(): void
    {
        $this->view('auth.forgot-password');
    }

    /**
     * Process forgot password
     */
    public function forgotPassword(): void
    {
        $this->validateCsrf();

        $validator = new Validator($_POST);
        $validator->required('email')->email('email');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect('forgot-password');
        }

        $token = User::createResetToken($this->input('email'));

        if ($token) {
            // TODO: Send reset email
            // $resetUrl = APP_URL . '/reset-password?token=' . $token;
        }

        // Always show success (security - don't reveal if email exists)
        flash('success', 'If the email exists, a password reset link has been sent.');
        redirect('login');
    }

    /**
     * Show reset password form
     */
    public function resetPasswordForm(): void
    {
        $token = $this->query('token');
        if (!$token) {
            flash('error', 'Invalid reset link');
            redirect('login');
        }
        $this->view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Process reset password
     */
    public function resetPassword(): void
    {
        $this->validateCsrf();

        $validator = new Validator($_POST);
        $validator
            ->required('token')
            ->required('password')->min('password', 6)
            ->required('password_confirm')->matches('password_confirm', 'password', 'Passwords do not match');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect('reset-password?token=' . $this->input('token'));
        }

        if (User::resetPassword($this->input('token'), $this->input('password'))) {
            flash('success', 'Password has been reset. Please login.');
        } else {
            flash('error', 'Invalid or expired reset link');
        }

        redirect('login');
    }

    /**
     * Verify email
     */
    public function verifyEmail(): void
    {
        $token = $this->query('token');

        if ($token && User::verifyEmail($token)) {
            flash('success', 'Email verified successfully!');
        } else {
            flash('error', 'Invalid verification link');
        }

        redirect('login');
    }
}
