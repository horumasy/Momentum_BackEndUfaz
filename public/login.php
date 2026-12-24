<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (current_user_id() && !is_demo_user()) {
    redirect('index.php');
}

if (is_demo_user()) {
    unset(
        $_SESSION['user_id'],
        $_SESSION['username'],
        $_SESSION['demo_mode']
    );
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#26352c">

    <title>Welcome · Momentum</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="auth-page">

    <div class="auth-top">
        <a class="brand auth-brand" href="login.php">
            <span class="brand-mark">
                <svg viewBox="0 0 24 24">
                    <path d="m4.8 12.5 4.5 4.4L19.5 6.8"/>
                </svg>
            </span>

            <span class="brand-word">
                momentum<span class="brand-dot">.</span>
            </span>
        </a>
    </div>

    <main class="auth-layout">

        <section class="auth-visual">
            <div
                class="auth-photo"
                role="img"
                aria-label="Nature background"
            ></div>

            <div class="auth-visual-shade"></div>

            <div class="auth-visual-copy auth-motivation">
                <h1 class="auth-main-message">Be proud of<br><em>your progress.</em></h1>
            </div>
        </section>

        <section class="auth-form-side">
            <div class="auth-form-wrap">

                <span class="eyebrow">WELCOME BACK</span>

                <h2>Good to see you.</h2>

                <p class="auth-subtitle">
                    Log in and pick up where you left off.
                </p>

                <?php if ($m = flash('error')): ?>
                    <div class="alert error">
                        <?= e($m) ?>
                    </div>
                <?php endif; ?>

                <?php if ($m = flash('success')): ?>
                    <div class="alert success">
                        <?= e($m) ?>
                    </div>
                <?php endif; ?>

                <form
                    method="post"
                    action="login-process.php"
                    class="auth-form"
                >
                    <?= csrf_field() ?>

                    <label for="email">Email address</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        required
                        autocomplete="email"
                    >

                    <label for="password">Password</label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        class="button button-primary auth-submit"
                        type="submit"
                    >
                        Log in
                        <span>→</span>
                    </button>
                </form>

                <p class="auth-switch">
                    New to Momentum?
                    <a href="register.php">Create an account</a>
                </p>

                <div class="auth-or">
                    <span></span>
                    OR
                    <span></span>
                </div>

                <form method="post" action="sample-login.php">
                    <?= csrf_field() ?>

                    <button class="sample-button" type="submit">
                        <span class="sample-eye">◉</span>

                        <span>
                            <b>Explore the sample workspace</b>
                            <small>
                                Preview example tasks without registering
                            </small>
                        </span>

                        <span class="sample-arrow">→</span>
                    </button>
                </form>

                <p class="auth-privacy">
                    Sample mode is read-only.
                    Your own tasks stay private to your account.
                </p>

            </div>
        </section>

    </main>

    <footer class="auth-page-footer">
        <span>momentum.</span>
        <span>Make every day count.</span>
    </footer>

</body>
</html>
