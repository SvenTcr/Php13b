<?php
require 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(!empty($username) && !empty($password)){

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hash);

        if($stmt->execute()){
            echo "Registratie succesvol! <a href='login.php'>Login hier</a>";
        } else {
            echo "Fout bij registratie.";
        }

    } else {
        echo "Vul alle velden in.";
    }
}
?>

<form method="post">
    Gebruikersnaam: <input type="text" name="username"><br>
    Wachtwoord: <input type="password" name="password"><br>
    <button type="submit">Registreren</button>
</form>