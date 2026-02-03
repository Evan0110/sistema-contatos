<?php require_once __DIR__ . "/../config/database.php"; 

class Contact { 
    public static function all() {
        global $pdo; $stmt = $pdo->query("SELECT * FROM contacts"); 
        return $stmt->fetchAll();
    }
    public static function create($name, $phone, $email) { global $pdo; 
        $stmt = $pdo->prepare(
            "INSERT INTO contacts (name, phone, email) VALUES (?, ?, ?)" 
        ); return $stmt->execute([$name, $phone, $email]);
    }
    public static function find($id) { global $pdo; $stmt = 
        $pdo->prepare("SELECT * FROM contacts WHERE id=?"); 
        $stmt->execute([$id]); return $stmt->fetch();
    }
    public static function update($id,$name,$phone,$email) { global 
        $pdo; $stmt = $pdo->prepare(
            "UPDATE contacts SET name=?, phone=?, email=? WHERE id=?" ); 
        return $stmt->execute([$name,$phone,$email,$id]);
    }
    public static function delete($id) { global $pdo; $stmt = 
        $pdo->prepare("DELETE FROM contacts WHERE id=?"); return 
        $stmt->execute([$id]);
    }
}
