<?php
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name=$_POST['name'];

    if(empty($name)){
        exit();
    }else{
        $name=trim($name);
        $name=stripslashes($name);
        $name=htmlspecialchars($name);

        $db=new PDO('sqlite:names.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        try{
            $createQuery="
            CREATE TABLE IF NOT EXISTS names(
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT UNIQUE
            )";

            $db->exec($createQuery);

           $querry=$db->prepare("INSERT INTO names(name) VALUES(:nname)");
            $querry->bindValue(':nname',$name);
            $querry->execute();
            
            echo "<script>
            window.location.href='admin.php';
            alert('Name added');</script>";
            
        
        }catch(PDOException $e){
            echo "Database Error";
        }
    }
}
    ?>