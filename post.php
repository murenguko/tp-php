<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Formulaire CNI</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        margin: 0;
        padding: 40px 20px;
    }

    .container {
        background-color: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-width: 700px;
        width: 100%;
        margin: 0 auto;
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 22px;
    }

    .section-title {
        margin-top: 20px;
        margin-bottom: 10px;
        font-size: 16px;
        color: #2c3e50;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px 20px;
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

    @media (max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .field {
        display: flex;
        flex-direction: column;
    }

    .full-width {
        grid-column: span 2;
    }

    @media (max-width: 600px) {
        .full-width {
            grid-column: span 1;
        }
    }

    label {
        font-weight: bold;
        margin-bottom: 5px;
    }

    input, select {
        width: 100%;
        box-sizing: border-box;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 6px;
        background-color: #3498db;
        color: white;
        font-size: 15px;
        cursor: pointer;
        margin-top: 20px;
    }

    button:hover {
        background-color: #2980b9;
    }

    .error {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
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
</style>
</head>

<body>

<div class="container">

    <div class="back-link">
        <a href="index.php">← Retour</a>
    </div>

    <h1>Nouvelle carte d'identité</h1>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success">
            Données enregistrées avec succès ✅
        </div>
    <?php endif; ?>

    <form method="post" action="index.php" enctype="multipart/form-data">

        <div class="section-title">Informations de la carte</div>

        <div class="form-grid">
            <div class="field">
                <label>Numéro CNI</label>
                <input type="text" name="num_midcsp" placeholder="531.0606/123456/2000">
            </div>

            <div class="field">
                <label>Date de délivrance</label>
                <input type="date" name="date_delivrance">
            </div>

            <div class="field full-width">
                <label>Lieu de délivrance</label>
                <input type="text" name="lieu_delivrance" placeholder="Gitega">
            </div>
        </div>

        <div class="section-title">Informations personnelles</div>

        <div style=" margin-bottom: 1rem; ">
            <label>Photo</label>
            <input type="file" name="photo"  accept="image/*">
        </div>

        <div class="form-grid">
            <div class="field">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Ishimwe">
            </div>

            <div class="field">
                <label>Prénom</label>
                <input type="text" name="prenom" placeholder="Pierre">
            </div>

            <div class="field">
                <label>Nom du père</label>
                <input type="text" name="noms_pere" placeholder="Nkurunziza Claver">
            </div>

            <div class="field">
                <label>Nom de la mère</label>
                <input type="text" name="noms_mere" placeholder="Buregeya Marie">
            </div>

            <div class="field">
                <label>Province</label>
                <input type="text" name="province" placeholder="Gitega">
            </div>

            <div class="field">
                <label>Commune</label>
                <input type="text" name="commune" placeholder="Gitega">
            </div>

            <div class="field">
                <label>Colline</label>
                <input type="text" name="colline" placeholder="Birohe">
            </div>

            <div class="field">
                <label>Date de naissance</label>
                <input type="date" name="date_naissance">
            </div>

            <div class="field">
                <label>État civil</label>
                <select name="est_marie">
                    <option value="true">Marié(e)</option>
                    <option value="false">Célibataire</option>
                </select>
            </div>

            <div class="field">
                <label>Fonction</label>
                <input type="text" name="fonction" placeholder="Fonctionnaire">
            </div>
        </div>

        <button type="submit">Enregistrer</button>

    </form>

</div>

</body>
</html>