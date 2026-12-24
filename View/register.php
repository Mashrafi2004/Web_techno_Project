<?php
require __DIR__ . "/../Model/register.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Olders Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <nav aria-label="Main navigation">
            <ul>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="active">Register</a></li>
            </ul>
        </nav>
    </header>

    <main class="auth-page">
        <section class="auth-card">
            <div class="auth-heading">
                <span class="eyebrow">Join the Family</span>
                <h1>Create an Account</h1>
            </div>
            <form id="registerForm" method="post" action="register.php" novalidate>
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($name); ?>" placeholder="Enter your full name" minlength="2" required>
                </div>
                <div class="form-group">
                    <label for="reg-role">Register As</label>
                    <select id="reg-role" name="role" required>
                        <option value="">-- Choose Role --</option>
                        <option value="family"<?php echo selected("family", $role); ?>>Family Member</option>
                        <option value="staff"<?php echo selected("staff", $role); ?>>Staff</option>
                        <option value="doctor"<?php echo selected("doctor", $role); ?>>Doctor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="reg-email">Email Address</label>
                    <input type="email" id="reg-email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter email" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="reg-password">Password</label>
                    <input type="password" id="reg-password" name="password" placeholder="Create at least 6 characters" minlength="6" autocomplete="new-password" required>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirmPassword" placeholder="Enter the password again" minlength="6" autocomplete="new-password" required>
                </div>
                <?php if ($success !== "") { ?>
                <p id="registerMessage" class="form-message success" role="alert" aria-live="polite"><?php echo htmlspecialchars($success); ?></p>
                <?php } else { ?>
                <p id="registerMessage" class="form-message error" role="alert" aria-live="polite"><?php echo htmlspecialchars($error); ?></p>
                <?php } ?>
                <button type="submit" class="form-submit">Create Account</button>
            </form>
            <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
        </section>
    </main>
</body>
</html>
