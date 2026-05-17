<?php

include 'config.php';

if(isset($_POST['order'])){

$food = $_POST['food'];
$address = $_POST['address'];

$query = "INSERT INTO orders(food,address)
VALUES('$food','$address')";

mysqli_query($conn,$query);

echo "Order Placed Successfully";

}

?>

<form method="POST">

<input type="text" name="food" placeholder="Food Name">

<textarea name="address"></textarea>

<button name="order">Place Order</button>

</form>