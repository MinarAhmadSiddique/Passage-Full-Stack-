<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){

       $name=$_POST['name']??"";

    $pass=$_POST['password']??"";
   

    $city=$_POST['city']??"";

    $state=$_POST['state']??"";
    $zip=$_POST['zip']??"";

    if(!empty($name)||!empty($pass)||!empty($city)||!empty($state)||!empty($zip)){

    session_start();
    $id=$_SESSION['user_id']??null;
    $pass = trim($pass);
    $pass= htmlspecialchars($pass);
    $pass = stripslashes($pass);
    $hashedpass = password_hash($pass, PASSWORD_DEFAULT);
 
    
    if(!empty($name)){
        $db=new PDO('sqlite:users.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $querry=$db->prepare("UPDATE users SET name=:name WHERE id=:id");
        $querry->bindValue(':name',$name);
        $querry->bindValue(':id',$id);
        $result=$querry->execute();

        if($result){
            echo "<script>
            window.location.href='editUser.php';
            alert('User Information Updated');</script>";
        }
    }

    if(!empty($pass)){
        $db=new PDO('sqlite:users.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $querry=$db->prepare("UPDATE users SET password=:password WHERE id=:id");
        $querry->bindValue(':password',$hashedpass);
        $querry->bindValue(':id',$id);
        $result=$querry->execute();

        if($result){
            echo "<script>
            window.location.href='editUser.php';
            alert('User Information Updated');</script>";
        }
    }

    if(!empty($city)){
        $db=new PDO('sqlite:users.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $querry=$db->prepare("UPDATE users SET city=:ccity WHERE id=:id");
        $querry->bindValue(':ccity',$city);
        $querry->bindValue(':id',$id);
        $result=$querry->execute();

        if($result){
            echo "<script>
            window.location.href='editUser.php';
            alert('User Information Updated');</script>";
        }
    }

    if(!empty($state)){
        $db=new PDO('sqlite:users.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $querry=$db->prepare("UPDATE users SET state=:sstate WHERE id=:id");
        $querry->bindValue(':sstate',$state);
        $querry->bindValue(':id',$id);
        $result=$querry->execute();

        if($result){
            echo "<script>
            window.location.href='editUser.php';
            alert('User Information Updated');</script>";
        }
    }

    if(!empty($zip)){
        $db=new PDO('sqlite:users.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $querry=$db->prepare("UPDATE users SET zip=:zzip WHERE id=:id");
        $querry->bindValue(':zzip',$zip);
        $querry->bindValue(':id',$id);
        $result=$querry->execute();

        if($result){
            echo "<script>
            window.location.href='editUser.php';
            alert('User Information Updated');</script>";
        }
    }
}

header('Location:editUser.php');
}

?>