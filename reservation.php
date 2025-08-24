<?php
require "header.php";
//require "./auth/authregistration.php";
// require "../conn/conn.php";


$place = $date = $members = "";
$placeErr = $dateErr = $membersErr = "";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   
    <section class="book-form" id="book-form">

        <form action="./auth/authreservation.php" method="POST">
            <input type="text" name="place" id="">
            <input type="date" name="date" id="">
            <input type="number" name="members" id="">
            <input type="submit" value="Submit Reservation">
        </form>

    </section> 
</body>
</html>

<?php
require "footer.php";