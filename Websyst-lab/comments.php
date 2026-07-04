<?php

$comment = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $comment = $_POST["comment"];

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>XSS Demo</title>

    <style>

        body{

            font-family:Arial;

            width:600px;

            margin:50px auto;

        }

        textarea{

            width:100%;

            height:120px;

        }

        .box{

            margin-top:20px;

            padding:15px;

            border:1px solid #ccc;

            background:#f5f5f5;

        }

    </style>

</head>

<body>

<h2>Task 2 - Cross-Site Scripting (XSS)</h2>

<form method="POST">

<textarea
name="comment"
placeholder="Write a comment..."></textarea>

<br><br>

<button type="submit">

Submit Comment

</button>

</form>

<hr>

<h3>Vulnerable Output</h3>

<div class="box">

<?php

echo $comment;

?>

</div>

<hr>

<h3>Secure Output (Escaped)</h3>

<div class="box">

<?php

echo htmlspecialchars(
    $comment,
    ENT_QUOTES,
    'UTF-8'
);

?>

</div>

</body>
</html>