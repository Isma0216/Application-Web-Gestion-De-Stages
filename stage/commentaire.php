<?php
session_start();
include '_conf.php';

// Connexion BDD
$bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
if (!$bdd) die("Erreur de connexion");

// Déconnexion
if(isset($_POST['byebye'])){
    session_destroy();
    header("Location: index.php");
    exit;
}

// Vérification session
if (!isset($_SESSION['id']) || !isset($_SESSION['type'])) {
    die("Veuillez vous connecter. <a href='index.php'>Se connecter</a>");
}

$id_user = intval($_SESSION['id']);
$type_utilisateur = intval($_SESSION['type']);

// Définition rôle
$isProf = ($type_utilisateur === 1 || $type_utilisateur === 2);

// Sécurité anti-hack
if (!$isProf && (isset($_POST['envoyer']) || isset($_POST['modifier_commentaire']) || isset($_POST['supprimer_commentaire']))) {
    die("Accès refusé.");
}

// Ajouter commentaire
if(isset($_POST['envoyer']) && $isProf){
    $texte = mysqli_real_escape_string($bdd, $_POST['texte']);
    $num_cr = intval($_POST['num_cr']);
    $datetime = date("Y-m-d H:i:s");

    $sql = "INSERT INTO commentaire (num_cr, num_utilisateur, texte, datetime)
            VALUES ($num_cr, $id_user, '$texte', '$datetime')";

    if(mysqli_query($bdd, $sql)){
        $success = "Commentaire ajouté !";
    } else {
        $error = "Erreur : ".mysqli_error($bdd);
    }
}

// Modifier commentaire
if(isset($_POST['modifier_commentaire']) && $isProf){
    $id_commentaire = intval($_POST['id_commentaire']);
    $texte_modifie = mysqli_real_escape_string($bdd, $_POST['texte_modifie']);

    $check = mysqli_query($bdd, "SELECT num_utilisateur FROM commentaire WHERE num=$id_commentaire");
    $row = mysqli_fetch_assoc($check);

    if($row && $row['num_utilisateur'] == $id_user){
        mysqli_query($bdd, "UPDATE commentaire 
            SET texte='$texte_modifie', datetime='".date("Y-m-d H:i:s")."' 
            WHERE num=$id_commentaire");
        $success = "Commentaire modifié !";
    } else {
        $error = "Action interdite.";
    }
}

// Supprimer commentaire
if(isset($_POST['supprimer_commentaire']) && $isProf){
    $id_commentaire = intval($_POST['id_commentaire']);

    $check = mysqli_query($bdd, "SELECT num_utilisateur FROM commentaire WHERE num=$id_commentaire");
    $row = mysqli_fetch_assoc($check);

    if($row && $row['num_utilisateur'] == $id_user){
        mysqli_query($bdd, "DELETE FROM commentaire WHERE num=$id_commentaire");
        $success = "Commentaire supprimé !";
    } else {
        $error = "Action interdite.";
    }
}

// Récupérer les comptes rendus
$result_cr = mysqli_query($bdd,
    "SELECT cr.*, u.nom, u.prenom 
     FROM cr 
     INNER JOIN utilisateur u ON cr.num_utilisateur = u.num
     ORDER BY date DESC");
?>
<?php
include_once '_layout.php';
layout_start('Commentaires', 'comments');
?>

<?php if (isset($error))   alert('error', $error); ?>
<?php if (isset($success)) alert('success', $success); ?>

<div class="thread">
<?php while ($row = mysqli_fetch_assoc($result_cr)):
    $cr_id = intval($row['num']); ?>

    <article class="cr-card <?= $row['vu'] ? 'vu' : 'non-vu' ?>" id="cr-<?= $cr_id ?>">
        <div class="cr-header">
            <span class="avatar light"><?= initials($row['prenom'].' '.$row['nom']) ?></span>
            <div class="cr-who">
                <strong><?= htmlspecialchars($row['prenom'].' '.$row['nom']) ?></strong>
                <span class="cr-date"><?= date_fr($row['date']) ?></span>
            </div>
            <span class="badge <?= $row['vu'] ? 'badge-vu' : 'badge-non-vu' ?>"><?= $row['vu'] ? 'Vu' : 'Non vu' ?></span>
        </div>

        <p class="cr-description"><?= nl2br(htmlspecialchars($row['description'])) ?></p>

        <div class="comment-section">
            <h4><?= icon('chat', 16) ?> Commentaires</h4>

            <?php
            $res_com = mysqli_query($bdd,
                "SELECT c.*, u.nom, u.prenom
                 FROM commentaire c
                 INNER JOIN utilisateur u ON c.num_utilisateur = u.num
                 WHERE c.num_cr = $cr_id
                 ORDER BY datetime ASC");

            if (mysqli_num_rows($res_com) > 0) {
                while ($c = mysqli_fetch_assoc($res_com)) { ?>

                    <div class="comment-box">
                        <span class="avatar"><?= initials($c['prenom'].' '.$c['nom']) ?></span>
                        <div class="comment-bubble">
                            <strong><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?></strong>
                            <p><?= nl2br(htmlspecialchars($c['texte'])) ?></p>

                            <?php if ($isProf && $c['num_utilisateur'] == $id_user): ?>
                                <form method="post" class="comment-edit">
                                    <input type="hidden" name="id_commentaire" value="<?= $c['num'] ?>">
                                    <textarea name="texte_modifie"><?= htmlspecialchars($c['texte']) ?></textarea>
                                    <div class="btns">
                                        <button type="submit" name="modifier_commentaire" class="btn-small"><?= icon('edit', 15) ?> Modifier</button>
                                        <button type="submit" name="supprimer_commentaire" class="btn-small btn-delete" onclick="return confirm('Supprimer ce commentaire ?');"><?= icon('trash', 15) ?> Supprimer</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

            <?php }
            } else {
                echo '<p class="info">Aucun commentaire pour le moment.</p>';
            } ?>

            <?php if ($isProf): ?>
                <form method="post" class="comment-form">
                    <input type="hidden" name="num_cr" value="<?= $cr_id ?>">
                    <textarea name="texte" rows="2" placeholder="Écrire un commentaire…" required></textarea>
                    <button type="submit" name="envoyer" value="Commenter" class="btn btn-gold"><?= icon('arrow', 16) ?> Envoyer</button>
                </form>
            <?php else: ?>
                <p class="muted small" style="margin:10px 0 0">Seuls les professeurs peuvent ajouter des commentaires.</p>
            <?php endif; ?>
        </div>
    </article>

<?php endwhile; ?>
</div>

<div class="btn-row">
    <a href="accueuil.php" class="btn-secondary"><?= icon('back', 16) ?> Retour accueil</a>
</div>

<?php layout_end(); ?>
