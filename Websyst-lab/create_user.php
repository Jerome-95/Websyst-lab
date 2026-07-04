<?php

require 'db.php';

$username = "admin";
$password = "Secret123";

/*
Encrypt the password
*/

$hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

/*
Prepared Statement
*/

$stmt = $pdo->prepare(
    "INSERT INTO users(username,password_hash)
     VALUES(?,?)"
);

$stmt->execute([
    $username,
    $hash
]);

echo "<h2>User Created Successfully</h2>";

echo "Username : admin<br>";

echo "Password : Secret123";
?>