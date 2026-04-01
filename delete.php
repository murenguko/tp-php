<?php
    require_once 'db.php';
    require_once 'IdentiteManager.php';


    if (!isset($_GET['num_midcsp']) || empty($_GET['num_midcsp'])) {
        die("Error: User ID is required.");
    }

    $user_id=$_GET['num_midcsp'];

    try{

        $manager = new IdentiteManager($conn);
        $data= $manager->getById($user_id);
        
        
    }catch(PDOException $e){
        echo "Error: " . $e.getMessage() . "<br>";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        try{
            $identite = $manager->delete($user_id);
            if($identite){
                echo "Carte supprimee avec succes";
                sleep(4);
                header("Location: index.php", true, 301);
                exit();
            }
        }catch(PDOException $e){
            echo "Error: " . $e->getMessage() . "<br>";
        }
        
    } 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background-color: #ffffff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        img{
            display: block
        }

        p {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }

        .info {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
        }

        button[name="action"] {
            background-color: #e74c3c;
            color: white;
        }

        button[name="action"]:hover {
            background-color: #c0392b;
        }

        .cancel-btn {
            background-color: #bdc3c7;
        }

        .cancel-btn:hover {
            background-color: #95a5a6;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>
    <form action="delete.php?num_midcsp=<?php echo urlencode($user_id); ?>" method="post">
        <p>Souhaitez-vous supprimer la carte suivante ?</p>

        <div class="info">
            <?php 
                echo "<img width='80px' height='80px' src=\"./images/" . $data['file_name'] . "\"> ";
                echo "Numero de CNI: " . htmlspecialchars($data['num_midcsp'])  . "<br>" ;
                echo "Nom: " . htmlspecialchars($data['nom'])  . "<br>";
                echo "Prenom: " . htmlspecialchars($data['prenom'])  . "<br>";
                echo "Nom(s) du pere: " . htmlspecialchars($data['noms_pere'])  . "<br>";
                echo "Nom(s) de la mere: " . htmlspecialchars($data['noms_mere'])  . "<br>";
                echo "Date de naissance: " . htmlspecialchars($data['date_naissance'])  . "<br>";
                echo "Province: " . htmlspecialchars($data['province'] . ", " . $data['commune'] . ", " . $data['colline'])  . "<br>";
                echo "Delivre a: " . htmlspecialchars($data['lieu_delivrance'])  . "<br>";
                echo "Date de delivrance: " . htmlspecialchars($data['date_delivrance']) . "<br>" ;
                echo "Etat civil: " . ($data['est_marie'] ? 'Marié(e)' : 'Célibataire')  . "<br>";
                echo "Fonction: " . htmlspecialchars($data['fonction']) . "<br>";
            ?>
        </div>

        <button type="submit" name="action" value="delete">Oui</button>

        <a href='index.php'>
            <button type="button" class="cancel-btn">Non</button>
        </a>
    </form>
</body>
</html>