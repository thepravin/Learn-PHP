<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database</title>
</head>
<body>
    <h1>Welcome to database</h1>
    <p>
        <?php 
            $servername =  'db';
            $username = 'root';
            $password = '21141217';
            $dbname = 'learndb';

            $connection = new mysqli($servername, $username, $password, $dbname);

            if($connection->connect_error){
                die('Connection Failed : '. $connection->connect_error);
            }

            echo 'Connection Successfully !!!';

        ?>
    </p>
</body>
</html>