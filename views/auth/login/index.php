<?php $method = $_SERVER["REQUEST_METHOD"]; $title = "Login"; require __DIR__ . "/../../layouts/header.php"; ?>
<section class="auth-shell">
    <div class="auth-intro">
        <span class="eyebrow">Welcome to campus lost &amp; found</span>
        <h1>Every lost item deserves a way home.</h1>
        <p>Sign in to report an item, submit a claim, verify ownership or manage the campus lost-and-found desk.</p>
        <div class="auth-points"><span>&#10003; Report lost and found items</span><span>&#10003; Track claims and verification</span><span>&#10003; Manage secure handovers</span></div>
    </div>
    <section class="auth-card">
        <span class="eyebrow">Account access</span>
        <h2>Sign in</h2>
        <p class="muted-copy">Enter your registered account details to continue.</p>
        <?php if (isset($_GET["registered"])): ?><div class="notice notice-success">Registration successful. You can now sign in.</div><?php endif; ?>
        <?php if ($error !== ""): ?><div class="notice notice-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" action="index.php?page=login" class="form-grid one-column">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
            <label>Account Role<select name="role" required><option value="">Select your role</option><?php foreach (["Student", "Faculty", "Officer", "Verifier", "Admin"] as $role): ?><option value="<?= $role ?>" <?= ($_POST["role"] ?? "") === $role ? "selected" : "" ?>><?= $role ?></option><?php endforeach; ?></select></label>
            <label>Email Address<input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="name@example.com" autocomplete="username" required></label>
            <label>Password<input type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required></label>
            <label class="check-row"><input type="checkbox" name="remember" value="1"> Remember my email on this device</label>
            <button class="auth-submit" type="submit">Sign In</button>
        </form>
        <p class="auth-switch">Don't have an account? <a href="index.php?page=register">Create an account</a></p>
        <div class="demo-note"><strong>Admin demo account</strong><span>admin@campus.edu</span><span>Password: admin123</span></div>
    </section>
</section>
<?php require __DIR__ . "/../../layouts/footer.php"; ?>
