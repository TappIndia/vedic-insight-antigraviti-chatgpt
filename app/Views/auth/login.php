<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | VedicInsight</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff8ed, #f4e5cc);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 18px;
            padding: 38px;
            box-shadow: 0 12px 40px rgba(80, 50, 20, 0.12);
        }

        .brand {
            color: #9a5b16;
            font-size: 30px;
            font-weight: 700;
        }

        .brand-subtitle {
            color: #777;
            font-size: 13px;
            letter-spacing: 1px;
        }

        .form-control {
            min-height: 48px;
        }

        .btn-login {
            background: #9a5b16;
            color: #fff;
            min-height: 48px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #78440f;
            color: #fff;
        }

        .form-label {
            font-weight: 600;
            color: #444;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="brand">VedicInsight</div>
        <div class="brand-subtitle">VEDIC WISDOM. PERSONAL GUIDANCE.</div>
        <h5 class="mt-4 mb-1">Welcome Back</h5>
        <p class="text-muted small">Sign in to your account</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                value="<?= esc(old('email') ?? '') ?>"
                placeholder="Enter your email"
                autocomplete="username"
                required
                autofocus
            >
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>

            <div class="input-group">
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    id="togglePassword"
                >
                    Show
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Sign In
        </button>
    </form>

    <div class="text-center mt-4">
        <small class="text-muted">
            &copy; <?= date('Y') ?> VedicInsight. All rights reserved.
        </small>
    </div>

</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');

        if (password.type === 'password') {
            password.type = 'text';
            this.textContent = 'Hide';
        } else {
            password.type = 'password';
            this.textContent = 'Show';
        }
    });
</script>

</body>
</html>