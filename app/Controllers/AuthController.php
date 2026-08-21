<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Address;
use App\Models\User;
use App\Models\Zone;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect(role_home(Auth::role()));
        }
        $this->view('auth/login', ['title' => 'Sign in']);
    }

    public function login(): void
    {
        verify_csrf();
        $phone = trim((string)$this->input('phone'));
        $password = (string)$this->input('password');

        if (!Auth::attempt($phone, $password)) {
            flash('error', 'Invalid phone or password.');
            $this->redirect('/login');
        }

        flash('success', 'Welcome back to GreenLoop.');
        $next = $_SESSION['after_login'] ?? null;
        unset($_SESSION['after_login']);
        if (is_string($next) && str_starts_with($next, '/') && !str_starts_with($next, '//') && !str_contains($next, '\\')) {
            $this->redirect($next);
        }
        $this->redirect(role_home(Auth::role()));
    }

    public function registerForm(): void
    {
        $this->view('auth/register', [
            'title' => 'Create account',
            'zones' => (new Zone())->active(),
        ]);
    }

    public function register(): void
    {
        verify_csrf();
        $data = [
            'full_name' => trim((string)$this->input('full_name')),
            'phone' => trim((string)$this->input('phone')),
            'email' => trim((string)$this->input('email')),
            'password' => (string)$this->input('password'),
            'language' => $this->input('language', 'en'),
        ];

        if ($data['full_name'] === '' || $data['phone'] === '' || strlen($data['password']) < 6) {
            flash('error', 'Please fill in all required fields. Password must be at least 6 characters.');
            $this->redirect('/register');
        }

        $userModel = new User();
        if ($userModel->findByPhone($data['phone'])) {
            flash('error', 'Phone number already registered.');
            $this->redirect('/register');
        }

        $referral = trim((string)$this->input('referral_code'));
        if ($referral !== '') {
            $ref = $userModel->fetchByReferral($referral);
            if ($ref) {
                $data['referred_by_id'] = (int)$ref['id'];
            }
        }

        $userId = $userModel->createCustomer($data);
        (new Address())->createAddress([
            'user_id' => $userId,
            'line1' => trim((string)$this->input('line1')),
            'city' => trim((string)$this->input('city')),
            'state' => trim((string)$this->input('state', 'Tamil Nadu')),
            'pincode' => trim((string)$this->input('pincode')),
            'zone_id' => (int)$this->input('zone_id') ?: null,
        ]);

        $user = $userModel->find($userId);
        Auth::login($user);
        flash('success', 'Account created. Your house code is ready for pickups.');
        $this->redirect('/app');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'You have been signed out.');
        $this->redirect('/');
    }
}
