<?php
/**
 * Layout commun : sidebar (selon le rôle), barre du haut et pied de page.
 * Utilisation :
 *   include '_layout.php';
 *   layout_start('Titre de la page', 'cle_menu_active');
 *   ... contenu ...
 *   layout_end();
 */

/** Icônes SVG inline (style trait, 24x24) */
function icon($name, $size = 20) {
    $paths = [
        'home'     => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/>',
        'file'     => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/><path d="M8 13h8M8 17h5"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'chat'     => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
        'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7"/><path d="M18 14.5a6.5 6.5 0 0 1 3.5 5.5"/>',
        'shield'   => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'logout'   => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5"/><path d="M5 12h11"/>',
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
        'check'    => '<path d="m5 12 5 5 9-10"/>',
        'eye'      => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'eyeoff'   => '<path d="M3 3l18 18"/><path d="M10.6 5.1A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6C3.9 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/>',
        'edit'     => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/>',
        'trash'    => '<path d="M4 7h16"/><path d="M10 11v6M14 11v6"/><path d="M6 7l1 13h10l1-13"/><path d="M9 7V4h6v3"/>',
        'arrow'    => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
        'back'     => '<path d="M19 12H5"/><path d="m11 18-6-6 6-6"/>',
        'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'lock'     => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'grad'     => '<path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/>',
        'menu'     => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'alert'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5M12 16.5h.01"/>',
        'info'     => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5.5M12 7.5h.01"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="ico" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$p.'</svg>';
}

/** Initiales pour l'avatar */
function initials($text) {
    $parts = preg_split('/\s+/', trim($text));
    $out = '';
    foreach (array_slice($parts, 0, 2) as $p) $out .= mb_strtoupper(mb_substr($p, 0, 1));
    return $out ?: '?';
}

/** Libellé du rôle */
function role_label($type) {
    return [0 => 'Élève', 1 => 'Professeur', 2 => 'Administrateur'][intval($type)] ?? 'Inconnu';
}

/** Date au format français : 2024-06-05 -> 5 juin 2024 */
function date_fr($date) {
    $ts = strtotime($date);
    if (!$ts) return htmlspecialchars($date);
    $mois = ['janv.','févr.','mars','avr.','mai','juin','juil.','août','sept.','oct.','nov.','déc.'];
    return date('j', $ts).' '.$mois[date('n', $ts) - 1].' '.date('Y', $ts);
}

function layout_start($title, $active = '') {
    $type  = intval($_SESSION['type'] ?? -1);
    $login = htmlspecialchars($_SESSION['login'] ?? '');

    $menu = [
        0 => [
            ['accueil',  'accueuil.php',            'home', 'Tableau de bord'],
            ['cr',       'liste_compte_rendu.php',  'file', 'Mes comptes rendus'],
            ['creer',    'creer_compte_rendu.php',  'plus', 'Nouveau compte rendu'],
            ['comments', 'commentaire.php',         'chat', 'Commentaires'],
        ],
        1 => [
            ['accueil',  'accueuil.php',            'home',  'Tableau de bord'],
            ['eleves',   'liste_eleve.php',         'users', 'Élèves'],
            ['cr',       'liste_compte_rendu.php',  'file',  'Comptes rendus'],
            ['comments', 'commentaire.php',         'chat',  'Commentaires'],
        ],
        2 => [
            ['accueil',  'accueuil.php',            'home',   'Tableau de bord'],
            ['admin',    'admin_utilisateur.php',   'shield', 'Utilisateurs'],
            ['cr',       'liste_compte_rendu.php',  'file',   'Comptes rendus'],
            ['comments', 'commentaire.php',         'chat',   'Commentaires'],
        ],
    ][$type] ?? [];
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> · Suivi de stage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="app">
<input type="checkbox" id="nav-toggle" class="nav-toggle" hidden>
<aside class="sidebar">
    <a href="accueuil.php" class="brand">
        <span class="brand-mark"><?= icon('grad', 22) ?></span>
        <span class="brand-text">Suivi<b>Stage</b></span>
    </a>
    <nav class="nav">
        <span class="nav-label">Navigation</span>
        <?php foreach ($menu as [$key, $href, $ic, $label]): ?>
            <a href="<?= $href ?>" class="nav-link<?= $key === $active ? ' active' : '' ?>">
                <?= icon($ic, 18) ?><span><?= $label ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">
        <div class="me">
            <span class="avatar"><?= initials($login) ?></span>
            <span class="me-text"><b><?= $login ?></b><small><?= role_label($type) ?></small></span>
        </div>
        <form method="post" action="index.php">
            <button type="submit" name="byebye" class="nav-link logout" title="Déconnexion">
                <?= icon('logout', 18) ?><span>Déconnexion</span>
            </button>
        </form>
    </div>
</aside>
<label for="nav-toggle" class="nav-backdrop"></label>
<main class="main">
    <header class="topbar">
        <label for="nav-toggle" class="burger" aria-label="Menu"><?= icon('menu', 22) ?></label>
        <h1 class="page-title"><?= htmlspecialchars($title) ?></h1>
        <span class="role-pill role-<?= $type ?>"><?= role_label($type) ?></span>
    </header>
    <div class="content">
<?php
}

function layout_end() {
    ?>
    </div>
</main>
</body>
</html>
<?php
}

/** Message d'alerte stylé */
function alert($type, $msg) {
    if (!$msg) return;
    $ic = $type === 'success' ? 'check' : ($type === 'error' ? 'alert' : 'info');
    echo '<div class="alert alert-'.$type.'">'.icon($ic, 18).'<span>'.$msg.'</span></div>';
}
