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

// Vérifier session
if(!isset($_SESSION['id'])){
    die("Veuillez vous connecter pour créer un compte rendu. <a href='index.php'>Se connecter</a>");
}

$id_user = $_SESSION['id'];
$type_utilisateur = $_SESSION['type']; // 0=élève,1=prof,2=admin

// Soumission
if(isset($_POST['envoyer'])){
    $description = mysqli_real_escape_string($bdd,$_POST['description']);
    $date = $_POST['date'] ?? date("Y-m-d");
    $datetime = date("Y-m-d H:i:s");

    // Vérification que l'élève peut créer un compte rendu
    if($type_utilisateur==0){
        // Vérifier qu'il n'a pas déjà un compte rendu à cette date
        $check_sql = "SELECT * FROM cr WHERE num_utilisateur = $id_user AND date = '$date'";
        $check_result = mysqli_query($bdd, $check_sql);

        if(mysqli_num_rows($check_result) > 0){
            $error = "Vous avez déjà un compte rendu pour cette date. Veuillez choisir une autre date.";
        } else {
            $sql = "INSERT INTO cr (date, description, vu, datetime, num_utilisateur)
                    VALUES ('$date','$description',0,'$datetime',$id_user)";
            if(mysqli_query($bdd,$sql)){
                $success = "Compte rendu créé avec succès !";
            } else {
                $error = "Erreur : ".mysqli_error($bdd);
            }
        }
    } else {
        $error = "Seuls les élèves peuvent créer un compte-rendu.";
    }
}
?>
<?php
include_once '_layout.php';
layout_start('Nouveau compte rendu', 'creer');
?>

<div class="card" style="max-width:760px">
    <div class="card-head">
        <div>
            <h2>Créer un compte rendu</h2>
            <p class="muted small" style="margin:0">Un compte rendu par jour : décrivez ce que vous avez fait, appris ou rencontré.</p>
        </div>
    </div>

    <?php if (isset($error))   alert('error', $error); ?>
    <?php if (isset($success)) alert('success', $success); ?>

    <form method="post">
        <div class="field" style="max-width:240px">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" value="<?= date("Y-m-d") ?>" required>
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="7" placeholder="Aujourd'hui, j'ai travaillé sur…" required></textarea>
        </div>
        <div class="btn-row" style="margin-top:4px">
            <button type="submit" name="envoyer" class="btn btn-gold"><?= icon('check', 16) ?> Enregistrer</button>
            <a href="liste_compte_rendu.php" class="btn-secondary"><?= icon('back', 16) ?> Retour à la liste</a>
        </div>
    </form>
</div>

<?php layout_end(); ?>
