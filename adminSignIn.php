<?php
$db=new PDO('sqlite:admins.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

$createQuerry="
CREATE TABLE IF NOT EXISTS admins(
name TEXT NOT NULL,
password TEXT NOT NULL
)";

$db->exec($createQuerry);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In</title>
    <style>
        /* Full-page background */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('https://images.unsplash.com/photo-1581091870621-3ef3f6d2d4cb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        /* Form container */
        .login-container {
            background: rgba(0, 0, 0, 0.7);
            padding: 3rem 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h1 {
            margin-bottom: 2rem;
            color: #fbbf24;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            background: rgba(255,255,255,0.9);
            color: #333;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
        }

        button {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            background-color: #2563eb;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background-color: #1e40af;
        }

        @media(max-width: 480px) {
            .login-container {
                padding: 2rem 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Admin Sign In</h1>
        <form action="adminProcess.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="name" maxlength="10" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" maxlength="15" required>

            <button type="submit">Log In</button>
        </form>
    </div>
</body>
</html>
