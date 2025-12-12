<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$file = "events.json";
$events = json_decode(file_get_contents($file), true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $events[] = [
        "username"    => $_SESSION["username"],
        "category"    => $_POST["category"],
        "date"        => $_POST["event_date"],
        "description" => $_POST["description"],
        "start_time"  => $_POST["start_time"],
        "end_time"    => $_POST["end_time"]
    ];

    file_put_contents($file, json_encode($events, JSON_PRETTY_PRINT));
    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="event-register-body">

<div class="form-wrapper">
    <div class="header-container">
        <h1 class="event-register-h1">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
        <h2 class="event-register-h2">ADD NEW EVENT</h2>
    </div>

    <form method="POST">
        <div class="form-group">
            <label for="category" class="form-label">Event Category:</label>
            <select name="category" id="category" required>
                <option value="">-- Select a Category --</option>
                <option value="Birthday">Birthday</option>
                <option value="Wedding">Wedding</option>
                <option value="Anniversary">Anniversary</option>
                <option value="Corporate Event">Corporate Event</option>
            </select>
        </div>

        <div class="form-group">
            <label for="event_date" class="form-label">Event Date:</label>
            <input type="date" name="event_date" id="event_date" required>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Description:</label>
            <textarea name="description" id="description" placeholder="Enter event details..." required></textarea>
        </div>

        <div class="form-group">
            <label for="start_time" class="form-label">Start Time:</label>
            <input type="time" name="start_time" id="start_time" required>
        </div>

        <div class="form-group">
            <label for="end_time" class="form-label">End Time:</label>
            <input type="time" name="end_time" id="end_time" required>
        </div>

        <div class="button-container">
            <button type="submit" class="event-register-btn">Add Event</button>
            <a href="dashboard.php"><button type="button" class="event-register-btn">Back to Dashboard</button></a>
        </div>
    </form>
</div>

</body>
</html>