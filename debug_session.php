<?php
session_start();
echo "<h1>Session Debug Information</h1>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . session_status() . "\n";
echo "Session Data:\n";
print_r($_SESSION);
echo "</pre>";


try {
    $db = new PDO('sqlite:users.sqlite');
    echo "<h2>Users in Database:</h2>";
    $users = $db->query("SELECT id, name, email FROM users")->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($users);
    echo "</pre>";
} catch(Exception $e) {
    echo "Users DB Error: " . $e->getMessage();
}
?>