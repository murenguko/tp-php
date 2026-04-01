<?php
require_once 'db.php';

class IdentiteManager {
    private $conn;
    
    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }
    
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM identite");
        $identites = [];
        while($row = $result->fetch()) {
            $identites[] = $row;
        }
        return $identites;
    }
    
    public function getById($num_midcsp) {
        $stmt = $this->conn->prepare("SELECT * FROM identite WHERE num_midcsp = ?");
        $stmt->execute([$num_midcsp]);
        $result = $stmt->fetch();
        return $result;
    }
    
    public function create($data) {
        $sql = "INSERT INTO identite(num_midcsp, lieu_delivrance, date_delivrance, nom, prenom, noms_pere, noms_mere, province, commune, colline, date_naissance, est_marie, fonction, file_name) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['num_midcsp'],
            $data['lieu_delivrance'],
            $data['date_delivrance'],
            $data['nom'],
            $data['prenom'],
            $data['noms_pere'],
            $data['noms_mere'],
            $data['province'],
            $data['commune'],
            $data['colline'],
            $data['date_naissance'],
            $data['est_marie'],
            $data['fonction'],
            $_FILES['photo']['name']
        ]);
    }
    
    public function update($data, $filename) {
        $sql = "UPDATE identite SET 
                lieu_delivrance=?, date_delivrance=?, nom=?, prenom=?, noms_pere=?, 
                noms_mere=?, province=?, commune=?, colline=?, date_naissance=?, 
                est_marie=?, fonction=? , file_name=?
                WHERE num_midcsp=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['lieu_delivrance'],
            $data['date_delivrance'],
            $data['nom'],
            $data['prenom'],
            $data['noms_pere'],
            $data['noms_mere'],
            $data['province'],
            $data['commune'],
            $data['colline'],
            $data['date_naissance'],
            $data['est_marie'],
            $data['fonction'],
            $filename,
            $data['num_midcsp']
            
        ]);
    }
    
    public function delete($num_midcsp) {
        $stmt = $this->conn->prepare("DELETE FROM identite WHERE num_midcsp = ?");
        return $stmt->execute([$num_midcsp]);
    }
}
?>