<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bienvenue sur notre site</h1>
    <form method="post" action="">
        nom:<input type="text" name="nom">
        <input type="submit" name="ok">
    </form>
    <?php
        if($_SERVER['REQUEST_METHOD']== 'post'){
            echo "dsqfghcjkrdgfhc";
        }
    ?>
</body>
</html>