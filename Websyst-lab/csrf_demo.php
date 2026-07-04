<?php

session_start();

/*
Generate CSRF Token
*/

if (!isset($_SESSION['token'])) {

    $_SESSION['token'] = bin2hex(random_bytes(32));

}

$message = "";

/*
Validate Form Submission
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        isset($_POST['token']) &&
        hash_equals(
            $_SESSION['token'],
            $_POST['token']
        )
    ) {

        $name = htmlspecialchars(
            $_POST['name'],
            ENT_QUOTES,
            'UTF-8'
        );

        $message =
            "Form submitted successfully!<br><br>" .
            "Welcome, <b>$name</b>";

    } else {

        $message =
            "<span style='color:red;'>
            CSRF Token Invalid!
            Possible CSRF Attack.
            </span>";

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<title>CSRF Protection Demo</title>

<style>

body{

    font-family:Arial;
    width:600px;
    margin:40px auto;

}

input{

    width:100%;
    padding:10px;

}

button{

    padding:10px 20px;

}

.box{

    margin-top:20px;
    border:1px solid #ccc;
    padding:15px;

}

</style>

</head>

<body>

<h2>Task 3 - CSRF Protection</h2>

<form method="POST">

<input
type="text"
name="name"
placeholder="Enter your name"
required>

<input
type="hidden"
name="token"
value="<?php echo $_SESSION['token']; ?>"

<br><br>

<button type="submit">

Submit

</button>

</form>

<div class="box">

<?php

echo $message;

?>

</div>

</body>

</html>