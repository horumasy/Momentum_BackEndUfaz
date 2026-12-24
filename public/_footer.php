<?php if (!empty($_SESSION['show_welcome'])): unset($_SESSION['show_welcome']); ?>
    <aside
        class="welcome-toast"
        id="welcomeToast"
        role="status"
        aria-live="polite"
        aria-labelledby="welcomeTitle"
    >
        <button
            class="modal-close"
            type="button"
            aria-label="Close notification"
            onclick="document.getElementById('welcomeToast').remove()"
        >
            ×
        </button>

        <div class="welcome-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m4.8 12.5 4.5 4.4L19.5 6.8" />
            </svg>
        </div>

        <span class="eyebrow">A LITTLE MOMENTUM GOES A LONG WAY</span>
        <h2 id="welcomeTitle">Welcome to your space.</h2>

        <p>
            Momentum helps you turn plans into progress. Create tasks,
            organise your priorities, keep track of deadlines and see
            how consistently you show up for yourself.
        </p>

        <div class="welcome-modal-streak">
            <span>🔥</span>
            <div>
                <b>Build your daily streak</b>
                <small>
                    Complete at least one task every day.
                    One small win is enough to keep your streak alive.
                </small>
            </div>
        </div>

        <?php if (is_demo_user()): ?>
            <a class="button button-primary welcome-cta" href="register.php">
                Create your own account
            </a>
        <?php else: ?>
            <a class="button button-primary welcome-cta" href="task-form.php">
                Let’s create your first task
            </a>
        <?php endif; ?>

        <button
            class="text-button"
            type="button"
            onclick="document.getElementById('welcomeToast').remove()"
        >
            I’ll explore first
        </button>
    </aside>
<?php endif; ?>

</div>

<footer class="site-footer">
    <div class="footer-brand">
        <span class="footer-check">✓</span>
        <b>momentum<span>.</span></b>
    </div>

    <div class="footer-credit">
        Narmina Rzayeva · UFAZ · 2026 · Backend Course
    </div>

    <a class="footer-github" href="#" aria-label="GitHub link to be added">
        GitHub
    </a>
</footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
