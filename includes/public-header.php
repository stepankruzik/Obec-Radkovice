<?php
require_once(__DIR__ . '/../app.php');

$pageTitle = $pageTitle ?? 'Radkovice u Budče';
$activePage = $activePage ?? 'home';
$bodyClass = $bodyClass ?? '';

$menuItems = array(
    array('key' => 'samosprava', 'label' => 'Samospráva', 'href' => 'samosprava'),
    array('key' => 'uredni-deska', 'label' => 'Úřední deska', 'href' => 'uredni-deska'),
    array('key' => 'historie', 'label' => 'Historie obce', 'href' => 'historie-obce'),
    array('key' => 'fotogalerie', 'label' => 'Fotogalerie', 'href' => 'fotogalerie'),
    array('key' => 'knihovna', 'label' => 'Knihovna', 'href' => 'knihovna'),
    array('key' => 'kontakty', 'label' => 'Kontakty', 'href' => 'kontakty'),
);

$mobileMenuItems = array(
    array(
        'key' => 'uredni-deska',
        'label' => 'Úřední deska',
        'href' => 'uredni-deska',
        'icon' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 17 4.5 7.5 8 6l3.5 9.5L8 17Zm4-1.5L8.5 6l3.5-1.5L15.5 14 12 15.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M7 20h10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
    ),
    array(
        'key' => 'samosprava',
        'label' => 'Samospráva',
        'href' => 'samosprava',
        'icon' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 10h16M6 20h12M8 10v7M12 10v7M16 10v7M12 4l8 4H4l8-4Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ),
    array(
        'key' => 'knihovna',
        'label' => 'Knihovna',
        'href' => 'knihovna',
        'icon' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 5.5h9a2.5 2.5 0 0 1 2.5 2.5v10.5H8.5A2.5 2.5 0 0 0 6 21V5.5Zm0 0A2.5 2.5 0 0 0 3.5 8v10.5A2.5 2.5 0 0 1 6 16h11.5" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 9h5M9 12h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
    ),
    array(
        'key' => 'historie',
        'label' => 'Historie obce',
        'href' => 'historie-obce',
        'icon' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3.5 12a8.5 8.5 0 1 0 2.5-6.01L3.5 8.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.5 4.5v4h4M12 7.5V12l3 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ),
    array(
        'key' => 'fotogalerie',
        'label' => 'Fotogalerie',
        'href' => 'fotogalerie',
        'icon' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2.5" stroke="currentColor" stroke-width="1.6"/><path d="m8 15 2.5-2.5L13 15l2-2 3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="10" r="1.4" fill="currentColor"/></svg>',
    ),
    array(
        'key' => 'kontakty',
        'label' => 'Kontakt',
        'href' => 'kontakty',
        'icon' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 20s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 13.2a2.2 2.2 0 1 0 0-4.4 2.2 2.2 0 0 0 0 4.4Z" stroke="currentColor" stroke-width="1.6"/></svg>',
    ),
);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo app_e($pageTitle); ?></title>
    <script>
        (function () {
            var savedTheme = localStorage.getItem('site-theme');
            var theme = savedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <link rel="icon" type="image/png" href="img/znak.png">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Source+Sans+3:wght@400;600;700&display=swap">
</head>
<body class="<?php echo app_e($bodyClass); ?>">
<?php
$village = array('samosprava' => array('Samospráva', 'Starosta a zastupitelstvo'), 'historie' => array('Historie obce', 'Minulost a domy'), 'knihovna' => array('Knihovna', 'Půjčování a akce'));
$hrefs = array('samosprava' => 'samosprava', 'historie' => 'historie-obce', 'knihovna' => 'knihovna');
$main = array('uredni-deska' => array('Úřední deska', 'uredni-deska'), 'fotogalerie' => array('Fotogalerie', 'fotogalerie'));
?>
    <div class="hd-strip"><div class="shell">
        <span>Úřední hodiny: středa 16:00–18:00</span>
        <span><a href="tel:+420770132011">770 132 011</a><a href="mailto:obec_radkovice@volny.cz">obec_radkovice@volny.cz</a></span>
    </div></div>
    <header class="hd">
        <div class="shell hd-bar">
            <a class="hd-brand" href="./"><img src="img/znak.png" alt="" width="44" height="44"><span><b>Radkovice</b><small>u Budče</small></span></a>
            <nav class="hd-nav" aria-label="Hlavní navigace">
                <a href="./" <?php if ($activePage === 'home') echo 'class="on"'; ?>>Domů</a>
                <details class="hd-drop" name="hd">
                    <summary class="<?php echo isset($village[$activePage]) ? 'on' : ''; ?>">Obec</summary>
                    <div>
                        <?php foreach ($village as $key => $item): ?>
                            <a href="<?php echo $hrefs[$key]; ?>"><b><?php echo $item[0]; ?></b><small><?php echo $item[1]; ?></small></a>
                        <?php endforeach; ?>
                    </div>
                </details>
                <?php foreach ($main as $key => $item): ?>
                    <a href="<?php echo $item[1]; ?>" <?php if ($activePage === $key) echo 'class="on"'; ?>><?php echo $item[0]; ?></a>
                <?php endforeach; ?>
            </nav>
            <div class="hd-actions">
                <button class="hd-icon" type="button" data-theme-toggle aria-label="Přepnout tmavý režim">◐</button>
                <a class="hd-cta" href="kontakty">Kontakt</a>
                <button class="hd-icon hd-burger" type="button" data-mobile-menu-toggle aria-label="Otevřít menu" aria-expanded="false" aria-controls="hd-drawer">☰</button>
            </div>
        </div>
    </header>
    <aside class="hd-drawer" id="hd-drawer" data-mobile-menu aria-hidden="true">
        <button class="hd-icon" type="button" data-mobile-menu-close aria-label="Zavřít menu">✕</button>
        <nav aria-label="Mobilní navigace">
            <a href="./">Domů</a>
            <?php foreach ($main as $item): ?><a href="<?php echo $item[1]; ?>"><?php echo $item[0]; ?></a><?php endforeach; ?>
            <?php foreach ($village as $key => $item): ?><a href="<?php echo $hrefs[$key]; ?>"><?php echo $item[0]; ?></a><?php endforeach; ?>
            <a href="kontakty">Kontakt</a>
        </nav>
        <p><a href="tel:+420770132011">770 132 011</a><br>Úřední hodiny: středa 16:00–18:00</p>
    </aside>
