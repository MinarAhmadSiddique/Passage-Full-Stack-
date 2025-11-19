<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $pass = trim($_POST['password']);

    if (empty($name) || empty($pass)) {
        header('Location: adminSignIn.php');
        exit();
    }

    $db = new PDO('sqlite:admins.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = $db->prepare("SELECT * FROM admins WHERE name=:nname");
    $query->bindValue(':nname', $name);
    $query->execute();

    $result = $query->fetch(PDO::FETCH_ASSOC);



    if ($result['name']==$name && $result['password'] == $pass) {
        header('Location: adminProfile.php');
        exit();
    } else {
        echo "<script>alert('Invalid Name or Password'); window.location.href='adminSignIn.php';</script>";
    }
}
?>
