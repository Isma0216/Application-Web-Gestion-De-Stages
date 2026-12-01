<?php
session_start();
include "_conf.php";

// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

// Vérification si l'utilisateur est professeur ou admin
if ($_SESSION['type'] != 1 && $_SESSION['type'] != 2) {
    die("Accès refusé.");
}

// Connexion BDD
$bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
if (!$bdd) {
    die("Erreur de connexion MySQL : " . mysqli_connect_error());
}

// Déconnexion si demandé
if (isset($_POST['byebye'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

// Gestion de la recherche
$search = "";
if (isset($_POST['search'])) {
    $search = trim($_POST['search']);
    // Garder uniquement les lettres et espaces
    $search = preg_replace("/[^a-zA-ZÀ-ÿ\s]/u", "", $search);
}

// Requête SQL pour récupérer les élèves et le nombre de comptes rendus
$sql = "SELECT u.nom, u.prenom, u.email, u.tel, 
               (SELECT COUNT(*) FROM cr WHERE cr.num_utilisateur = u.num) AS nb_cr
        FROM utilisateur u 
        WHERE u.type = 0";

if (!empty($search)) {
    $search_sql = mysqli_real_escape_string($bdd, $search);
    $sql .= " AND (u.nom LIKE '%$search_sql%' OR u.prenom LIKE '%$search_sql%')";
}

$sql .= " ORDER BY u.nom ASC";

$result = mysqli_query($bdd, $sql);
if (!$result) {
    die("Erreur SQL : " . mysqli_error($bdd));
}
?>
<?php
include_once '_layout.php';
layout_start('Liste des élèves', 'eleves');
?>

<form method="post" class="toolbar">
    <div class="input-icon"><?= icon('search', 18) ?>
        <input type="text" name="search" placeholder="Rechercher par nom ou prénom" value="<?= htmlspecialchars($search) ?>">
    </div>
    <button type="submit" class="btn">Rechercher</button>
</form>

<?php if (mysqli_num_rows($result) > 0): ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Élève</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Comptes rendus</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($eleve = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <div class="person">
                                <span class="avatar light"><?= initials($eleve['prenom'].' '.$eleve['nom']) ?></span>
                                <b><?= htmlspecialchars($eleve['prenom'].' '.$eleve['nom']) ?></b>
                            </div>
                        </td>
                        <td><a href="mailto:<?= htmlspecialchars($eleve['email']) ?>"><?= htmlspecialchars($eleve['email']) ?></a></td>
                        <td class="muted"><?= htmlspecialchars($eleve['tel']) ?></td>
                        <td><span class="count"><?= $eleve['nb_cr'] ?></span></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="card empty">
        <span class="stat-ico blue"><?= icon('users', 22) ?></span>
        Aucun élève trouvé.
    </div>
<?php endif; ?>

<div class="btn-row">
    <a href="accueuil.php" class="btn-secondary"><?= icon('back', 16) ?> Retour accueil</a>
</div>

<?php layout_end(); ?>
