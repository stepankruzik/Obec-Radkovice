<?php
require_once('app.php');

if (!empty($_SESSION['user_id'])) {
    app_redirect('admin');
}

$errorMessage = '';

if (isset($_POST['login'])) {
    $username = app_post('username');
    $password = $_POST['password'] ?? '';

    $user = Db::queryOne("SELECT * FROM users WHERE username = ? OR name = ?", $username, $username);

    if ($user && (int) ($user['is_active'] ?? 1) === 1 && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        Db::query("UPDATE users SET last_login = ?, updated_at = ? WHERE id = ?", app_now(), app_now(), (int) $user['id']);
        app_redirect('admin');
    }

    $errorMessage = 'Neplatné uživatelské jméno nebo heslo.';
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Přihlášení do správy webu</title>
    <script>
        (function () {
            var savedTheme = localStorage.getItem('site-theme');
            var theme = savedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <link rel="icon" type="image/png" href="img/znak.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,800&family=Source+Sans+3:wght@400;600;700&display=swap">
    <style>
        :root { --bg: #eef3ee; --card: #fff; --text: #132017; --muted: #55645a; --line: #cfdbd1; }
        html[data-theme="dark"] { --bg: #0d1710; --card: #17241b; --text: #eef5ee; --muted: #aebdb2; --line: #33473a; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px; background: var(--bg); color: var(--text); font: 1.05rem/1.5 "Source Sans 3", "Segoe UI", sans-serif; }
        main { width: min(100%, 420px); background: var(--card); border-radius: 24px; overflow: hidden; box-shadow: 0 24px 60px rgba(10, 40, 20, .16); }
        header { padding: 32px; text-align: center; background: #12361f; color: #fff; border-bottom: 6px solid #d7b33f; }
        header img { width: 64px; height: 64px; object-fit: contain; }
        h1 { margin: 12px 0 0; font: 800 1.8rem/1.15 "Bricolage Grotesque", sans-serif; }
        header p { margin: 4px 0 0; color: #cfe3d4; }
        form { display: grid; gap: 8px; padding: 28px 32px 8px; }
        label { font-weight: 700; margin-top: 8px; }
        input { width: 100%; min-height: 48px; padding: 0 14px; font: inherit; color: inherit; background: transparent; border: 1px solid var(--line); border-radius: 12px; }
        .show { display: flex; align-items: center; gap: 8px; font-weight: 400; color: var(--muted); }
        .show input { width: 18px; min-height: 18px; }
        button { min-height: 50px; border: 0; border-radius: 999px; cursor: pointer; font: 700 1.05rem "Source Sans 3", sans-serif; }
        .send { margin-top: 12px; background: #8f0d14; color: #fff; }
        .alert { margin: 20px 32px 0; padding: 12px 14px; border-radius: 12px; background: #fde8e8; color: #8f0d14; font-weight: 600; }
        details { padding: 8px 32px; color: var(--muted); }
        summary { cursor: pointer; }
        footer { display: flex; justify-content: space-between; align-items: center; padding: 16px 32px 24px; }
        a { color: inherit; font-weight: 700; }
        footer button { min-height: 40px; padding: 0 14px; background: transparent; color: inherit; border: 1px solid var(--line); }
        :focus-visible { outline: 3px solid #d7b33f; outline-offset: 2px; }
    </style>
</head>
<body>
    <main>
        <header>
            <img src="img/znak.png" alt="Znak obce">
            <h1>Správa webu</h1>
            <p>Obec Radkovice u Budče</p>
        </header>

        <?php if ($errorMessage !== ''): ?>
            <div class="alert" role="alert"><?php echo app_e($errorMessage); ?></div>
        <?php endif; ?>

        <form method="post" action="login">
            <label for="username">Uživatelské jméno</label>
            <input type="text" id="username" name="username" autocomplete="username" value="<?php echo app_e($_POST['username'] ?? ''); ?>" required>
            <label for="password">Heslo</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
            <label class="show"><input type="checkbox" onchange="document.getElementById('password').type = this.checked ? 'text' : 'password'"> Zobrazit heslo</label>
            <button class="send" type="submit" name="login">Přihlásit se</button>
        </form>

        <details>
            <summary>Zapomněli jste heslo?</summary>
            <p>Obraťte se na správce webu, který vám nastaví nové.</p>
        </details>

        <footer>
            <a href="./">← Zpět na web</a>
            <button type="button" data-theme-toggle aria-label="Přepnout tmavý režim">◐</button>
        </footer>
    </main>
    <script src="assets/js/theme.js" defer></script>
</body>
</html>
