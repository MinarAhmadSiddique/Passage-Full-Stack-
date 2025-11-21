<!DOCTYPE html>
<html>
<head>
    <title>Welcome to Admin Profile</title>
    <style>
         body {
            margin: 0;
            font-family: Arial, sans-serif;
           background-image: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1920&q=80');


         background-size: cover;
            background-position: center;
            background-attachment: fixed;
            backdrop-filter: blur(2px);
        }

        .container {
            width: 900px;
            margin: 30px auto;
            background: rgba(0, 0, 0, 0.65);
            color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.6);
        }

        h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 20px;
        }

        form {
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
        }

        input {
            width: 98%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            margin-bottom: 10px;
            background: rgba(255, 255, 255, 0.85);
        }

        button {
            padding: 10px 20px;
            background: #00bfff;
            border: none;
            color: black;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0099cc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: rgba(255, 255, 255, 0.90);
            color: black;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }

        th {
            background: #00bfff;
            color: black;
            font-weight: bold;
        }

        tr:hover {
            background: rgba(0, 0, 0, 0.08);
        }

        .logout-button {
    display: inline-block;
    align-items: center;
    padding: 10px 20px;
    background-color: #ff4b5c; 
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s;
}

.logout-button:hover {
    background-color: #ff1f3a;
}
    </style>
</head>

<body>
<div class="container">

<h1>Admin Profile</h1>

<form action="adminUpdate.php" method="POST">

<h3 style="color:Red;">Update Flight</h3>
    <label>Flight Number:</label>
    <input type="text" name="number" required>

    <label>Airline:</label>
    <input type="text" maxlength="15" name="airline">

    <label>Destination:</label>
    <input type="text" maxlength="15" name="destination">

    <label>Schedule Departure:</label>
    <input type="text" maxlength="15" name="schdeparture">

    <label>Estimated Departure:</label>
    <input type="text" maxlength="15" name="estdeparture">

    <label>Status:</label>
    <input type="text" maxlength="15" name="status">

    <label>Gate:</label>
    <input type="text" maxlength="15" name="gate">

    <label>Terminal:</label>
    <input type="text" maxlength="15" name="terminal">

    <label>Plane Model:</label>
    <input type="text" maxlength="15" name="planemodel">

    <label>Remarks:</label>
    <input type="text" maxlength="15" name="remarks">

    <button type="submit">Update</button>
</form>

<form action="adminAdd.php" method="POST">

<h3 style="color:Red;">Add Flight</h3>
    <label>Flight Number:</label>
    <input type="text" name="number" required>

    <label>Airline:</label>
    <input type="text" maxlength="15" name="airline" required>

    <label>Destination:</label>
    <input type="text" maxlength="15" name="destination" required>

    <label>Schedule Departure:</label>
    <input type="text" maxlength="15" name="schdeparture" required>

    <label>Estimated Departure:</label>
    <input type="text" maxlength="15" name="estdeparture" required>

    <label>Status:</label>
    <input type="text" maxlength="15" name="status" required>

    <label>Gate:</label>
    <input type="text" maxlength="15" name="gate" required>

    <label>Terminal:</label>
    <input type="text" maxlength="15" name="terminal" required>

    <label>Plane Model:</label>
    <input type="text" maxlength="15" name="planemodel" required>

    <label>Remarks:</label>
    <input type="text" maxlength="15" name="remarks" required>

    <button type="submit">Add</button>
</form>

<form action="adminDelete.php" method="POST">
    <label>Flight Number:</label>
    <input type="text" name="number" maxlength="15" required>
    <button type="submit">Delete</button>
</form>


<table>
    <thead>
    <tr>
        <th>Flight Number</th>
        <th>Airline</th>
        <th>Destination</th>
        <th>Scheduled Departure</th>
        <th>Estimated Departure</th>
        <th>Status</th>
        <th>Gate</th>
        <th>Terminal</th>
        <th>Plane Model</th>
        <th>Remarks</th>
    </tr>
    </thead>
    <tbody>

<?php
$db=new PDO('sqlite:flightStatus.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

$query=$db->prepare("SELECT * FROM flightStatus");
$query->execute();

while($result=$query->fetch(PDO::FETCH_ASSOC)){
    echo "<tr>";
    echo "<td>".$result['FlightNumber']."</td>";
    echo "<td>".$result['Airline']."</td>";
    echo "<td>".$result['Destination']."</td>";
    echo "<td>".$result['SchDeparture']."</td>";
    echo "<td>".$result['EstDeparture']."</td>";
    echo "<td>".$result['Status']."</td>";
    echo "<td>".$result['Gate']."</td>";
    echo "<td>".$result['Terminal']."</td>";
    echo "<td>".$result['PlaneModel']."</td>";
    echo "<td>".$result['Remarks']."</td>";
    echo "</tr>";
}
?>

    </tbody>
</table>
<br>
<a href="logout.php" class="logout-button">Log Out</a>
<a href="feeds.php" class="logout-button" style="background-color:white;color:black;">Check Feeds</a>
</div>
</body>
</html>
