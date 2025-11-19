<?php
if($_SERVER['REQUEST_METHOD']=="POST"){
    $number=$_POST['number'];

    $db=new PDO('sqlite:flightStatus.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $querry=$db->prepare("DELETE FROM flightStatus WHERE FlightNumber=:nnumber");
    $querry->bindValue(':nnumber',$number);
    $querry->execute();


    if($querry->rowCount() > 0){
     echo "<script>
                alert('Flight Deleted');
                window.location.href='adminProfile.php';
              </script>";
    }else{
         echo "<script>
                alert('Invalid Request');
                window.location.href='adminProfile.php';
              </script>";
    }
}
?>