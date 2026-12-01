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

// Vérification si admin
if(!isset($_SESSION['id']) || $_SESSION['type'] != 2){
    die("Accès interdit. Seul l'admin peut accéder à cette page.");
}

// Ajouter un utilisateur
if(isset($_POST['add_user'])){
    $login = mysqli_real_escape_string($bdd, $_POST['login']);
    $mdp = mysqli_real_escape_string($bdd, $_POST['mdp']);
    $email = mysqli_real_escape_string($bdd, $_POST['email']);
    $type = intval($_POST['type']);

    // Hash du mot de passe (md5 pour l'instant comme le reste)
    $mdphash = md5($mdp);

    $sql = "INSERT INTO utilisateur (login, motdepasse, email, type) 
            VALUES ('$login', '$mdphash', '$email', $type)";

    if(mysqli_query($bdd, $sql)){
        $success = "Utilisateur ajouté avec succès !";
    } else {
        $error = "Erreur ajout utilisateur : " . mysqli_error($bdd);
    }
}

// Supprimer un utilisateur
if(isset($_GET['delete'])){
    $num = intval($_GET['delete']);
    $sql = "DELETE FROM utilisateur WHERE num = $num";

    if(mysqli_query($bdd, $sql)){
        $success = "Utilisateur supprimé avec succès !";
    } else {
        $error = "Erreur suppression : " . mysqli_error($bdd);
    }
}

// Récupérer tous les utilisateurs
$result_users = mysqli_query($bdd, "SELECT * FROM utilisateur ORDER BY login ASC");
?>
<?php
include_once '_layout.php';
layout_start('Gestion des utilisateurs', 'admin');
?>

<?php if (isset($error))   alert('error', $error); ?>
<?php if (isset($success)) alert('success', $success); ?>

<div class="card">
    <div class="card-head">
        <h3>Ajouter un utilisateur</h3>
    </div>
    <form method="post" class="user-form form-grid">
        <div><label for="u-login">Login</label><input type="text" id="u-login" name="login" placeholder="Login" required></div>
        <div><label for="u-mdp">Mot de passe</label><input type="password" id="u-mdp" name="mdp" placeholder="Mot de passe" required></div>
        <div><label for="u-email">Email</label><input type="email" id="u-email" name="email" placeholder="Email" required></div>
        <div><label for="u-type">Rôle</label>
            <select name="type" id="u-type" required>
                <option value="0">Élève</option>
                <option value="1">Professeur</option>
                <option value="2">Admin</option>
            </select>
        </div>
        <div><button type="submit" name="add_user" value="Ajouter" class="btn btn-gold" style="width:100%"><?= icon('plus', 16) ?> Ajouter</button></div>
    </form>
</div>

<div class="card">
    <div class="card-head">
        <h3>Liste des utilisateurs</h3>
        <span class="count"><?= mysqli_num_rows($result_users) ?></span>
    </div>
    <div class="table-wrap">
        <table class="user-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th style="text-align:right">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($user = mysqli_fetch_assoc($result_users)): ?>
                <tr>
                    <td class="muted"><?= intval($user['num']) ?></td>
                    <td>
                        <div class="person">
                            <span class="avatar light"><?= initials($user['login']) ?></span>
                            <b><?= htmlspecialchars($user['login']) ?></b>
                        </div>
                    </td>
                    <td class="muted"><?= htmlspecialchars($user['email']) ?></td>
                    <td><span class="badge badge-<?= intval($user['type']) ?>"><?= $user['type']==0?'Élève':($user['type']==1?'Prof':'Admin') ?></span></td>
                    <td style="text-align:right">
                        <?php if ($user['num'] != $_SESSION['id']): // Ne pas permettre à l'admin de se supprimer ?>
                            <a href="?delete=<?= intval($user['num']) ?>" class="btn-small delete-btn" onclick="return confirm('Supprimer cet utilisateur ?');"><?= icon('trash', 15) ?> Supprimer</a>
                        <?php else: ?>
                            <span class="muted small">Vous</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="btn-row">
    <a href="accueuil.php" class="btn-secondary"><?= icon('back', 16) ?> Retour accueil</a>
</div>

<?php layout_end(); ?>
