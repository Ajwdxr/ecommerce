<?php $pageTitle = 'Login - ' . APP_NAME; ?>
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo"><i data-feather="shopping-cart" width="48" height="48"></i></div>
                <h1 class="auth-title">Welcome Back</h1>
                <p class="auth-subtitle">Login to your account</p>
            </div>

            <form action="<?= url('login/submit') ?>" method="POST">
                <input type="hidden" name="_token" value="<?= csrfToken() ?>">

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input"
                        placeholder="you@example.com" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-input"
                        placeholder="Enter your password" required>
                </div>

                <div class="d-flex justify-between items-center mb-6">
                    <label class="d-flex items-center gap-2">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="<?= url('forgot-password') ?>">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">
                    Login
                </button>
            </form>

            <p class="auth-footer">
                Don't have an account? <a href="<?= url('register') ?>">Create one</a>
            </p>
        </div>
    </div>
</div>