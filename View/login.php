<?php
require __DIR__ . "/../Model/login.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Olders Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <nav aria-label="Main navigation">
            <ul>
                <li><a href="login.php" class="active">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main class="auth-page">
        <section class="auth-card">
            <div class="auth-heading">
                <span class="eyebrow">Welcome back</span>
                <h1>User Login</h1>
            </div>
            <form id="loginForm" method="post" action="login.php" novalidate>
                <div class="form-group">
                    <label for="role">Select User Type</label>
                    <select id="role" name="role" required>
                        <option value="">-- Choose Role --</option>
                        <option value="admin"<?php echo selected("admin", $role); ?>>Admin</option>
                        <option value="doctor"<?php echo selected("doctor", $role); ?>>Doctor</option>
                        <option value="staff"<?php echo selected("staff", $role); ?>>Staff</option>
                        <option value="family"<?php echo selected("family", $role); ?>>Family Member</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter your email" autocomplete="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" autocomplete="current-password" required>
                </div>
                <div class="remember-me">
                    <label><input type="checkbox" name="remember" value="1"<?php echo $remember ? " checked" : ""; ?>> Remember my email and user type</label>
                </div>
                <p id="loginMessage" class="form-message error" role="alert" aria-live="polite"><?php echo htmlspecialchars($error); ?></p>
                <button type="submit" class="form-submit">Login</button>
            </form>

            <p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p>
        </section>
    </main>
</body>
</html>
