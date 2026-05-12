<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
               body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            text-align: center;
        }

        form {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 60px;
            background-color: rgb(242, 247, 242);
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
    <form action="home.php" onsubmit="buy()">
        <label for="name">Name:</label>
        <input type="text" placeholder="Enter your Name" id="name" ><br><br>

        <label for="">Address:</label>
        <input type="text" placeholder="Enter your Address"><br><br>

        <label for="">Credit-Card:</label>
        <input type="text" placeholder=" XXXX-XXXX-XXXX-XXXX"><br><br>

        <label for="">Quantity:</label>
        <input type="text" placeholder="Enter kg you want"><br><br>
        
        <input type="submit" value="Buy">


    </form>
    </div>

    <script>
    function buy() {
        let name = document.getElementById("name").value;
        alert("Thank You for buying " + name);
    }
</script>
</body>
</html>