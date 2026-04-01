<?php
require_once 'db.php';
require_once 'IdentiteManager.php';

header("Content-Type: application/json");
$method = $_SERVER['REQUEST_METHOD'];
$input = $_POST;
$filename= $_FILES['photo']['name'];

$manager = new IdentiteManager($conn);

switch ($method){
    case 'GET':
         if (isset($_GET['num_midcsp'])){
            $data = $manager->getById($_GET['num_midcsp']);
            echo json_encode($data);
        } else {
            $data = $manager->getAll();
            echo json_encode($data);
        }
        break;

    case 'POST':
        
        if ($manager->create($input)) {
            echo json_encode(["message" => "Identity card added successfully"]);
        } else {
            echo json_encode(["message" => "Error adding identity card"]);
        }
        break;

    case 'PUT':
         if ($manager->update($input, $filename)) {
            echo json_encode(["message" => "Identity card updated successfully"]);
        } else {
            echo json_encode(["message" => "Error updating identity card"]);
        }
        break;

    case 'DELETE':
        if ($manager->delete($input['num_midcsp'])){
            echo json_encode(["message" => "Identity card updated successfully"]);
        }else{
            echo json_encode(["message" => "Error deleting identity card"]);
        }
        break;

    default:
        echo json_encode(["message" => "Invalid request method"]);
        break;


}

$conn=null;
?>