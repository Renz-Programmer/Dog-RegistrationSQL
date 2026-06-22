<?php
$conn = new mysqli("localhost", "root", "", "dog_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['save'])) {

    $name = $_POST['name'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $color = $_POST['color'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    $sql = "INSERT INTO dogs 
    (name, breed, age, address, color, height, weight)
    VALUES 
    ('$name','$breed','$age','$address','$color','$height','$weight')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
            alert('✅ Saved successfully!');
            window.location.href='DogRegister.php';
        </script>";
    } else {
        echo "<script>alert('❌ Error: ".$conn->error."');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dog Registration</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #ff9966, #ff5e62);
            margin: 0;

            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            width: 400px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #ff5e62;
            color: white;
            border: none;
            border-radius: 6px;
            margin-top: 10px;
            cursor: pointer;
        }

        button:hover {
            background: #e64448;
        }

        .view-btn {
            display: block;
            text-align: center;
            margin-top: 10px;
            padding: 10px;
            background: #6c5ce7;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .view-btn:hover {
            background: #4b4ac8;
        }
    </style>
</head>

<body>

<div class="box">

    <h2>🐶 Dog Registration</h2>

    <form method="POST">

        <input type="text" name="name" placeholder="Dog Name" required>
        <input type="text" name="breed" placeholder="Breed" required>
        <input type="number" name="age" placeholder="Age" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="color" placeholder="Color" required>
        <input type="text" name="height" placeholder="Height (cm)" required>
        <input type="text" name="weight" placeholder="Weight (kg)" required>

        <button type="submit" name="save">Save</button>

        <a href="DogView.php" class="view-btn">
            📋 View Dogs
        </a>

    </form>

</div>

</body>
</html>