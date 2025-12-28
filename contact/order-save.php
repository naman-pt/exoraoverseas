<?php
// DB Connection
$conn = new mysqli("localhost", "root", "", "exora");

if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $spice = $_POST['spices'];
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $country = $_POST['country'];
    $state = $_POST['state'];
    $city = $_POST['city'];
    $street = $_POST['street'];
    $postal = $_POST['postal_code'];
    $note = $_POST['note'];

    $sql = "INSERT INTO orders (spice, first_name, last_name, email, phone, country, state, city, street, postal_code, note)
            VALUES ('$spice', '$first', '$last', '$email', '$phone', '$country', '$state', '$city', '$street', '$postal', '$note')";

    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "DB Error: " . $conn->error;
    }
}
?>
