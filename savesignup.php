<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
   
    $prename = $_POST['name'];
    $names = trim($prename);
    $name = htmlspecialchars($names);
    $name = stripslashes($name);
    
    $precity = $_POST['city'];
    $citys = trim($precity);
    $city = htmlspecialchars($citys);
    $city = stripslashes($city);
    
    $prestate = $_POST['state'];
    $states = trim($prestate);
    $state = htmlspecialchars($states);
    $state = stripslashes($state);
    
    $prezip = $_POST['zip'];
    $zips = trim($prezip);
    $zip = htmlspecialchars($zips);
    $zip = stripslashes($zip);
    
    $preemail = $_POST['email'];
    $emails = trim($preemail);
    $email = htmlspecialchars($emails);
    $email = stripslashes($email);
    
    $prepassword = $_POST['pass'];
    $passwords = trim($prepassword);
    $password = htmlspecialchars($passwords);
    $password = stripslashes($password);
    
   
    if(empty($name) || empty($city) || empty($state) || empty($zip) || empty($email) || empty($password)){
        echo "<script>alert('All fields are required'); window.location.href='SignUp.html';</script>";
        exit();
    }

    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "<script>alert('Please enter a valid email address'); window.location.href='SignUp.html';</script>";
        exit();
    }

    
    if(!preg_match("/^[a-zA-Z' -]+$/", $name)){
        echo "<script>alert('Name can only contain letters, spaces, hyphens, and apostrophes'); window.location.href='SignUp.html';</script>";
        exit();
    }

    

    $hashedpass = password_hash($password, PASSWORD_DEFAULT);

    try{
        $db = new PDO('sqlite:users.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

      
        $createQuery = "
        CREATE TABLE IF NOT EXISTS users(
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            city TEXT NOT NULL,
            state TEXT NOT NULL,
            zip TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";

        $db->exec($createQuery);

        $checkstmt = $db->prepare("SELECT COUNT(*) FROM users WHERE name = :name OR email = :email");
        $checkstmt->bindValue(':name', $name);
        $checkstmt->bindValue(':email', $email);
        $checkstmt->execute();
        $count = $checkstmt->fetchColumn();

        if($count == 0){
            $stmt = $db->prepare("
            INSERT INTO users(name, password, city, state, zip, email) 
            VALUES(:name, :password, :city, :state, :zip, :email)
            ");

            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':password', $hashedpass);
            $stmt->bindValue(':city', $city);
            $stmt->bindValue(':state', $state);
            $stmt->bindValue(':zip', $zip);
            $stmt->bindValue(':email', $email);

            $stmt->execute();

            echo "<script>
                alert('Account created successfully! Please sign in.');
                window.location.href='SignIn.html';
            </script>";

        } else {
            echo "<script>
                alert('Username or email already exists. Please choose different credentials.');
                window.location.href='SignUp.html';
            </script>";
        }

    } catch(PDOException $e){
        echo "<script>
            alert('Database Error: " . addslashes($e->getMessage()) . "');
            window.location.href='SignUp.html';
        </script>";
    }

} else {
    echo "<script>
        alert('Invalid request method.');
        window.location.href='SignUp.html';
    </script>";
}
?>