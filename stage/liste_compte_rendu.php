<?php
session_start();
include '_conf.php';

$bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
if (!$bdd) die("Erreur de connexion");

// Déconnexion
if(isset($_POST['byebye'])){
    session_destroy();
    header("Location: index.php");
    exit;
}

// Vérification session
if(!isset($_SESSION['id'])){
    die("Veuillez vous connecter pour voir les comptes rendus.");
}

$id = $_SESSION['id'];
$type = $_SESSION['type'];
$error = $message = "";

// Suppression du compte rendu
if(isset($_POST['supprimer']) && isset($_POST['cr_id'])){
    $cr_id = intval($_POST['cr_id']);
    if($type == 1 || $id == $_POST['num_utilisateur']){
        $delete_sql = "DELETE FROM cr WHERE num=$cr_id";
        mysqli_query($bdd, $delete_sql);
        $message = "Compte rendu supprimé avec succès.";
    } else {
        $error = "Vous n'avez pas les droits pour supprimer ce compte rendu.";
    }
}

// Recherche
$search = "";
if(isset($_GET['search'])){
    $search = preg_replace("/[^a-zA-ZÀ-ÿ\s]/u", "", $_GET['search']);
}

// Tri dynamique
$tri_options = ['date_desc','date_asc','nom_asc','nom_desc','vu','non_vu'];
$tri = $_GET['tri'] ?? 'date_desc';
if(!in_array($tri, $tri_options)) $tri = 'date_desc';

$order_sql = " ORDER BY date DESC";
switch($tri){
    case 'date_asc': $order_sql = " ORDER BY date ASC"; break;
    case 'nom_asc': $order_sql = " ORDER BY u.nom ASC, u.prenom ASC"; break;
    case 'nom_desc': $order_sql = " ORDER BY u.nom DESC, u.prenom DESC"; break;
    case 'vu': $order_sql = " ORDER BY vu DESC"; break;
    case 'non_vu': $order_sql = " ORDER BY vu ASC"; break;
}

// Requête selon type
if ($type == 0) { 
    $sql = "SELECT * FROM cr WHERE num_utilisateur = $id" . $order_sql;
} else { 
    $sql = "SELECT cr.*, u.nom, u.prenom FROM cr 
            INNER JOIN utilisateur u ON cr.num_utilisateur = u.num 
            WHERE 1";

    if(!empty($search)){
        $sql .= " AND (u.nom LIKE '%$search%' OR u.prenom LIKE '%$search%')";
    }

    $sql .= $order_sql;
}

$result = mysqli_query($bdd, $sql);
?>
<?php
include_once '_layout.php';
layout_start($type == 0 ? 'Mes comptes rendus' : 'Comptes rendus', 'cr');
?>

<?php alert('error', $error); ?>
<?php alert('success', $message); ?>

<div class="toolbar">
    <?php if ($type != 0): ?>
    <form method="get" class="toolbar" style="margin:0; flex:1">
        <div class="input-icon"><?= icon('search', 18) ?>
            <input type="text" name="search" placeholder="Rechercher par nom ou prénom" value="<?= htmlspecialchars($search) ?>">
        </div>
        <select name="tri">
            <option value="date_desc" <?= $tri=='date_desc'?'selected':'' ?>>Date décroissante</option>
            <option value="date_asc" <?= $tri=='date_asc'?'selected':'' ?>>Date croissante</option>
            <option value="nom_asc" <?= $tri=='nom_asc'?'selected':'' ?>>Nom A→Z</option>
            <option value="nom_desc" <?= $tri=='nom_desc'?'selected':'' ?>>Nom Z→A</option>
            <option value="vu" <?= $tri=='vu'?'selected':'' ?>>Vu</option>
            <option value="non_vu" <?= $tri=='non_vu'?'selected':'' ?>>Non Vu</option>
        </select>
        <button type="submit" class="btn">Filtrer</button>
    </form>
    <?php else: ?>
        <p class="muted" style="margin:0; flex:1">Retrouvez ici tous vos rapports de stage, du plus récent au plus ancien.</p>
    <?php endif; ?>
    <a href="creer_compte_rendu.php" class="btn btn-gold"><?= icon('plus', 16) ?> Nouveau compte rendu</a>
</div>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <div class="cr-grid">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <article class="cr-card <?= $row['vu'] ? 'vu' : 'non-vu'; ?>">
                <div class="cr-header">
                    <?php if ($type != 0): ?>
                        <span class="avatar light"><?= initials($row['prenom'].' '.$row['nom']) ?></span>
                        <div class="cr-who">
                            <strong><?= htmlspecialchars($row['prenom'].' '.$row['nom']) ?></strong>
                            <span class="cr-date"><?= date_fr($row['date']) ?></span>
                        </div>
                    <?php else: ?>
                        <span class="cr-date"><?= icon('calendar', 16) ?> <?= date_fr($row['date']) ?></span>
                    <?php endif; ?>
                    <span class="badge <?= $row['vu'] ? 'badge-vu' : 'badge-non-vu' ?>"><?= $row['vu'] ? 'Vu' : 'Non vu' ?></span>
                </div>

                <p class="cr-description"><?= htmlspecialchars($row['description']) ?></p>

                <div class="cr-actions">
                    <a href="commentaire.php?cr=<?= $row['num'] ?>" class="btn-small"><?= icon('chat', 15) ?> Commentaires</a>
                    <?php if ($row['num_utilisateur'] == $id): ?>
                        <a href="modifier_compte_rendu.php?cr=<?= $row['num'] ?>" class="btn-small btn-edit"><?= icon('edit', 15) ?> Modifier</a>
                        <form method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce compte rendu ?');">
                            <input type="hidden" name="cr_id" value="<?= $row['num'] ?>">
                            <input type="hidden" name="num_utilisateur" value="<?= $row['num_utilisateur'] ?>">
                            <button type="submit" name="supprimer" class="btn-small btn-delete"><?= icon('trash', 15) ?> Supprimer</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="card empty">
        <span class="stat-ico"><?= icon('file', 22) ?></span>
        Aucun compte rendu trouvé.
    </div>
<?php endif; ?>

<div class="btn-row">
    <a href="accueuil.php" class="btn-secondary"><?= icon('back', 16) ?> Retour accueil</a>
</div>

<?php layout_end(); ?>
