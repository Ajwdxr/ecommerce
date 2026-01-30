<?php $pageTitle = 'Create Account - ' . APP_NAME; ?>
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo"><i data-feather="shopping-cart" width="48" height="48"></i></div>
                <h1 class="auth-title">Create Account</h1>
                <p class="auth-subtitle">Join us today and start shopping</p>
            </div>

            <form action="<?= url('register/submit') ?>" method="POST">
                <input type="hidden" name="_token" value="<?= csrfToken() ?>">

                <div class="form-group">
                    <label class="form-label" for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-input"
                        placeholder="Enter your full name" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input"
                        placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-input"
                        placeholder="Create a password" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input"
                        placeholder="Confirm your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">
                    Register
                </button>
            </form>

            <p class="auth-footer">
                Already have an account? <a href="<?= url('login') ?>">Login instead</a>
            </p>
        </div>
    </div>
</div>