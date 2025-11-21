<?php

$db = new PDO('sqlite:feeds.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec("CREATE TABLE IF NOT EXISTS feeds(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    feed TEXT NOT NULL
)");


if($_POST['fname']??""){
    $name = trim($_POST['fname']);
    $email = trim($_POST['email']);
    $feed = trim($_POST['feed']);

    if(!empty($name) && !empty($email) && !empty($feed) && filter_var($email, FILTER_VALIDATE_EMAIL)){
        $name = htmlspecialchars(stripslashes($name));
        $feed = htmlspecialchars(stripslashes($feed));

        $query = $db->prepare("INSERT INTO feeds(name,email,feed) VALUES(:nname,:eemail,:ffeed)");
        $query->bindValue(':nname',$name);
        $query->bindValue(':eemail',$email);
        $query->bindValue(':ffeed',$feed);
        $query->execute();
    } else {
        header('Location:user.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
     
        body {
            font-family: Arial, sans-serif;
            background: url('https://images.unsplash.com/photo-1601597117054-8272de61d9a7?auto=format&fit=crop&w=1350&q=80') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #fff;
        }

        h1 {
            text-align: center;
            margin-top: 30px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
        }

      
        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: rgba(0, 0, 0, 0.7);
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background-color: #343a40;
            color: #fff;
            font-size: 16px;
        }

        tr:nth-child(even) {
            background-color: rgba(255,255,255,0.1);
        }

       
        form {
            width: 400px;
            margin: 30px auto;
            padding: 20px;
            background-color: rgba(0,0,0,0.7);
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: none;
            font-size: 14px;
        }

        button {
            margin-top: 15px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #28a745;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #218838;
        }


        @media (max-width: 600px){
            table, form {
                width: 90%;
            }
        }
    </style>
</head>
<body>

<h1 style="color:red;">Admin Panel - Feedbacks</h1>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Feedback</th>
    </tr>
    <?php
    $query = $db->prepare("SELECT * FROM feeds");
    $query->execute();
    while($result=$query->fetch(PDO::FETCH_ASSOC)){
        echo "<tr>";
        echo "<td>".$result['name']."</td>";
        echo "<td>".$result['email']."</td>";
        echo "<td>".$result['feed']."</td>";
        echo "</tr>";
    }
    ?>
</table>


<form action="add.php" method="POST">
    <label>Name:</label>
    <input type="text" name="name" maxlength="15" required>
    <button type="submit">Add Name</button>
</form>

</body>
</html>
