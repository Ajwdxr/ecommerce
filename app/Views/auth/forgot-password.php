<?php $pageTitle = 'Forgot Password - ' . APP_NAME; ?>
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo"><i data-feather="shopping-cart" width="48" height="48"></i></div>
                <h1 class="auth-title">Forgot Password?</h1>
                <p class="auth-subtitle">Enter your email to reset your password</p>
            </div>

            <form action="<?= url('forgot-password/submit') ?>" method="POST">
                <input type="hidden" name="_token" value="<?= csrfToken() ?>">

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input"
                        placeholder="you@example.com" required autofocus>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">
                    Send Reset Link
                </button>
            </form>

            <p class="auth-footer">
                Back to <a href="<?= url('login') ?>">Login</a>
            </p>
        </div>
    </div>
</div>