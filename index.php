<?php
    require_once 'db.php';
    require_once 'IdentiteManager.php';

    $message= "";
    $search=false;
    $errors = [];
    $data = [
        "num_midcsp" => "",
        "date_delivrance" => "",
        "lieu_delivrance" => "",
        "nom" => "",
        "prenom" => "",
        "noms_pere" => "",
        "noms_mere" => "",
        "province" => "",
        "commune" => "",
        "colline" => "",
        "date_naissance" => "",
        "est_marie" => "false",
        "fonction" => "",
        
    ];
    $input = $_POST;

    if(isset($_GET['num_midcsp']) && !empty($_GET['num_midcsp'])){
        $search = true;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        foreach ($data as $key => $value) {
            $data[$key] = htmlspecialchars($_POST[$key] ?? "");
        }

        foreach ($data as $key => $value){
            if (empty($data[$key])){
                $errors[] = "$key est requis";
            }
        }
    }    
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des cartes</title>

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
        max-width: 80vw;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    thead {
        background-color: #2c3e50;
        color: white;
    }

    th, td {
        padding: 10px;
        text-align: left;
    }

    tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tbody tr:hover {
        background-color: #eaecee;
    }

    input{
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .search{
        padding: 8px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .head-actions{
        display:flex;
        justify-content: space-between
    }

    form{
        display: flex;
        gap: 2rem;
        align-items: center
    }

    .actions a , .add-button button{
        display: inline-block;
        padding: 6px 10px;
        margin-bottom: 5px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
    }

    .add-button button{
        background-color: #3498db;
        color: white;
    }

    .edit-btn {
        background-color: #3498db;
        color: white;
    }

    .edit-btn:hover {
        background-color: #2980b9;
    }

    .delete-btn {
        background-color: #e74c3c;
        color: white;
    }

    .delete-btn:hover {
        background-color: #c0392b;
    }

    .empty {
        text-align: center;
        margin-top: 20px;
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
</style>
</head>

<body>

<div class="container">
<?php
    try {
        $manager = new IdentiteManager($conn);

        if($_SERVER["REQUEST_METHOD"] === "POST" && empty($errors)){
            $result= $manager->create($input);
            $tempname= $_FILES['photo']['tmp_name'];
            $folder= './images/' . $_FILES['photo']['name'];

            if (move_uploaded_file($tempname, $folder) && $result) {
                $message= "Nouvelle carte ajoutée !";
            } else {
                $message= "Erreur lors de l'ajout de la nouvelle carte";
            }
        }

        if($search===true){
            $identites=[];
            array_push($identites, $manager->getById($_GET['num_midcsp']) ) ;
            
        }else{
            $identites = $manager->getAll();
        }



        
            echo "<h2>Gestion des cartes</h2>";

            echo "
                    <div class='head-actions'>
                        <form method='GET'>
                            <div> <input type='text' name='num_midcsp' value='" . (isset($_GET['num_midcsp']) ? htmlspecialchars($_GET['num_midcsp']) : '') . "' placeholder='Rechercher par numero CNI'> </div>
                            <div> <button type='submit' class='search'> 🔍 </button> </div>
                        </form>
                        <div> <a href='post.php' class='add-button'><button>Ajouter une nouvelle carte</button></a> </div>
                    </div>
                ";

            if(!empty($message)){
                echo "<p style=\" text-align:center; padding-bottom: 1rem; color: green\">" . $message ."</p>" ;
            }

            echo "<table>";
            
            echo "<thead>
                    <tr>
                        <th>Photo</th>
                        <th>Numéro CNI</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Père</th>
                        <th>Mère</th>
                        <th>Naissance</th>
                        <th>Lieu</th>
                        <th>Délivrance</th>
                        <th>Date</th>
                        <th>État civil</th>
                        <th>Occupation</th>
                        <th>Actions</th>
                    </tr>
                  </thead>";
            if (count($identites) > 0 && gettype($identites[0]) !=="boolean") {
            echo "<tbody>";
            
                foreach ($identites as $data) {
                    echo "<tr>";
                    echo "<td> <img width='80px' height='80px' src=\"./images/" . $data['file_name'] . "\">  </td>";
                    echo "<td>" . htmlspecialchars($data['num_midcsp']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['nom']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['prenom']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['noms_pere']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['noms_mere']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['date_naissance']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['province'] . ", " . $data['commune'] . ", " . $data['colline']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['lieu_delivrance']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['date_delivrance']) . "</td>";
                    echo "<td>" . ($data['est_marie'] ? 'Marié(e)' : 'Célibataire') . "</td>";
                    echo "<td>" . htmlspecialchars($data['fonction']) . "</td>";
                    echo "<td class='actions'>
                            <a href='edit.php?num_midcsp=" . urlencode($data['num_midcsp']) . "' class='edit-btn'>Modifier</a><br>
                            <a href='delete.php?num_midcsp=" . urlencode($data['num_midcsp']) . "' class='delete-btn'>Supprimer</a>
                        </td>";
                    echo "</tr>";
                }

                echo "</tbody>";
                
            } else{
                echo "<tbody>";
                echo "<tr>";
                echo "<td colspan='13'>"; 
                echo "<p class='empty'>Aucun enregistrement trouvé.</p>";
                echo "<div class=\"back-link\">
                        <a href=\"index.php\">← Retour</a>
                    </div>";
                echo "</td>";
                echo "</tr>";
                echo "</tbody>";
                            }
            echo "</table>";

    } catch(PDOException $e){
        echo "<p class='empty'>Erreur: " . $e->getMessage() . "</p>";
    }
?>
</div>

</body>
</html>