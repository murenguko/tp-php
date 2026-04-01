<?php
require_once 'db.php';
require_once 'IdentiteManager.php';

$input = $_POST;

if (!isset($_GET['num_midcsp']) || empty($_GET['num_midcsp'])) {
    die("Error: User ID is required.");
}

$user_id = $_GET['num_midcsp'];
$user_data = null;
$success_message = "";
$error_message = "";

try {
    $manager = new IdentiteManager($conn);
    $user_data = $manager->getById($user_id);
    
} catch(PDOException $e){
    $error_message = "Erreur: " . $e->getMessage();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $filename= $_FILES['photo']['name'];

    $result = $manager->update($input, $filename);

    $tempname= $_FILES['photo']['tmp_name'];
    $folder= './images/' . $filename;

    if (move_uploaded_file($tempname, $folder) && $result) {
        $success_message = "Informations mises à jour avec succès ! <br> <a href='index.php'> Retour à la page d'accueil. </a>";
        $user_data = $manager->getById($user_id);
    } else {
        $error_message = "Une erreur est survenue.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        margin: 0;
        padding: 40px 20px;
        display: flex;
        justify-content: center;
    }

    .container {
        background-color: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 624px;
    }

    form{
        display: flex;
        flex-direction: column;
        justify-items: center;
        align-items:center;
        text-align: left;
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 22px;
    }

    label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
        text-align: left
    }

    input, select {
        width: 60%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    button {
        margin-top: 1rem;
        width: 60%;
        padding: 12px;
        border: none;
        border-radius: 6px;
        background-color: #3498db;
        color: white;
        font-size: 15px;
        cursor: pointer;
    }

    button:hover {
        background-color: #2980b9;
    }

    .success {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        text-align: center;
    }

    .error {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        text-align: center;
    }

    .back-link {
        text-align: center;
        margin-bottom: 15px;
    }

    .back-link a {
        text-decoration: none;
        color: #3498db;
        font-size: 14px;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    .section-title {
        margin-top: 20px;
        font-size: 16px;
        color: #2c3e50;
    }
</style>
</head>

<body>

<div class="container">

    <div class="back-link">
        <a href="index.php">← Retour</a>
    </div>

    <?php if (!empty($success_message)): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="edit.php?num_midcsp=<?php echo urlencode($user_id); ?>" method="post" enctype="multipart/form-data">
        
        <h1>Modifier la carte</h1>

        <label>Numéro de la CNI</label>
        <input type="text" name="num_midcsp" value="<?php echo htmlspecialchars($user_data['num_midcsp'] ?? ''); ?>">

        <label>Date de délivrance</label>
        <input type="date" name="date_delivrance" value="<?php echo htmlspecialchars($user_data['date_delivrance'] ?? ''); ?>">

        <label>Lieu de délivrance</label>
        <input type="text" name="lieu_delivrance" value="<?php echo htmlspecialchars($user_data['lieu_delivrance'] ?? ''); ?>">

        <div class="section-title">Informations personnelles</div>

        <label>Photo</label>
        <?php echo "<td> <img width='150px' height='150px' src=\"./images/" . $user_data['file_name'] . "\">  </td>"; ?>
        <input type="file" name="photo" accept="image/*">

        <label>Nom</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($user_data['nom'] ?? ''); ?>">

        <label>Prénom</label>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($user_data['prenom'] ?? ''); ?>">

        <label>Nom du père</label>
        <input type="text" name="noms_pere" value="<?php echo htmlspecialchars($user_data['noms_pere'] ?? ''); ?>">

        <label>Nom de la mère</label>
        <input type="text" name="noms_mere" value="<?php echo htmlspecialchars($user_data['noms_mere'] ?? ''); ?>">

        <label>Province</label>
        <input type="text" name="province" value="<?php echo htmlspecialchars($user_data['province'] ?? ''); ?>">

        <label>Commune</label>
        <input type="text" name="commune" value="<?php echo htmlspecialchars($user_data['commune'] ?? ''); ?>">

        <label>Colline</label>
        <input type="text" name="colline" value="<?php echo htmlspecialchars($user_data['colline'] ?? ''); ?>">

        <label>Date de naissance</label>
        <input type="date" name="date_naissance" value="<?php echo htmlspecialchars($user_data['date_naissance'] ?? ''); ?>">

        <label>État civil</label>
        <select name="est_marie">
            <option value="true" <?php echo ($user_data['est_marie'] == 'true' || $user_data['est_marie'] == 1) ? 'selected' : ''; ?>>Marié(e)</option>
            <option value="false" <?php echo ($user_data['est_marie'] == 'false' || $user_data['est_marie'] == 0) ? 'selected' : ''; ?>>Célibataire</option>
        </select>

        <label>Fonction</label>
        <input type="text" name="fonction" value="<?php echo htmlspecialchars($user_data['fonction'] ?? ''); ?>">
        
        <button type="submit">Mettre à jour</button>

    </form>
</div>

</body>
</html>