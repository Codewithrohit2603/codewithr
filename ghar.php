<?php
// ghar_ki_rasoi.php

$host = "localhost";
$user = "root";
$password = "";
$database = "ghar_ki_rasoi";

// Database Connection
$conn = mysqli_connect($host, $user, $password);

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS ghar_ki_rasoi";
mysqli_query($conn, $sql);

// Select Database
mysqli_select_db($conn, $database);

// Create Table
$table = "CREATE TABLE IF NOT EXISTS orders(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
food VARCHAR(100),
quantity INT,
address TEXT,
mobile VARCHAR(20),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

mysqli_query($conn, $table);

// Insert Data
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $food = $_POST['food'];
    $quantity = $_POST['quantity'];
    $address = $_POST['address'];
    $mobile = $_POST['mobile'];

    $insert = "INSERT INTO orders(name, food, quantity, address, mobile)
    VALUES('$name','$food','$quantity','$address','$mobile')";

    mysqli_query($conn, $insert);

    echo "<script>alert('Order Placed Successfully');</script>";
}

// Fetch Orders
$data = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Ghar Ki Rasoi</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f5f5f5;
        }

        header{
            background:#ff5722;
            color:white;
            padding:20px;
            text-align:center;
            font-size:30px;
            font-weight:bold;
        }

        .container{
            width:90%;
            max-width:1100px;
            margin:auto;
            padding:20px;
        }

        .menu{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-top:20px;
        }

        .card{
            background:white;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:scale(1.03);
        }

        .card img{
            width:100%;
            height:180px;
            object-fit:cover;
        }

        .card h3{
            padding:10px;
            color:#333;
        }

        .card p{
            padding:0 10px 10px;
            color:#777;
        }

        .price{
            color:#ff5722;
            font-size:20px;
            font-weight:bold;
            padding:10px;
        }

        form{
            background:white;
            margin-top:40px;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        form h2{
            margin-bottom:20px;
            color:#333;
            text-align:center;
        }

        input, textarea, select{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:6px;
            font-size:16px;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            background:#ff5722;
            color:white;
            font-size:18px;
            border-radius:6px;
            cursor:pointer;
        }

        button:hover{
            background:#e64a19;
        }

        table{
            width:100%;
            margin-top:40px;
            border-collapse:collapse;
            background:white;
        }

        table th, table td{
            border:1px solid #ddd;
            padding:12px;
            text-align:center;
        }

        table th{
            background:#ff5722;
            color:white;
        }

    </style>
</head>

<body>

<header>
🍲 Ghar Ki Rasoi
</header>

<div class="container">

    <div class="menu">

        <div class="card">
            <img src="https://images.unsplash.com/photo-1601050690597-df0568f70950?q=80&w=1200&auto=format&fit=crop">
            <h3>Paneer Butter Masala</h3>
            <p>Delicious creamy paneer curry.</p>
            <div class="price">₹180</div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1631452180519-c014fe946bc7?q=80&w=1200&auto=format&fit=crop">
            <h3>Veg Biryani</h3>
            <p>Spicy and tasty biryani.</p>
            <div class="price">₹150</div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?q=80&w=1200&auto=format&fit=crop">
            <h3>Dosa</h3>
            <p>South Indian crispy dosa.</p>
            <div class="price">₹90</div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1606491956689-2ea866880c84?q=80&w=1200&auto=format&fit=crop">
            <h3>Chole Bhature</h3>
            <p>Punjabi special food.</p>
            <div class="price">₹120</div>
        </div>

    </div>

    <!-- Order Form -->

    <form method="POST">

        <h2>Order Food</h2>

        <input type="text" name="name" placeholder="Enter Your Name" required>

        <select name="food" required>
            <option value="">Select Food</option>
            <option>Paneer Butter Masala</option>
            <option>Veg Biryani</option>
            <option>Dosa</option>
            <option>Chole Bhature</option>
        </select>

        <input type="number" name="quantity" placeholder="Quantity" required>

        <textarea name="address" placeholder="Enter Address" required></textarea>

        <input type="text" name="mobile" placeholder="Mobile Number" required>

        <button type="submit" name="submit">Place Order</button>

    </form>

    <!-- Orders Table -->

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Food</th>
            <th>Quantity</th>
            <th>Address</th>
            <th>Mobile</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($data)){ ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['food']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['mobile']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>