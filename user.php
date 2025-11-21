<!DOCTYPE html>
<html>
<head>
    <title>User</title>
    <style>
        /* Background image for the whole page */
        body {
            font-family: Arial, sans-serif;
            background: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1350&q=80') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #fff;
        }

        /* Form styling */
        form {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 20px;
            margin: 30px auto;
            width: 500px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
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

        /* Table styling */
        table {
            width: 500px;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: rgba(0, 0, 0, 0.7);
            color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #343a40;
        }

        tr:nth-child(even) {
            background-color: rgba(255,255,255,0.1);
        }

        /* Page heading spacing */
        h1 {
            text-align: center;
            margin-top: 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
        }
    </style>
</head>
<body>

<h1>User Search & Feedback</h1>

<!-- Search Form -->
<form action="" method="POST">
    <label>Name:</label>
    <input type="text" name="name" maxlength="15" required>
    <button type="submit">Search</button>
</form>

<!-- Search Results Table -->
<table>
    <tr>
        <th>Names</th>
    </tr>
<?php
if($_POST['name']??""){
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $name=$_POST['name'];

        if(!empty($name)){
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

                $query=$db->prepare("SELECT * FROM names WHERE name=:nname");
                $query->bindValue(':nname',$name);
                $query->execute();

                $found=false;
                while($result=$query->fetch(PDO::FETCH_ASSOC)){
                    echo "<tr><td>".$result['name']." [Name Found]</td></tr>";
                    $found=true;
                }
                if(!$found){
                    echo "<tr><td>No matching name found</td></tr>";
                }
            }catch(PDOException $e){
                echo "<tr><td>Database Error</td></tr>";
            }
        }
    }
}
?>
</table>

<!-- Feedback Form -->
<form action="feeds.php" method="POST">
    <label>Name:</label>
    <input type="text" name="fname" maxlength="15" required>
    <label>E-mail:</label>
    <input type="email" name="email" maxlength="40" required>
    <label>Feedback:</label>
    <textarea rows="10" cols="70" name="feed" placeholder="Type Your Feedback..." maxlength="250" required></textarea>
    <button type="submit">Send Feedback</button>
</form>

</body>
</html>
