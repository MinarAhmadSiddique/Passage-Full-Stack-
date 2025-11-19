<?php
session_start();


ini_set('session.cookie_lifetime', 86400); 
ini_set('session.gc_maxlifetime', 86400); 

if($_SERVER['REQUEST_METHOD']=="POST"){

    $name = trim($_POST['name']);
    $pass = trim($_POST['pass']);

    if(empty($name) || empty($pass)){
        echo "<script>alert('All fields are required'); window.location.href='signin.html';</script>";
        exit();
    }

    try{
    
        $db = new PDO('sqlite:users.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $db->exec("CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            city TEXT NOT NULL,
            state TEXT NOT NULL,
            zip TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

       
        $checkUsers = $db->query("SELECT COUNT(*) FROM users");
        $userCount = $checkUsers->fetchColumn();
        
        if($userCount == 0) {
            
            $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
            $db->exec("INSERT INTO users (name, password, city, state, zip, email) 
                      VALUES ('demo', '$hashedPassword', 'New York', 'NY', '10001', 'demo@example.com')");
        }

        $stmt = $db->prepare("SELECT * FROM users WHERE name = :name");
        $stmt->bindValue(':name', $name);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$user){
            echo "<script>alert('User does not exist'); window.location.href='signin.html';</script>";
            exit();
        } else {
            if(password_verify($pass, $user['password'])){
               
                session_regenerate_id(true);
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['name'];
                $_SESSION['loggedin'] = true;
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_city'] = $user['city'];
                $_SESSION['user_state'] = $user['state'];
                $_SESSION['login_time'] = time();
                
                session_write_close();
                
                header("Location: userprofile.php");
                exit();
                
            } else {
                echo "<script>alert('Incorrect password'); window.location.href='signin.html';</script>";
                exit();
            }
        }
    } catch(PDOException $e){
        echo "<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.location.href='signin.html';</script>";
        exit();
    }
} else {
    echo "<script>alert('Invalid Request Method'); window.location.href='signin.html';</script>";
    exit();
}
?>