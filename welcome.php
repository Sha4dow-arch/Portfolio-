<!DOCTYPE html>
<html lang ="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="text-align: center;">
        <h1 style="color: yellow;">Welcome to the PHP Login System!!!<span id ="welcome-message"></span></h1><br></br>
        <a href="index.php" class="logout" style="color: red; font-size: 1.2em;">logout</a> <br></br>
        </div>
    <!-- Fireworks effect -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        function firework() {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
        }
        // Fire fireworks every second for 3 seconds
        firework();
        setTimeout(firework, 1000);
        setTimeout(firework, 2000);
    </script>
</body>
</html>