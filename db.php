<?php
$servername= "localhost";
$dbname="identites";
$user='root';
$password='';

try{
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $user, $password); 
    

}catch(PDOException $e){
    print 'Connection failed: ' . $e->getMessage() . '<br />';
}


?>