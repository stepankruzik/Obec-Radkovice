<?php
$pageTitle = 'Samospráva | Radkovice u Budče';
$activePage = 'samosprava';
$bodyClass = 'subpage-body';
$councilMembers = array(
    'Antonín Blažek',
    'Jan Toman',
    'Petra Havlíčková',
    'Vladislav Kopeček',
    'David Rosický',
);
require_once('includes/public-header.php');
?>
<style>
    .sam { max-width: 880px; padding-bottom: 64px; }
    .sam-card { display: grid; grid-template-columns: 160px minmax(0, 1fr); gap: 28px; align-items: center; padding: 28px; border-radius: 20px; background: var(--surface-strong); border: 1px solid var(--line); }
    .sam-card h2 { margin: 2px 0 8px; font-size: clamp(1.7rem, 4vw, 2.4rem); }
    .sam-card p { margin: 0; }
    .sam-role { color: var(--green); font-weight: 700; }
    .sam-photo { width: 160px; height: 160px; border-radius: 50%; object-fit: cover; }
    .sam-deputy { margin-top: 16px; }
    .sam-initials { display: flex; align-items: center; justify-content: center; flex: none; border-radius: 50%; background: var(--forest); color: #fff; font-family: var(--head); font-weight: 800; }
    .sam-deputy .sam-initials { width: 110px; height: 110px; margin: auto; font-size: 2rem; }
    .sam-contacts { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
    .sam-contacts a { padding: 10px 18px; border-radius: 999px; border: 1px solid var(--line); font-weight: 700; overflow-wrap: anywhere; }
    .sam h3 { margin: 44px 0 16px; font-size: 1.9rem; }
    .sam-council { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; padding: 0; margin: 0; list-style: none; }
    .sam-council li { display: flex; align-items: center; gap: 14px; padding: 16px; border-radius: 16px; background: var(--surface-strong); border: 1px solid var(--line); font-weight: 700; }
    .sam-council .sam-initials { width: 46px; height: 46px; }
    .sam-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 36px; }
    @media (max-width: 600px) {
        .sam-card { grid-template-columns: 1fr; justify-items: center; text-align: center; }
        .sam-contacts { justify-content: center; }
    }
</style>

<main class="subpage-main">
    <section class="shell page-hero page-hero-governance">
        <h1>Samospráva</h1>
        <p class="page-lead">Vedení obce Radkovice u Budče a složení zastupitelstva.</p>
    </section>

    <div class="shell sam">
        <article class="sam-card">
            <img class="sam-photo" src="img/starosta.jpg" alt="Martin Kessner">
            <div>
                <div class="sam-role">Starosta obce</div>
                <h2>Martin Kessner</h2>
                <p>Hlavní kontakt pro chod obce, komunikaci s občany a koordinaci obecních záležitostí.</p>
                <div class="sam-contacts">
                    <a href="tel:+420770132011">770 132 011</a>
                    <a href="mailto:obec_radkovice@volny.cz">obec_radkovice@volny.cz</a>
                </div>
            </div>
        </article>

        <article class="sam-card sam-deputy">
            <span class="sam-initials" aria-hidden="true">ZK</span>
            <div>
                <div class="sam-role">Místostarosta</div>
                <h2>Zdeněk Kružík</h2>
                <p>Zastupuje starostu a pomáhá s běžnou agendou obce.</p>
                <p><strong>Stará se o obecní vodovod.</strong></p>
            </div>
        </article>

        <h3>Zastupitelstvo</h3>
        <ul class="sam-council">
            <?php foreach ($councilMembers as $member): ?>
                <?php preg_match_all('/(?<!\S)\S/u', $member, $initials); ?>
                <li>
                    <span class="sam-initials" aria-hidden="true"><?php echo app_e(implode('', $initials[0])); ?></span>
                    <?php echo app_e($member); ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="sam-actions">
            <a class="preview-button" href="kontakty.php">Zobrazit kontakty</a>
            <a class="download-button" href="uredni-deska.php">Úřední deska</a>
        </div>
    </div>
</main>

<?php require_once('includes/public-footer.php'); ?>
