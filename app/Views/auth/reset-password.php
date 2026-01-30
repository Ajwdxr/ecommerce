<?php $pageTitle = 'Reset Password - ' . APP_NAME; ?>
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo"><i data-feather="key" width="48" height="48"></i></div>
                <h1 class="auth-title">Reset Password</h1>
                <p class="auth-subtitle">Enter your new password</p>
            </div>

            <form action="<?= url('reset-password/submit') ?>" method="POST">
                <input type="hidden" name="_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="token" value="<?= e($token ?? '') ?>">

                <div class="form-group">
                    <label class="form-label" for="password">New Password</label>
                    <input type="password" id="password" name="password" class="form-input"
                        placeholder="Minimum 6 characters" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirm">Confirm Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" class="form-input"
                        placeholder="Confirm your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">
                    Reset Password
                </button>
            </form>

            <p class="auth-footer">
                <a href="<?= url('login') ?>">Back to Login</a>
            </p>
        </div>
    </div>
</div>