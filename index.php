<?php
session_start();
include 'connection.php';

$error = '';
$username = '';

if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, username, password, utype FROM `user` WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && $password === $user['password']) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['utype'] = $user['utype'];
            header('Location: home.php');
            exit;
        }

        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | BandaiHobby</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <style>
        :root {
            --navy: #102a43;
            --blue: #1769aa;
            --blue-dark: #0d4c82;
            --pale-blue: #edf5fc;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f4f8fc;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--navy);
        }

        .login-shell {
            min-height: 100vh;
        }

        .brand-panel {
            background:
                radial-gradient(circle at 20% 20%, rgba(96, 165, 250, .22), transparent 25%),
                linear-gradient(145deg, #0d3b66 0%, #1769aa 100%);
            color: #fff;
            min-height: 100vh;
        }

        .brand-content {
            max-width: 470px;
        }

        .brand-logo {
            width: 74px;
            height: 74px;
            border: 1px solid rgba(255, 255, 255, .55);
            border-radius: 50%;
            background: #fff;
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-divider {
            width: 48px;
            height: 4px;
            border-radius: 999px;
            background: #79b9ed;
        }

        .login-panel {
            background: #f9fbfd;
        }

        .login-card {
            width: min(100%, 430px);
        }

        .login-title {
            color: var(--navy);
            font-size: clamp(2rem, 4vw, 2.75rem);
            font-weight: 700;
        }

        .form-label {
            color: #34546f;
            font-size: .9rem;
            font-weight: 700;
        }

        .input-group-text,
        .form-control {
            border-color: #d7e3ef;
            min-height: 50px;
        }

        .input-group-text {
            background: #fff;
            color: #7a94aa;
            border-right: 0;
            border-radius: 10px 0 0 10px;
        }

        .form-control {
            border-left: 0;
            border-radius: 0 10px 10px 0;
            color: var(--navy);
        }

        .form-control:focus {
            border-color: #9bbdde;
            box-shadow: 0 0 0 .25rem rgba(23, 105, 170, .1);
        }

        .password-toggle {
            border: 0;
            background: #fff;
            color: #7a94aa;
            border-radius: 0 10px 10px 0;
            border: 1px solid #d7e3ef;
            border-left: 0;
        }

        .password-input {
            border-right: 0;
            border-radius: 0;
        }

        .login-button {
            min-height: 52px;
            border: 0;
            border-radius: 10px;
            background: var(--blue);
            box-shadow: 0 10px 22px rgba(23, 105, 170, .18);
            font-weight: 700;
        }

        .login-button:hover {
            background: var(--blue-dark);
        }

        .form-check-input:checked {
            background-color: var(--blue);
            border-color: var(--blue);
        }

        .alert {
            border: 0;
            border-radius: 10px;
        }

        @media (max-width: 767.98px) {
            .brand-panel {
                min-height: 220px;
            }

            .brand-content {
                max-width: none;
            }

            .brand-description {
                display: none;
            }

            .brand-logo {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>
<body>
    <main class="container-fluid login-shell">
        <div class="row g-0 min-vh-100">
            <section class="col-md-6 brand-panel d-flex align-items-center justify-content-center p-4 p-lg-5">
                <div class="brand-content">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="brand-logo">
                            <?php if (is_file(__DIR__ . '/img/logo1.png')) { ?>
                                <img src="img/logo1.png" alt="BandaiHobby logo">
                            <?php } else { ?>
                                <i class="fa-solid fa-cube fs-3 text-primary"></i>
                            <?php } ?>
                        </div>
                        <div>
                            <h1 class="h3 mb-0 fw-bold">BandaiHobby</h1>
                            <div class="small opacity-75">Hobby Store Management</div>
                        </div>
                    </div>
                    <div class="brand-divider mb-4"></div>
                    <h2 class="display-6 fw-semibold mb-3 brand-description">Welcome back</h2>
                    <p class="lead opacity-75 mb-0 brand-description">
                        Manage your users, products, and inventory from one place.
                    </p>
                </div>
            </section>

            <section class="col-md-6 login-panel d-flex align-items-center justify-content-center p-4 p-lg-5">
                <div class="login-card">
                    <p class="text-uppercase text-primary fw-bold small mb-2">Secure access</p>
                    <h2 class="login-title mb-2">Sign in</h2>
                    <p class="text-secondary mb-4">Enter your account details to continue.</p>

                    <?php if ($error !== '') { ?>
                        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2" aria-hidden="true"></i>
                            <span><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    <?php } ?>

                    <form method="post" action="index.php" autocomplete="on">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                <input type="text" class="form-control" id="username" name="username"
                                    placeholder="Enter your username" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
                                    autocomplete="username" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" class="form-control password-input" id="password" name="password"
                                    placeholder="Enter your password" autocomplete="current-password" required>
                                <button type="button" class="password-toggle px-3" id="passwordToggle"
                                    aria-label="Show password" aria-controls="password">
                                    <i class="fa-solid fa-eye" id="passwordIcon" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label small text-secondary" for="remember">Remember me</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary login-button w-100">
                            Sign in
                            <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </main>

    <script>
        const password = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordIcon = document.getElementById('passwordIcon');

        passwordToggle.addEventListener('click', function () {
            const isHidden = password.type === 'password';
            password.type = isHidden ? 'text' : 'password';
            passwordIcon.className = isHidden ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            passwordToggle.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    </script>
</body>
</html>