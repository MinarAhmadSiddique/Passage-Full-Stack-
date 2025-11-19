<?php
if($_SERVER['REQUEST_METHOD']=="POST"){

    try {
     $number       = $_POST['number'];
    $airline      = $_POST['airline'];
    $destination  = $_POST['destination'];
    $schdeparture = $_POST['schdeparture'];
    $estdeparture = $_POST['estdeparture'];
    $status       = $_POST['status'];
    $gate         = $_POST['gate'];
    $terminal     = $_POST['terminal'];
    $model        = $_POST['planemodel'];
    $remarks      = $_POST['remarks'];

        $db = new PDO('sqlite:flightStatus.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        
        $query = $db->prepare("INSERT INTO flightStatus 
            (FlightNumber, Airline, Destination, SchDeparture, EstDeparture, Status, Gate, Terminal, PlaneModel, Remarks) 
            VALUES (:number, :airline, :destination, :schdeparture, :estdeparture, :status, :gate, :terminal, :model, :remarks)");

        $query->bindValue(':number', $number);
        $query->bindValue(':airline', $airline);
        $query->bindValue(':destination', $destination);
        $query->bindValue(':schdeparture', $schdeparture);
        $query->bindValue(':estdeparture', $estdeparture);
        $query->bindValue(':status', $status);
        $query->bindValue(':gate', $gate);
        $query->bindValue(':terminal', $terminal);
        $query->bindValue(':model', $model);
        $query->bindValue(':remarks', $remarks);

        $query->execute();

    
    echo "<script>
            alert('Flight Added Successfully');
            window.location.href='adminProfile.php';
          </script>";
} catch (PDOException $e) {
    echo "<script>
            alert('Failed to Add Flight: " . addslashes($e->getMessage()) . "');
            window.location.href='adminProfile.php';
          </script>";
}


}
?>