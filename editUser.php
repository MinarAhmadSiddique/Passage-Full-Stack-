
<?php
session_start();
$id=$_SESSION['user_id'];

$db=new PDO('sqlite:users.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

$querry=$db->prepare("SELECT * FROM users WHERE id=:iid");
$querry->bindValue(':iid',$id);
$querry->execute();

$result=$querry->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<head>
    <title>Edit User Information - Passage</title>

    <style>
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=80') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.4);
            z-index: 0;
        }

        .container {
            position: relative; 
            z-index: 1;
            width: 570px;
            max-width: 95%;
            margin: 50px auto;
            padding: 30px;
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            animation: fadeIn 1s ease-in-out;
        }

        /* Fade-in animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px);}
            to { opacity: 1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #007BFF;
            letter-spacing: 1px;
        }

        form {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }

        input[type="text"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            padding: 12px 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 12px;
            font-size: 15px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 8px rgba(0,123,255,0.5);
        }

        button {
            padding: 10px 20px;
            background-color: #007BFF;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #f7f7f7;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            animation: fadeIn 1s ease-in-out;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            font-size: 15px;
            word-wrap: break-word;
        }

        td:first-child {
            font-weight: bold;
            color: #007BFF;
        }

        tr:last-child td {
            border-bottom: none;
        }

      
        @media (max-width: 500px) {
            .container {
                width: 90%;
                padding: 20px;
            }

            table {
                display: block;
                overflow-x: auto;
            }
        }
        .return-btn {
    display: inline-block;
    padding: 10px 20px;
    margin-top: 20px;
    background-color: #04fd53ff;
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 8px;
    transition: 0.3s;
}

.return-btn:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}
    </style>
</head>


<body>

<div class="container">

<form action="editUserProcess.php" method="POST">
    <label>New Username: </label>
    <input type="text" name="name" maxlength="15" required>
    <button type="submit">Update Username</button>
</form>

<form action="editUserProcess.php" method="POST">
    <label>New Password: </label>
    <input type="password" name="password" maxlength="15" required>
    <button type="submit">Update Password</button>
</form>

<form action="editUserProcess.php" method="POST">
    <label>New City: </label>
    <input type="text" name="city" maxlength="10" required>
    <button type="submit">Update City</button>
</form>

<form action="editUserProcess.php" method="POST">
    <label>New State: </label>
    <input type="text" name="state" maxlength="10" required>
    <button type="submit">Update State</button>
</form>

<form action="editUserProcess.php" method="POST">
    <label>New Zip: </label>
    <input type="number" name="zip" maxlength="10" required>
    <button type="submit">Update Zip</button>
</form>

<a href="userprofile.php" class="return-btn">Return</a>


<br><br>

<?php

echo "<table>";
echo "<tr><td>Username: ".htmlspecialchars($result['name'])."</td></tr>";
echo "<tr><td>Password: ".htmlspecialchars($result['password'])."</td></tr>";
echo "<tr><td>City: ".htmlspecialchars($result['city'])."</td></tr>";
echo "<tr><td>State: ".htmlspecialchars($result['state'])."</td></tr>";
echo "<tr><td>Zip: ".htmlspecialchars($result['zip'])."</td></tr>";
echo "</table>";
?>

</div>

</body>
</html>
