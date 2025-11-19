<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ticketID'])) {
    $ticketID = (int)$_POST['ticketID'];

    try {
        
        $dbTickets = new PDO('sqlite:tickets.sqlite');
        $dbTickets->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $dbTickets->prepare("DELETE FROM tickets WHERE id = :ticketID");
        $stmt->bindValue(':ticketID', $ticketID, PDO::PARAM_INT);
        $stmt->execute();

        
        $dbAirports = new PDO('sqlite:airports.sqlite');
        $dbAirports->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmtAirport = $dbAirports->prepare("DELETE FROM airports WHERE ticketID = :ticketID");
        $stmtAirport->bindValue(':ticketID', $ticketID, PDO::PARAM_INT);
        $stmtAirport->execute();

        echo "<script>
            alert('Ticket cancelled successfully!');
            window.location.href='tickets.php';
        </script>";

    } catch (PDOException $e) {
        echo "<script>
            alert('Error cancelling ticket: " . addslashes($e->getMessage()) . "');
            window.location.href='tickets.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Invalid request.');
        window.location.href='tickets.php';
    </script>";
}
?>