<?php

session_start();


if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("Location: signin.html");
    exit();
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tickets - Passage Airlines</title>
    <style>
       
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80') no-repeat center center/cover;
            min-height: 100vh;
            color: #fff;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .header h1 {
            font-size: clamp(2rem, 5vw, 3rem);
            color: #fbbf24;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 1.2rem;
            color: #d1d5db;
            opacity: 0.9;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
            border: none;
            cursor: pointer;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.6);
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
        }

        .tickets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .ticket {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
        }

        .ticket:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }

        .ticket::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .ticket:hover::before {
            transform: translateX(100%);
        }

        .ticket-content {
            position: relative;
            z-index: 1;
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(251, 191, 36, 0.5);
        }

        .ticket h3 {
            font-size: 1.4rem;
            color: #fbbf24;
            margin: 0;
        }

        .ticket-id {
            background: rgba(251, 191, 36, 0.2);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .ticket-info {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .info-label {
            color: #fbbf24;
            font-weight: 600;
            min-width: 120px;
        }

        .info-value {
            text-align: right;
            flex: 1;
            color: #fff;
        }

        .airport-section {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1rem;
            border-left: 4px solid #fbbf24;
        }

        .airport-section h4 {
            color: #fbbf24;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1.5rem;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.6);
            background: linear-gradient(135deg, #b91c1c, #991b1b);
        }

        .no-tickets {
            text-align: center;
            font-size: 1.3rem;
            margin-top: 3rem;
            opacity: 0.8;
            grid-column: 1 / -1;
            background: rgba(255,255,255,0.1);
            padding: 3rem;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }

        .no-tickets a {
            color: #fbbf24;
            text-decoration: none;
            font-weight: bold;
            margin-top: 1rem;
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: rgba(251, 191, 36, 0.2);
            border-radius: 50px;
            transition: all 0.3s ease;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .no-tickets a:hover {
            background: rgba(251, 191, 36, 0.3);
            transform: translateY(-2px);
        }

        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 0.5rem;
        }

        .status-confirmed {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .tickets-grid {
                grid-template-columns: 1fr;
            }

            .ticket {
                padding: 1.5rem;
            }

            .info-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.3rem;
            }

            .info-value {
                text-align: left;
            }

            .ticket-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem 0.5rem;
            }

            .ticket {
                padding: 1.2rem;
            }

            .ticket h3 {
                font-size: 1.2rem;
            }

            .header h1 {
                font-size: 1.8rem;
            }

            .back-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Animation for new tickets */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ticket {
            animation: slideIn 0.6s ease-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="userprofile.php" class="back-btn">
            <span>←</span> Back to Profile
        </a>
        
        <div class="header">
            <h1>🎫 Your Flight Tickets</h1>
            <p>Manage and view all your flight reservations</p>
        </div>
        
        <div class="tickets-grid">
            <?php
            try {
               
                $dbTickets = new PDO('sqlite:tickets.sqlite');
                $dbTickets->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
              
                $createTicketsTable = "
                CREATE TABLE IF NOT EXISTS tickets(
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    userID INTEGER NOT NULL,
                    departCity TEXT NOT NULL,
                    destination TEXT NOT NULL,
                    passengers INTEGER NOT NULL,
                    class TEXT NOT NULL,
                    date TEXT NOT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )";
                $dbTickets->exec($createTicketsTable);

                $ticketsQuery = $dbTickets->prepare("
                    SELECT * FROM tickets 
                    WHERE userID = :userid 
                    ORDER BY created_at DESC
                ");
                $ticketsQuery->bindValue(':userid', $user_id);
                $ticketsQuery->execute();
                $tickets = $ticketsQuery->fetchAll(PDO::FETCH_ASSOC);

                if(!empty($tickets)) {
                   
                    $dbAirports = new PDO('sqlite:airports.sqlite');
                    $dbAirports->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                
                    $createAirportsTable = "
                    CREATE TABLE IF NOT EXISTS airports(
                        id INTEGER PRIMARY KEY AUTOINCREMENT,
                        ticketID INTEGER,
                        name TEXT,
                        city TEXT,
                        state TEXT,
                        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                    )";
                    $dbAirports->exec($createAirportsTable);

                    foreach($tickets as $index => $ticket) {
                       
                        $airportQuery = $dbAirports->prepare("
                            SELECT * FROM airports WHERE ticketID = :ticketID
                        ");
                        $airportQuery->bindValue(':ticketID', $ticket['id']);
                        $airportQuery->execute();
                        $airport = $airportQuery->fetch(PDO::FETCH_ASSOC);
                        
                        echo "<div class='ticket' style='animation-delay: " . ($index * 0.1) . "s'>";
                        echo "<div class='ticket-content'>";
                        
                       
                        echo "<div class='ticket-header'>";
                        echo "<h3>✈️ Flight to " . htmlspecialchars($ticket['destination']) . "</h3>";
                        echo "<div class='ticket-id'>ID: " . htmlspecialchars($ticket['id']) . "</div>";
                        echo "</div>";
                        
                       
                        echo "<div class='ticket-info'>";
                        echo "<div class='info-row'>";
                        echo "<span class='info-label'>Departure:</span>";
                        echo "<span class='info-value'>" . htmlspecialchars($ticket['departCity']) . "</span>";
                        echo "</div>";
                        
                        echo "<div class='info-row'>";
                        echo "<span class='info-label'>Destination:</span>";
                        echo "<span class='info-value'>" . htmlspecialchars($ticket['destination']) . " <span class='status-badge status-confirmed'>Confirmed</span></span>";
                        echo "</div>";
                        
                        echo "<div class='info-row'>";
                        echo "<span class='info-label'>Passengers:</span>";
                        echo "<span class='info-value'>" . htmlspecialchars($ticket['passengers']) . " person(s)</span>";
                        echo "</div>";
                        
                        echo "<div class='info-row'>";
                        echo "<span class='info-label'>Class:</span>";
                        echo "<span class='info-value'>" . htmlspecialchars($ticket['class']) . " Class</span>";
                        echo "</div>";
                        
                        echo "<div class='info-row'>";
                        echo "<span class='info-label'>Departure Date:</span>";
                        echo "<span class='info-value'>" . htmlspecialchars($ticket['date']) . "</span>";
                        echo "</div>";
                        echo "</div>"; 
                        
                        
                        if($airport) {
                            echo "<div class='airport-section'>";
                            echo "<h4>🏢 Airport Details</h4>";
                            echo "<div class='info-row'><span class='info-label'>Airport:</span><span class='info-value'>" . htmlspecialchars($airport['name']) . "</span></div>";
                            echo "<div class='info-row'><span class='info-label'>Location:</span><span class='info-value'>" . htmlspecialchars($airport['city']) . ", " . htmlspecialchars($airport['state']) . "</span></div>";
                            echo "</div>";
                        } else {
                            echo "<div class='airport-section'>";
                            echo "<h4>🏢 Airport Details</h4>";
                            echo "<div class='info-row'><span class='info-label'>Status:</span><span class='info-value'>Airport assignment pending</span></div>";
                            echo "</div>";
                        }
                        
                      
                        echo "<form method='POST' action='delete_ticket.php'>";
                        echo "<input type='hidden' name='ticketID' value='" . $ticket['id'] . "'>";
                        echo "<button type='submit' class='btn-danger' onclick='return confirm(\"Are you sure you want to cancel this ticket? This action cannot be undone.\")'>";
                        echo "❌ Cancel Ticket";
                        echo "</button>";
                        echo "</form>";
                        echo "</div>"; 
                        echo "</div>"; 
                    }
                } else {
                    echo "<div class='no-tickets'>";
                    echo "<h3>No Tickets Found</h3>";
                    echo "<p>You haven't booked any flights yet.</p>";
                    echo "<a href='reservation.php'>Book Your First Flight →</a>";
                    echo "</div>";
                }

            } catch(PDOException $e) {
                echo "<div class='no-tickets'>";
                echo "<h3>⚠️ Error Loading Tickets</h3>";
                echo "<p>Please try again later or contact support.</p>";
                echo "</div>";
            }
            ?>
        </div>
    </div>

    <script>
      
        document.addEventListener('DOMContentLoaded', function() {
            const tickets = document.querySelectorAll('.ticket');
            
            tickets.forEach(ticket => {
                ticket.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
                
                ticket.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(-5px) scale(1)';
                });
            });

            
            const container = document.querySelector('.container');
            container.style.opacity = '0';
            
            setTimeout(() => {
                container.style.transition = 'opacity 0.8s ease';
                container.style.opacity = '1';
            }, 200);
        });
    </script>
</body>
</html>