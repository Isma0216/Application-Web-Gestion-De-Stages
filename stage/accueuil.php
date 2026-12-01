<?php
session_start();
include "_conf.php";

// Vérification que l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

$login_session = htmlspecialchars($_SESSION['login']);
$type = $_SESSION['type'];
?>
<?php
include_once '_layout.php';

// Statistiques du tableau de bord (lecture seule)
$stats = ['cr' => 0, 'vu' => 0, 'non_vu' => 0, 'eleves' => 0, 'users' => 0, 'comments' => 0];
$bdd = @mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
if ($bdd) {
    $uid = intval($_SESSION['id']);
    $where = ($type == 0) ? "WHERE num_utilisateur = $uid" : "";
    $r = mysqli_query($bdd, "SELECT COUNT(*) total, COALESCE(SUM(vu=1),0) vu FROM cr $where");
    if ($r && $row = mysqli_fetch_assoc($r)) {
        $stats['cr'] = (int)$row['total'];
        $stats['vu'] = (int)$row['vu'];
        $stats['non_vu'] = $stats['cr'] - $stats['vu'];
    }
    $r = mysqli_query($bdd, "SELECT COUNT(*) n FROM utilisateur WHERE type = 0");
    if ($r) $stats['eleves'] = (int)mysqli_fetch_assoc($r)['n'];
    $r = mysqli_query($bdd, "SELECT COUNT(*) n FROM utilisateur");
    if ($r) $stats['users'] = (int)mysqli_fetch_assoc($r)['n'];
    $sqlCom = ($type == 0)
        ? "SELECT COUNT(*) n FROM commentaire c INNER JOIN cr ON c.num_cr = cr.num WHERE cr.num_utilisateur = $uid"
        : "SELECT COUNT(*) n FROM commentaire";
    $r = mysqli_query($bdd, $sqlCom);
    if ($r) $stats['comments'] = (int)mysqli_fetch_assoc($r)['n'];
}

layout_start('Tableau de bord', 'accueil');
?>

<section class="hero">
    <h2>Bonjour <span><?= $login_session ?></span> 👋</h2>
    <?php if ($type == 0): ?>
        <p>Pensez à remplir votre compte rendu du jour : vos professeurs le liront et pourront vous laisser un retour.</p>
    <?php elseif ($type == 1): ?>
        <p>Retrouvez les comptes rendus de vos élèves, suivez ce qui reste à lire et laissez-leur vos commentaires.</p>
    <?php elseif ($type == 2): ?>
        <p>Vous administrez la plateforme : gérez les comptes et gardez un œil sur l'activité des stages.</p>
    <?php else: ?>
        <p>Type utilisateur inconnu.</p>
    <?php endif; ?>
</section>

<div class="stats">
    <div class="stat"><span class="stat-ico"><?= icon('file', 22) ?></span>
        <div><b><?= $stats['cr'] ?></b><span><?= $type == 0 ? 'Mes comptes rendus' : 'Comptes rendus' ?></span></div></div>
    <div class="stat"><span class="stat-ico green"><?= icon('check', 22) ?></span>
        <div><b><?= $stats['vu'] ?></b><span>Lus par un professeur</span></div></div>
    <div class="stat"><span class="stat-ico red"><?= icon('clock', 22) ?></span>
        <div><b><?= $stats['non_vu'] ?></b><span>En attente de lecture</span></div></div>
    <?php if ($type == 0): ?>
        <div class="stat"><span class="stat-ico blue"><?= icon('chat', 22) ?></span>
            <div><b><?= $stats['comments'] ?></b><span>Commentaires reçus</span></div></div>
    <?php elseif ($type == 1): ?>
        <div class="stat"><span class="stat-ico blue"><?= icon('users', 22) ?></span>
            <div><b><?= $stats['eleves'] ?></b><span>Élèves suivis</span></div></div>
    <?php else: ?>
        <div class="stat"><span class="stat-ico blue"><?= icon('users', 22) ?></span>
            <div><b><?= $stats['users'] ?></b><span>Utilisateurs</span></div></div>
    <?php endif; ?>
</div>

<h3 style="margin-bottom:14px">Accès rapides</h3>
<div class="tiles">
<?php if ($type == 0): ?>
    <a class="tile" href="creer_compte_rendu.php"><span class="stat-ico"><?= icon('plus', 22) ?></span>
        <b>Créer un compte rendu</b><span>Décrivez votre journée de stage.</span><span class="go">Commencer <?= icon('arrow', 16) ?></span></a>
    <a class="tile" href="liste_compte_rendu.php"><span class="stat-ico blue"><?= icon('file', 22) ?></span>
        <b>Mes comptes rendus</b><span>Consultez, modifiez ou supprimez vos rapports.</span><span class="go">Ouvrir <?= icon('arrow', 16) ?></span></a>
    <a class="tile" href="commentaire.php"><span class="stat-ico green"><?= icon('chat', 22) ?></span>
        <b>Voir les commentaires</b><span>Les retours de vos professeurs.</span><span class="go">Lire <?= icon('arrow', 16) ?></span></a>
<?php elseif ($type == 1): ?>
    <a class="tile" href="liste_eleve.php"><span class="stat-ico blue"><?= icon('users', 22) ?></span>
        <b>Liste des élèves</b><span>Coordonnées et nombre de comptes rendus.</span><span class="go">Ouvrir <?= icon('arrow', 16) ?></span></a>
    <a class="tile" href="liste_compte_rendu.php"><span class="stat-ico"><?= icon('file', 22) ?></span>
        <b>Tous les comptes rendus</b><span>Recherche par élève, tri par date ou statut.</span><span class="go">Parcourir <?= icon('arrow', 16) ?></span></a>
    <a class="tile" href="commentaire.php"><span class="stat-ico green"><?= icon('chat', 22) ?></span>
        <b>Commentaires</b><span>Ajoutez ou modifiez vos retours.</span><span class="go">Commenter <?= icon('arrow', 16) ?></span></a>
<?php elseif ($type == 2): ?>
    <a class="tile" href="admin_utilisateur.php"><span class="stat-ico"><?= icon('shield', 22) ?></span>
        <b>Gestion des utilisateurs</b><span>Créer et supprimer des comptes.</span><span class="go">Gérer <?= icon('arrow', 16) ?></span></a>
    <a class="tile" href="liste_compte_rendu.php"><span class="stat-ico blue"><?= icon('file', 22) ?></span>
        <b>Tous les comptes rendus</b><span>Vue globale de l'activité.</span><span class="go">Parcourir <?= icon('arrow', 16) ?></span></a>
    <a class="tile" href="commentaire.php"><span class="stat-ico green"><?= icon('chat', 22) ?></span>
        <b>Commentaires</b><span>Ajoutez ou consultez les retours.</span><span class="go">Ouvrir <?= icon('arrow', 16) ?></span></a>
<?php endif; ?>
</div>

<?php layout_end(); ?>
