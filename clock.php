<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = htmlspecialchars($_POST["username"]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Clock with Input</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            margin-top: 100px;
        }
        #clock {
            font-size: 30px;
            margin-bottom: 20px;
            color: blue;
        }
        input {
            padding: 8px;
        }
        button {
            padding: 8px 15px;
        }
    </style>
</head>
<body>

    <div id="clock"></div>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter your name" required>
        <button type="submit">Submit</button>
    </form>

    <?php if($message != ""): ?>
        <h3>Hello, <?php echo $message; ?> 👋</h3>
    <?php endif; ?>

    <script>
        function updateClock() {
            var now = new Date();
            var time = now.toLocaleTimeString();
            document.getElementById("clock").innerHTML = time;
        }

        setInterval(updateClock, 1000);
        updateClock();
    </script>

</body>
</html>
