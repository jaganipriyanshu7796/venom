<?php
include 'dbconnection/config.php';

if(isset($_GET['id'])){
    $task_id = $_GET['id'];
    // Mark the task as complete
    $sql = "UPDATE tasks SET completed=1 WHERE id=$task_id";
    if($con->query($sql) === TRUE){
        // Venom-style voice alert
        echo "<!DOCTYPE html>
        <html>
        <head>
        <script>
        function venomSpeak(message){
            var msg = new SpeechSynthesisUtterance(message);
            msg.pitch = 0.5;  // deep, Venom-like voice
            msg.rate = 0.9;   // slightly slow
            window.speechSynthesis.speak(msg);
        }
        venomSpeak('Task completed, human! You obeyed me!');
        </script>
        </head>
        <body>
        <p>Task marked complete. Redirecting...</p>
        <script>
            setTimeout(function(){ window.location='index.php'; }, 3000);
        </script>
        </body>
        </html>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    header("Location: index.php");
}
?>
