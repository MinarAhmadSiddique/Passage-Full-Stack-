<?php
// Start session at the VERY TOP of the file
session_start();

// Enhanced session check
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("Location: signin.html");
    exit();
}

 $user_id = $_SESSION['user_id'];

// Verify user exists in database
try {
    $db = new PDO('sqlite:users.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

   
    $queryUser = $db->prepare("SELECT * FROM users WHERE id = :id");
    $queryUser->bindValue(':id', $user_id);
    $queryUser->execute();

    $user = $queryUser->fetch(PDO::FETCH_ASSOC);

    if(!$user) {
        // User doesn't exist in database, destroy session
        session_destroy();
        header("Location: signin.html");
        exit();
    }

} catch(PDOException $e) {
    // Continue with session data if database fails
    $user = $_SESSION;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Passage Airlines</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
            min-height: 100vh;
            color: #fff;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.7);
            min-height: 100vh;
            width: 100%;
            padding: 2rem 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .profile-container {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            max-width: 600px;
            width: 100%;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            text-align: center;
            margin-bottom: 2rem;
        }

        .profile-container h2 {
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .profile-info {
            text-align: left;
            margin-bottom: 2rem;
            background: rgba(255,255,255,0.1);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .profile-info h3 {
            color: #fbbf24;
            margin-bottom: 1rem;
            font-size: 1.4rem;
            text-align: center;
            border-bottom: 2px solid #fbbf24;
            padding-bottom: 0.5rem;
        }

        .profile-info h4 {
            color: #e5e7eb;
            margin: 1rem 0;
            font-size: 1.1rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
        }

        .profile-info h4 span {
            color: #fff;
            font-weight: normal;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            text-align: center;
        }

        .btn:hover {
            background-color: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        .btn-danger {
            background-color: #dc2626;
        }

        .btn-danger:hover {
            background-color: #b91c1c;
        }

        .btn-success {
            background-color: #059669;
        }

        .btn-success:hover {
            background-color: #047857;
        }

        .wrapper {
            text-align: center;
            margin-top: 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            max-width: 600px;
            width: 100%;
        }

        .logout-section {
            background: rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .logout-section h4 {
            color: #fbbf24;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-container {
                padding: 1.5rem;
                margin: 1rem;
            }

            .action-buttons {
                grid-template-columns: 1fr;
            }

            .btn {
                width: 100%;
            }

            .profile-info h4 {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .overlay {
                padding: 1rem 0.5rem;
            }

            .profile-container {
                padding: 1rem;
            }

            .profile-info {
                padding: 1rem;
            }

            .profile-info h4 {
                font-size: 1rem;
            }

            .profile-container h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="profile-container">
            <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>! ✈️</h2>
            
            <div class="profile-info">
                <h3>Your Profile Information</h3>
                <h4>City: <span><?php echo htmlspecialchars($user['city']); ?></span></h4>
                <h4>State: <span><?php echo htmlspecialchars($user['state']); ?></span></h4>
                <h4>Zip Code: <span><?php echo htmlspecialchars($user['zip']); ?></span></h4>
                <h4>Email: <span><?php echo htmlspecialchars($user['email']); ?></span></h4>
                <h4>Member Since: <span><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span></h4>
            </div>

            <div class="action-buttons">
                <a href="reservation.php" class="btn">📅 Book Flight</a>
                <a href="tickets.php" class="btn">🎫 My Tickets</a>
                <a href="flightstatus.php" class="btn">✈️ Flight Status</a>
            </div>
        </div>

        <div class="wrapper">
            <div class="logout-section">
                <h4>Account Management</h4>
                <a href="logout.php" class="btn btn-danger" onclick="return confirm('Are you sure you want to logout?');">🚪 Logout</a>
                <form action="deleteacc.php" method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');" style="margin-top: 10px;">
                    <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['name']); ?>">
                    <button type="submit" class="btn btn-danger">🗑️ Delete Account</button>
                </form>
            
 <form action="editUser.php" method="POST" style="margin-top: 10px;">
                    <button type="submit" class="btn btn-danger">Edit Account</button>

                </form>
                <br>
                   <a href="user.php" class="btn" style="background-color:white;color:black;">Feeds</a>
            </div>
        </div>
    </div>

    <script>
       
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

          
            const profileContainer = document.querySelector('.profile-container');
            profileContainer.style.opacity = '0';
            profileContainer.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                profileContainer.style.transition = 'all 0.5s ease';
                profileContainer.style.opacity = '1';
                profileContainer.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>