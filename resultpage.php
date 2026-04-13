<?php 
    session_start();
    require_once"logic.php";
    if (!isset($_SESSION["password"])) {
        header("Location: ./index.php");
    }
    $password = $_SESSION["password"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La tua password</title>
</head>
<body>
    <div class="mt-5 text-center">
            <h1>La tua password è:</h5> 
            <p>
                <?php if (isset($password)) {
                    echo($password);
                    } ?>
            </p>       
        </div>
</body>
</html>