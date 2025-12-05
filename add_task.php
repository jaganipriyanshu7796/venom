<?php
include 'dbconnection/config.php';

if(isset($_POST['submit'])){
    $task_name = $_POST['task_name'];
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    $sql = "INSERT INTO tasks (task_name, priority, due_date) VALUES ('$task_name', '$priority', '$due_date')";
    $con->query($sql);

    // Optional: Venom voice feedback
    echo "<script>
    function venomSpeak(message){
        if('speechSynthesis' in window){
            var msg = new SpeechSynthesisUtterance(message);
            msg.pitch = 0.5;
            msg.rate = 0.9;
            window.speechSynthesis.speak(msg);
        }
    }
    venomSpeak('Task added successfully, Priyanshu. Obey me!');
    window.location='index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Task - Venom AI</title>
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
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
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
            margin-bottom: 25px;
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"] {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: none;
            outline: none;
            font-size: 1rem;
            background-color: #1a1a1a;
            color: #fff;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus {
            box-shadow: 0 0 10px #ff0000;
        }

        input[type="submit"] {
            background-color: #ff0000;
            color: #fff;
            font-family: 'Orbitron', sans-serif;
            font-weight: bold;
            padding: 12px 0;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1.1rem;
        }
        input[type="submit"]:hover {
            background-color: #ff4d4d;
            box-shadow: 0 0 15px #ff0000;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #ff0000;
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            transition: 0.3s;
        }
        .back:hover { color: #ff4d4d; }
    </style>
</head>
<body>
    <header>VENOM AI - ADD TASK</header>
    <div class="container">
        <h2>Add a New Task</h2>
        <form method="post">
            <label for="task_name">Task Name:</label>
            <input type="text" name="task_name" id="task_name" placeholder="Enter task name" required>

            <label for="priority">Priority (1-5):</label>
            <input type="number" name="priority" id="priority" min="1" max="5" required>

            <label for="due_date">Due Date:</label>
            <input type="date" name="due_date" id="due_date" required>

            <input type="submit" name="submit" value="Add Task">
        </form>
        <a class="back" href="index.php">← Back to Dashboard</a>
    </div>
</body>
</html>
