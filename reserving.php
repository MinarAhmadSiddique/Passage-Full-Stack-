<?php
session_start();


if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    echo "<script>
        alert('Please login to book a flight');
        window.location.href = 'signin.html';
    </script>";
    exit();
}

if($_SERVER['REQUEST_METHOD']=='POST'){

    try {
        $db = new PDO('sqlite:tickets.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

       
        $createQuery = "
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
        $db->exec($createQuery);

       
        $userID = $_SESSION['user_id'];
        $departCity = trim($_POST['from']);
        $destination = trim($_POST['to']);
        $passengers = (int)$_POST['passengers'];
        $class = trim($_POST['class']);
        $date = trim($_POST['date']);

        if(empty($departCity) || empty($destination) || empty($passengers) || empty($class) || empty($date)){
            echo "<script>alert('All fields are required'); window.location.href='reservation.html';</script>";
            exit();
        }

   
        $query = $db->prepare("
        INSERT INTO tickets(userID, departCity, destination, passengers, class, date) 
        VALUES(:userID, :departCity, :destination, :passengers, :class, :date)
        ");

        $query->bindValue(':userID', $userID);
        $query->bindValue(':departCity', $departCity);
        $query->bindValue(':destination', $destination);
        $query->bindValue(':passengers', $passengers);
        $query->bindValue(':class', $class);
        $query->bindValue(':date', $date);

        if($query->execute()) {
            $ticketID = $db->lastInsertId();
            
        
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

            $city = "Queens";
            $state = "New York";
            $name1 = "JFK International Airport";
            $name2 = "LaGuardia Airport";
            $randomName = rand(0,1) ? $name1 : $name2;

            $insertAirport = $dbAirports->prepare("
            INSERT INTO airports(ticketID, name, city, state) 
            VALUES(:ticketID, :name, :city, :state)
            ");
            $insertAirport->execute([
                ':ticketID' => $ticketID,
                ':name' => $randomName,
                ':city' => $city,
                ':state' => $state
            ]);

            echo "<script>
                alert('Flight reservation successful! Your ticket has been booked.');
                window.location.href='tickets.php';
            </script>";
        } else {
            throw new Exception("Failed to create ticket");
        }

    } catch(PDOException $e) {
        echo "<script>
            alert('Database Error: " . addslashes($e->getMessage()) . "');
            window.location.href='reservation.html';
        </script>";
    }
} else {
    echo "<script>
        alert('Invalid request method.');
        window.location.href='reservation.html';
    </script>";
}
?>