<?php

// <!-- abhishekdilip1234gmail.com -->

$result = "";

try {

    $json = file_get_contents("http://localhost/mini-api/api/greet.php?name=Abhishek");

    if ($json === false) {
        throw new Exception("API Error");
    }

    $data = json_decode($json, true);

    if (!$data) {
        throw new Exception("Invalid JSON");
    }

    $result = htmlspecialchars($data["message"]);

} catch (Exception $e) {

    $result = "Error: " . htmlspecialchars($e->getMessage());

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Mini API</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Mini API Project</h1>

<h2><?php echo $result; ?></h2>

</body>
</html>