<?php
session_start();
include "_conf.php";

// Connexion à la base de données
$bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
if (!$bdd) die("Erreur de connexion MySQL : " . mysqli_connect_error());

$error = "";

// Déconnexion si demandé
if (isset($_POST['byebye'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

// Traitement du formulaire de connexion
if (isset($_POST['send_con'])) {
    $login = trim($_POST['login']);
    $mdp = trim($_POST['mdp']);
    $mdpHash = md5($mdp);

    if ($login === "" || $mdp === "") {
        $error = "Veuillez remplir tous les champs.";
    } else {
        // Requête sécurisée pour éviter injection SQL
        $sql = "SELECT num, login, type FROM utilisateur WHERE login=? AND motdepasse=? LIMIT 1";
        $stmt = mysqli_prepare($bdd, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $login, $mdpHash);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) === 1) {
            mysqli_stmt_bind_result($stmt, $num, $loginBDD, $typeBDD);
            mysqli_stmt_fetch($stmt);

            // Stockage des infos dans la session
            $_SESSION['id'] = $num;
            $_SESSION['login'] = $loginBDD;
            $_SESSION['type'] = $typeBDD;

            // Redirection vers l'accueil
            header("Location: accueuil.php");
            exit;
        } else {
            $error = "Login ou mot de passe incorrect.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<?php include_once '_layout.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · Suivi de stage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth">
    <section class="auth-side">
        <a href="index.php" class="brand">
            <span class="brand-mark"><?= icon('grad', 22) ?></span>
            <span class="brand-text">Suivi<b>Stage</b></span>
        </a>
        <div>
            <h2>Le journal de stage, <span>simple et suivi.</span></h2>
            <p>Les élèves rédigent leur compte rendu chaque jour, les professeurs le lisent et le commentent, l'administration garde la main sur les comptes.</p>
            <div class="auth-feats">
                <div class="auth-feat"><?= icon('file', 20) ?> Un compte rendu par jour, modifiable</div>
                <div class="auth-feat"><?= icon('chat', 20) ?> Retours des professeurs en commentaires</div>
                <div class="auth-feat"><?= icon('shield', 20) ?> Trois rôles : élève, professeur, admin</div>
            </div>
        </div>
        <small>Projet BTS SIO SLAM · PHP &amp; MySQL</small>
    </section>

    <main class="auth-main">
        <div class="auth-box">
            <h1>Connexion</h1>
            <p class="lead">Content de vous revoir. Connectez-vous pour accéder à votre espace.</p>

            <?php if (!empty($error)) alert('error', $error); ?>

            <form method="post" action="">
                <div class="field">
                    <label for="login">Identifiant</label>
                    <div class="input-icon"><?= icon('user', 18) ?>
                        <input type="text" id="login" name="login" placeholder="ex. eleve" autocomplete="username" required>
                    </div>
                </div>
                <div class="field">
                    <label for="mdp">Mot de passe</label>
                    <div class="input-icon"><?= icon('lock', 18) ?>
                        <input type="password" id="mdp" name="mdp" placeholder="••••••••" autocomplete="current-password" required>
                    </div>
                </div>
                <input type="submit" name="send_con" value="Se connecter">
            </form>

            <div class="auth-links">
                <a href="oubli.php">Mot de passe oublié ?</a>
            </div>

            <div class="demo">
                <b>Comptes de démonstration</b><br>
                <div class="demo-list"><span>Élève <code>eleve / eleve</code></span><span>Prof <code>prof / prof</code></span><span>Admin <code>admin / admin</code></span></div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
