<?php include("../controllers/LoginController.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../views/public/main.css">
    <title>Log-in</title>
</head>
<body>
    <!-- Views show up -->
    <?php
        $LoginController = new LoginController();
        echo $LoginController->prompt_out();
    ?>
</body>
</html>