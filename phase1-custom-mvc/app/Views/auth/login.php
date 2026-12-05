<div class="card auth-card">
    <h1>Sign In</h1>
    <p class="muted">Log in to add, edit, or delete books in the library catalog.</p>

    <form action="<?= e(url('login')) ?>" method="POST" class="form">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary">Sign In</button>
    </form>

    <div class="demo-credentials">
        <strong>Demo Accounts:</strong><br>
        Admin: <code>admin@library.test</code> / <code>password</code><br>
        User: <code>user@library.test</code> / <code>password</code>
    </div>
</div>
