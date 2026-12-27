<?php
require_once('app.php');
app_require_admin();

$documentsCount = (int) (Db::querySingle("SELECT COUNT(*) FROM documents") ?? 0);
$publishedDocuments = (int) (Db::querySingle("SELECT COUNT(*) FROM documents WHERE status = 'published'") ?? 0);
$draftDocuments = (int) (Db::querySingle("SELECT COUNT(*) FROM documents WHERE status = 'draft'") ?? 0);
$galleryCount = (int) (Db::querySingle("SELECT COUNT(*) FROM gallery_albums") ?? 0);
$photoCount = (int) (Db::querySingle("SELECT COUNT(*) FROM gallery_photos") ?? 0);
$usersCount = (int) (Db::querySingle("SELECT COUNT(*) FROM users") ?? 0);
$visibleDocuments = (int) (Db::querySingle("SELECT COUNT(*) FROM documents WHERE is_visible = 1") ?? 0);
$latestDocuments = Db::queryAll("SELECT * FROM documents ORDER BY published_at DESC, id DESC LIMIT 5") ?: array();
$latestAlbums = Db::queryAll("SELECT * FROM gallery_albums ORDER BY updated_at DESC, id DESC LIMIT 3") ?: array();
$latestAlbum = Db::queryOne("SELECT * FROM gallery_albums ORDER BY updated_at DESC, id DESC LIMIT 1");

$pageTitle = 'Administrační panel';
$adminPageTitle = 'Administrační panel';
$adminPageDescription = 'Vítejte zpět, dnes je ' . date('j. n. Y');
$adminActiveNav = 'dashboard';
$adminActionLabel = '+ Přidat dokument';
$adminActionHref = 'admin-documents.php#editor';
require_once('includes/admin-header.php');
?>

<style>
    .dash { --card: #fff; --ink: #132017; --soft: #55645a; --edge: #d8e2da; display: grid; gap: 24px; color: var(--ink); }
    html[data-theme="dark"] .dash { --card: #17241b; --ink: #eef5ee; --soft: #aebdb2; --edge: #2f4235; }
    .dash h2 { margin: 0; font-size: 1.35rem; }
    .dash-box { background: var(--card); border: 1px solid var(--edge); border-radius: 20px; padding: 22px; min-width: 0; }
    .dash-quick { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; }
    .dash-quick a { padding: 18px 20px; border-radius: 16px; background: #12361f; color: #fff; font-weight: 700; }
    .dash-quick a:first-child { background: #8f0d14; }
    .dash-quick a:hover { filter: brightness(1.15); }
    .dash-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; }
    .dash-stats b { display: block; font-size: 2.6rem; line-height: 1.1; }
    .dash-stats span { color: var(--soft); }
    .dash-grid { display: grid; grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr); gap: 24px; align-items: start; }
    .dash-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 8px; }
    .dash a.dash-link { font-weight: 700; text-decoration: underline; text-underline-offset: 3px; }
    .dash-row { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; padding: 14px 0; border-top: 1px solid var(--edge); }
    .dash-row > div { flex: 1 1 240px; min-width: 0; overflow-wrap: anywhere; }
    .dash-row small { display: block; color: var(--soft); }
    .dash-tag { padding: 4px 12px; border-radius: 999px; font-size: .85rem; font-weight: 700; background: #dff1e3; color: #14532d; }
    .dash-tag.draft { background: #fbefc4; color: #6b4e00; }
    .dash-side { display: grid; gap: 24px; }
    .dash-cover { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 12px; margin-top: 12px; }
    @media (max-width: 1100px) { .dash-grid { grid-template-columns: 1fr; } }
</style>

<div class="dash">
    <nav class="dash-quick" aria-label="Rychlé akce">
        <a href="admin-documents.php#editor">+ Nový dokument</a>
        <a href="admin-gallery.php">Spravovat fotogalerii</a>
        <a href="admin-carousel.php">Upravit úvodní fotky</a>
        <a href="./" target="_blank" rel="noreferrer">Zobrazit web</a>
    </nav>

    <section class="dash-stats">
        <div class="dash-box"><b><?php echo $documentsCount; ?></b><span>dokumentů, z toho <?php echo $visibleDocuments; ?> viditelných</span></div>
        <div class="dash-box"><b><?php echo $draftDocuments; ?></b><span>konceptů k dokončení</span></div>
        <div class="dash-box"><b><?php echo $photoCount; ?></b><span>fotografií v albech (<?php echo $galleryCount; ?>)</span></div>
        <div class="dash-box"><b><?php echo $usersCount; ?></b><span>uživatelů s přístupem</span></div>
    </section>

    <div class="dash-grid">
        <section class="dash-box">
            <div class="dash-head"><h2>Poslední dokumenty</h2><a class="dash-link" href="admin-documents.php">Zobrazit vše</a></div>
            <?php if (!$latestDocuments): ?><p>Zatím tu nejsou žádné dokumenty.</p><?php endif; ?>
            <?php foreach ($latestDocuments as $document): $published = $document['status'] === 'published'; ?>
                <article class="dash-row">
                    <div>
                        <strong><?php echo app_e($document['title']); ?></strong>
                        <small><?php echo app_e($document['category']); ?>, <?php echo app_e(date('j. n. Y', strtotime($document['published_at'] ?: $document['created_at']))); ?></small>
                    </div>
                    <span class="dash-tag <?php echo $published ? '' : 'draft'; ?>"><?php echo $published ? 'Zveřejněno' : 'Koncept'; ?></span>
                    <a class="dash-link" href="admin-documents.php?edit=<?php echo (int) $document['id']; ?>">Upravit</a>
                    <a class="dash-link" href="document-open.php?id=<?php echo (int) $document['id']; ?>" target="_blank" rel="noreferrer">Otevřít</a>
                </article>
            <?php endforeach; ?>
        </section>

        <aside class="dash-side">
            <section class="dash-box">
                <h2>Poslední alba</h2>
                <?php foreach ($latestAlbums as $album): $albumCount = app_album_display_count($album); ?>
                    <div class="dash-row"><div><strong><?php echo app_e($album['title']); ?></strong><small><?php echo $albumCount . ' ' . app_photo_count_label($albumCount); ?></small></div></div>
                <?php endforeach; ?>
                <?php if ($latestAlbum && !empty($latestAlbum['cover_image'])): ?>
                    <img class="dash-cover" src="<?php echo app_e($latestAlbum['cover_image']); ?>" alt="<?php echo app_e($latestAlbum['title']); ?>">
                <?php endif; ?>
            </section>
        </aside>
    </div>
</div>

<?php require_once('includes/admin-footer.php'); ?>
