<?php
include 'dbconnection/config.php';

// Fetch top 5 tasks sorted by priority & due date
$sql = "SELECT * FROM tasks WHERE completed=0 ORDER BY priority DESC, due_date ASC LIMIT 5";
$result = $con->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Venom AI Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: #0b0b0b;
            color: #fff;
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
        }
        header {
            background: linear-gradient(90deg, #ff0000, #8b0000);
            padding: 25px;
            text-align: center;
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            letter-spacing: 2px;
            color: #fff;
            box-shadow: 0 5px 15px rgba(255,0,0,0.3);
            animation: glow 2s ease-in-out infinite alternate;
        }
        @keyframes glow {
            from { text-shadow: 0 0 10px #ff0000, 0 0 20px #ff0000; }
            to { text-shadow: 0 0 20px #ff0000, 0 0 40px #ff0000, 0 0 60px #ff0000; }
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background-color: rgba(20,20,20,0.9);
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255,0,0,0.5);
            animation: fadeIn 1s ease forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: #ff3333;
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 20px;
            text-align: center;
        }

        .welcome {
            text-align: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #ff6666;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { color: #ff6666; }
            50% { color: #ff0000; }
            100% { color: #ff6666; }
        }

        ul { list-style: none; }
        li {
            background-color: #1a1a1a;
            margin: 10px 0;
            padding: 15px 20px;
            border-left: 5px solid #ff0000;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        li:hover { transform: translateX(10px); box-shadow: 0 0 15px #ff0000; }
        li span { font-weight: bold; color: #fff; }
        li a {
            background: #ff0000;
            padding: 8px 15px;
            border-radius: 5px;
            color: #fff;
            font-weight: bold;
            transition: background 0.3s;
        }
        li a:hover { background: #ff4d4d; }

        .add-task {
            display: block;
            text-align: center;
            margin-top: 30px;
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            color: #ff0000;
            padding: 10px 20px;
            border: 2px solid #ff0000;
            border-radius: 8px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
            transition: all 0.3s;
        }
        .add-task:hover { background-color: #ff0000; color: #fff; box-shadow: 0 0 15px #ff0000; }

        @media(max-width: 600px){
            li { flex-direction: column; align-items: flex-start; }
            li a { margin-top: 10px; }
        }
    </style>
</head>
<body>
    <header>VENOM AI DASHBOARD</header>
    <div class="container">
        <div class="welcome">Greetings, Priyanshu. Venom is watching…</div>
        <h2>Top Tasks</h2>
        <ul>
            <?php while($row = $result->fetch_assoc()){ ?>
                <li>
                    <span><?php echo $row['task_name'] . " (Priority: " . $row['priority'] . ", Due: " . $row['due_date'] . ")"; ?></span>
                    <a href="mark_complate.php?id=<?php echo $row['id']; ?>">Complete</a>
                </li>
            <?php } ?>
        </ul>
        <a class="add-task" href="add_task.php">Add New Task</a>
    </div>

    <!-- Venom Voice Greeting -->
    <script>
        function venomSpeak(message){
            if('speechSynthesis' in window){
                var msg = new SpeechSynthesisUtterance(message);
                msg.pitch = 0.5; // deep, Venom-like
                msg.rate = 0.9;
                window.speechSynthesis.speak(msg);
            } else {
                console.warn('Speech Synthesis not supported.');
            }
        }

        // Voice greeting on dashboard load
        window.onload = function(){
            venomSpeak("Greetings Priyanshu. I am Venom. Your tasks await. Obey me!");
        }
    </script>
</body>
</html>
