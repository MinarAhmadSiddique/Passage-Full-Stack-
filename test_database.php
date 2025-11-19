<?php
session_start();
echo "<h2>Database Test</h2>";

try {
    
    $db = new PDO('sqlite:users.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h3>Users Table:</h3>";
    $users = $db->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>" . print_r($users, true) . "</pre>";
    
    
    $dbTickets = new PDO('sqlite:tickets.sqlite');
    $dbTickets->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h3>Tickets Table:</h3>";
    $tickets = $dbTickets->query("SELECT * FROM tickets")->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>" . print_r($tickets, true) . "</pre>";
    
   
    $dbAirports = new PDO('sqlite:airports.sqlite');
    $dbAirports->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h3>Airports Table:</h3>";
    $airports = $dbAirports->query("SELECT * FROM airports")->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>" . print_r($airports, true) . "</pre>";
    
    echo "<h3>Session Data:</h3>";
    echo "<pre>" . print_r($_SESSION, true) . "</pre>";
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>