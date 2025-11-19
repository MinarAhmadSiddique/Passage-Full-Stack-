<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    

    try {
        $db = new PDO('sqlite:users.sqlite');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $db->prepare("DELETE FROM users WHERE name = :username");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        $dbTickets = new PDO('sqlite:tickets.sqlite');
        $dbTickets->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmtTickets = $dbTickets->prepare("DELETE FROM tickets WHERE userID = :userID");
        $stmtTickets->bindValue(':userID', $_SESSION['id'], PDO::PARAM_INT);
        $stmtTickets->execute();

        session_unset();
        session_destroy();
        setcookie("user_session", "", time() - 3600, "/");

        echo "<script>
            alert('Account deleted successfully. We hope to see you again!');
            window.location.href='index.html';
        </script>";

    } catch (PDOException $e) {
        echo "<script>
            alert('Error deleting account: " . addslashes($e->getMessage()) . "');
            window.location.href='userprofile.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Invalid request method.');
        window.location.href='userprofile.php';
    </script>";
}
?>