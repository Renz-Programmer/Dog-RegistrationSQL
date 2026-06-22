<?php
$conn = new mysqli("localhost", "root", "", "dog_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM dogs");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dog Records</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: linear-gradient(to right, #ff9966, #ff5e62);

            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            width: 90%;
            max-width: 900px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #ff5e62;
            color: white;
        }

        tr:hover {
            background: #f2f2f2;
        }

        .back-btn {
            display: block;
            margin: 15px auto;
            text-align: center;
            padding: 10px;
            width: 200px;
            background: #6c5ce7;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #4b4ac8;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>🐶 Dog Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Breed</th>
            <th>Age</th>
            <th>Address</th>
            <th>Color</th>
            <th>Height</th>
            <th>Weight</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['breed']."</td>
                    <td>".$row['age']."</td>
                    <td>".$row['address']."</td>
                    <td>".$row['color']."</td>
                    <td>".$row['height']."</td>
                    <td>".$row['weight']."</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No records found</td></tr>";
        }
        ?>
    </table>

    <a href="DogRegister.php" class="back-btn">
        Back to Registration
    </a>

</div>

</body>
</html>