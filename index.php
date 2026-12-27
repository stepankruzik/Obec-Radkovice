<?php
require_once('app.php');

$latestDocuments = Db::queryAll("SELECT * FROM documents WHERE is_visible = 1 ORDER BY published_at DESC, id DESC LIMIT 4") ?: array();
$galleryAlbums = Db::queryAll("SELECT * FROM gallery_albums WHERE is_visible = 1 ORDER BY updated_at DESC, id DESC LIMIT 3") ?: array();
$weather = app_fetch_weather();
$heroSlides = app_home_hero_slides();

$pageTitle = 'Radkovice u Budče';
$activePage = 'home';
require_once('includes/public-header.php');

$quickLinks = array(
    'uredni-deska.php' => array('Úřední deska', 'Oznámení, vyhlášky a dokumenty'),
    'fotogalerie.php' => array('Fotogalerie', 'Akce a okolní krajina'),
    'historie-obce.php' => array('Historie obce', 'Jak se obec proměňovala'),
    'kontakty.php' => array('Kontakty', 'Starosta, úřad a úřední hodiny'),
);
?>

<section class="hero v2-hero">
    <div class="hero-carousel" data-carousel>
        <?php foreach ($heroSlides as $index => $slide): ?>
            <article class="hero-slide <?php echo $index === 0 ? 'is-active' : ''; ?>" data-carousel-slide
                data-carousel-title="<?php echo app_e($slide['title']); ?>"
                data-carousel-text="<?php echo app_e($slide['text']); ?>"
                style="background-image: url('<?php echo app_e($slide['image']); ?>');">
                <div class="hero-slide-overlay"></div>
                <div class="shell hero-content">
                    <h1><?php echo app_e($slide['title']); ?></h1>
                    <p><?php echo app_e($slide['text']); ?></p>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if (count($heroSlides) > 1): ?>
            <button class="hero-carousel-control hero-carousel-prev" type="button" data-carousel-prev aria-label="Předchozí snímek">‹</button>
            <button class="hero-carousel-control hero-carousel-next" type="button" data-carousel-next aria-label="Další snímek">›</button>
            <div class="hero-carousel-dots">
                <?php foreach ($heroSlides as $index => $slide): ?>
                    <button class="hero-carousel-dot <?php echo $index === 0 ? 'is-active' : ''; ?>" type="button" data-carousel-dot data-carousel-index="<?php echo (int) $index; ?>" aria-label="Snímek <?php echo (int) ($index + 1); ?>"></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<main class="shell v2">
    <form class="search-panel v2-search" action="search.php" method="get" role="search">
        <input type="search" name="q" placeholder="Co hledáte?" aria-label="Hledat na webu" required>
        <button class="button" type="submit">Hledat</button>
    </form>

    <nav class="v2-links" aria-label="Rychlé odkazy">
        <?php foreach ($quickLinks as $url => $link): ?>
            <a href="<?php echo $url; ?>"><strong><?php echo $link[0]; ?></strong><span><?php echo $link[1]; ?></span></a>
        <?php endforeach; ?>
    </nav>

    <div class="v2-grid">
        <section class="v2-docs">
            <div class="v2-head"><h2>Úřední deska</h2><a href="uredni-deska.php">Všechny dokumenty</a></div>
            <?php if (!$latestDocuments): ?><p>Zatím tu nejsou žádné dokumenty.</p><?php endif; ?>
            <?php foreach ($latestDocuments as $document): $time = strtotime($document['published_at'] ?: $document['created_at']); ?>
                <article class="v2-doc">
                    <time datetime="<?php echo date('Y-m-d', $time); ?>"><b><?php echo date('j. n.', $time); ?></b><?php echo date('Y', $time); ?></time>
                    <div>
                        <h3><a href="document-open.php?id=<?php echo (int) $document['id']; ?>" target="_blank" rel="noreferrer"><?php echo app_e($document['title']); ?></a></h3>
                        <small><?php echo app_e($document['category']); ?>, <?php echo app_e($document['file_type']); ?>, <?php echo app_e($document['file_size']); ?></small>
                    </div>
                    <a class="v2-download" href="document-download.php?id=<?php echo (int) $document['id']; ?>">Stáhnout</a>
                </article>
            <?php endforeach; ?>
        </section>

        <aside class="v2-side">
            <section class="v2-contact">
                <h2>Obecní úřad</h2>
                <p>Radkovice u Budče 14<br>380 01 Dačice</p>
                <p><strong>Úřední hodiny</strong><br>středa 16:00–18:00</p>
                <p><a href="tel:+420770132011">770 132 011</a><br><a href="mailto:obec_radkovice@volny.cz">obec_radkovice@volny.cz</a></p>
                <a class="v2-mail" href="mailto:obec_radkovice@volny.cz">Napsat e-mail</a>
            </section>

            <section class="v2-weather">
                <h2>Počasí u nás</h2>
                <?php if ($weather['ok'] && !empty($weather['current'])): ?>
                    <?php foreach (array('current', 'tomorrow') as $key): if (empty($weather[$key])) continue; $day = $weather[$key]; ?>
                        <div class="v2-day">
                            <div><strong><?php echo app_e($day['label']); ?></strong><br><?php echo app_e($day['description']); ?></div>
                            <div class="v2-temp"><b><?php echo app_e((string) $day['temp']); ?> °C</b><br>v noci <?php echo app_e((string) $day['night_temp']); ?> °C</div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p><?php echo app_e($weather['error'] ?? 'Počasí se nepodařilo načíst.'); ?></p>
                <?php endif; ?>
                <small>Zdroj: OpenWeatherMap</small>
            </section>
        </aside>
    </div>

    <?php if ($galleryAlbums): ?>
        <section class="v2-section">
            <div class="v2-head"><h2>Ze života obce</h2><a href="fotogalerie.php">Celá fotogalerie</a></div>
            <div class="v2-gallery">
                <?php foreach ($galleryAlbums as $album): ?>
                    <a href="album.php?id=<?php echo (int) $album['id']; ?>">
                        <img src="<?php echo app_e($album['cover_image']); ?>" alt="" loading="lazy">
                        <span><?php echo app_e($album['title']); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="mayor-card v2-mayor">
        <div class="mayor-portrait" aria-hidden="true"></div>
        <div>
            <h3>Slovo starosty</h3>
            <p>„Vítejte na našich modernizovaných stránkách. Naším cílem je být vám blíž, informovat vás o všem důležitém a společně tvořit lepší místo pro život v Radkovicích.“</p>
            <div class="mayor-signature">Martin Kessner</div>
            <div>Starosta obce Radkovice u Budče</div>
        </div>
    </section>
</main>

<?php require_once('includes/public-footer.php'); ?>
