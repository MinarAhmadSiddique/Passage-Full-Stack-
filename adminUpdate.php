<?php
if ($_SERVER['REQUEST_METHOD'] === "POST") {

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

    if (empty($number)) {
        die("Flight number is required.");
    }

    $db = new PDO('sqlite:flightStatus.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $fields = [];
    $params = [];

    if (!empty($airline)) {
        $fields[] = "Airline = :airline";
        $params[':airline'] = $airline;
    }
    if (!empty($destination)) {
        $fields[] = "Destination = :destination";
        $params[':destination'] = $destination;
    }
    if (!empty($schdeparture)) {
        $fields[] = "SchDeparture = :schdeparture";
        $params[':schdeparture'] = $schdeparture;
    }
    if (!empty($estdeparture)) {
        $fields[] = "EstDeparture = :estdeparture";
        $params[':estdeparture'] = $estdeparture;
    }
    if (!empty($status)) {
        $fields[] = "Status = :status";
        $params[':status'] = $status;
    }
    if (!empty($gate)) {
        $fields[] = "Gate = :gate";
        $params[':gate'] = $gate;
    }
    if (!empty($terminal)) {
        $fields[] = "Terminal = :terminal";
        $params[':terminal'] = $terminal;
    }
    if (!empty($model)) {
        $fields[] = "PlaneModel = :model";
        $params[':model'] = $model;
    }
    if (!empty($remarks)) {
        $fields[] = "Remarks = :remarks";
        $params[':remarks'] = $remarks;
    }

    if (count($fields) > 0) {
        $sql = "UPDATE flightStatus SET " . implode(", ", $fields) . " WHERE FlightNumber = :number";
        $params[':number'] = $number;

        $query = $db->prepare($sql);
        $query->execute($params);

        echo "<script>window.location.href='adminProfile.php';
        alert('Flight Updated');</script>";
    } else {
        echo "<script>window.location.href='adminProfile.php';
        alert('Invalid Request');</script>";
    }
}
?>