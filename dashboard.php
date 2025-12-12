<?php
const EVENT_FILE = "events.json";
const USER_FILE = "users.json";

function loadJsonData(string $filePath): array {
    if (!file_exists($filePath)) {
        file_put_contents($filePath, "[]");
        return [];
    }
    $data = json_decode(file_get_contents($filePath), true);
    return is_array($data) ? $data : [];
}

function saveJsonData(string $filePath, array $data): void {
    $tempFile = $filePath . '.tmp';
    if (file_put_contents($tempFile, json_encode($data, JSON_PRETTY_PRINT)) !== false) {
        rename($tempFile, $filePath);
    } else {
        throw new Exception("Failed to save data to $filePath");
    }
}

function validateEventData(array $data): bool {
    $requiredFields = ['category', 'date', 'description', 'start_time', 'end_time'];
    foreach ($requiredFields as $field) {
        if (empty($data[$field])) {
            return false;
        }
    }

    if (strtotime($data['start_time']) >= strtotime($data['end_time'])) {
        return false;
    }

    if (strtotime($data['date']) < strtotime('today')) {
        return false;
    }
    return true;
}

function renderDashboard() {
    session_start();
    if (!isset($_SESSION["username"])) {
        header("Location: login.php");
        exit();
    }

    $events = loadJsonData(EVENT_FILE);
    $users = loadJsonData(USER_FILE);

    $message = '';
    $editData = null;

    if (isset($_POST["update_event"])) {
        $i = (int)$_POST["event_index"];
        if (isset($events[$i]) && $events[$i]["username"] === $_SESSION["username"]) {
            $newEvent = [
                'category' => $_POST["category"] ?? '',
                'date' => $_POST["date"] ?? '',
                'description' => $_POST["description"] ?? '',
                'start_time' => $_POST["start_time"] ?? '',
                'end_time' => $_POST["end_time"] ?? '',
            ];

            if (validateEventData($newEvent)) {
                $events[$i] = array_merge($events[$i], $newEvent);
                saveJsonData(EVENT_FILE, $events);
                $message = 'Event updated successfully!';
                header("Location: dashboard.php?message=" . urlencode($message));
                exit();

            } else {
                $message = 'Invalid event data. Please check your inputs.';
            }

        } else {
            $message = 'Unauthorized action or invalid event.';
        }
    }

    if (isset($_POST["update_user"])) {
        $oldUsername = $_POST["old_username"] ?? '';
        $newUsername = $_POST["username"] ?? '';
        $password = $_POST["password"] ?? '';
        $email = $_POST["email"] ?? '';
        $contact = $_POST["contact"] ?? '';
        if (!empty($oldUsername) && !empty($newUsername) && !empty($password)) {
            foreach ($users as &$u) {
                if ($u["username"] === $oldUsername) {
                    $u["username"] = $newUsername;
                    $u["password"] = password_hash($password, PASSWORD_DEFAULT); 
                    $u["email"] = $email;
                    $u["contact"] = $contact;
                    break;
                }
            }

            saveJsonData(USER_FILE, $users);
            $_SESSION["username"] = $newUsername;
            $message = 'Profile updated successfully!';
            header("Location: dashboard.php?message=" . urlencode($message));
            exit();

        } else {
            $message = 'Invalid profile data.';
        }
    }

    if (isset($_POST['delete_event'])) {
        $deleteIndex = (int)$_POST['event_index'];
        if (isset($events[$deleteIndex]) && $events[$deleteIndex]['username'] === $_SESSION["username"]) {
            array_splice($events, $deleteIndex, 1);
            saveJsonData(EVENT_FILE, $events);
            $message = 'Event deleted successfully!';
            header("Location: dashboard.php?message=" . urlencode($message));
            exit();

        } else {
            $message = 'Unauthorized action or invalid event.';
        }
    }

    if (isset($_GET["edit"])) {
        $i = (int)$_GET["edit"];
        if (isset($events[$i]) && $events[$i]["username"] === $_SESSION["username"]) {
            $editData = [
                "index" => $i,
                "category" => $events[$i]["category"],
                "date" => $events[$i]["date"],
                "description" => $events[$i]["description"],
                "start_time" => $events[$i]["start_time"],
                "end_time" => $events[$i]["end_time"]
            ];
        }
    }

    if (isset($_GET['message'])) {
        $message = htmlspecialchars($_GET['message']);
    }

    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
<div class="header-container">
    <h1 class="dashboard-h1">Welcome, ' . htmlspecialchars($_SESSION["username"]) . '!</h1>
    <h2 class="dashboard-h2">PLANNED EVENTS</h2>
</div>';

    if ($message) {
        echo '<p class="message">' . $message . '</p>';
    }

    $hasEvent = false;
    if (!empty($events)) {
        echo "<div class='event-container'>";
        foreach ($events as $index => $event) {
            if ($event["username"] === $_SESSION["username"]) {
                $hasEvent = true;
                echo '<div class="event-card">
                    <div class="event-row"><span>Category:</span><span>' . htmlspecialchars($event['category']) . '</span></div>
                    <div class="event-row"><span>Date:</span><span>' . htmlspecialchars($event['date']) . '</span></div>
                    <div class="event-row"><span>Description:</span><span>' . htmlspecialchars($event['description']) . '</span></div>
                    <div class="event-row"><span>Start:</span><span>' . htmlspecialchars($event['start_time']) . '</span></div>
                    <div class="event-row"><span>End:</span><span>' . htmlspecialchars($event['end_time']) . '</span></div>
                    <div class="card-buttons">
                        <a href="dashboard.php?edit=' . $index . '#editModal"><button class="btn">Edit</button></a>
                        <form method="POST" action="dashboard.php" style="display:inline;">
                            <input type="hidden" name="event_index" value="' . $index . '">
                            <button type="submit" class="btn" name="delete_event" onclick="return confirm(\'Are you sure you want to delete this event?\')">Delete</button>
                        </form>
                    </div>
                </div>';
            }
        }
        echo "</div>";
    }

    if (!$hasEvent) echo "<p class='no-events'>No events registered yet.</p>";

    echo '<div class="action-buttons">
    <a href="login.php"><button class="btn">Back</button></a>
    <a href="event_register.php"><button class="btn">Add New Event</button></a>
    <a href="eventsCalendar.php"><button class="btn">View Calendar</button></a>
    <a href="logout.php"><button class="btn">Logout</button></a>
</div>

<div id="editModal" class="modal-bg">
    <div class="modal">
        <h3>Edit Event</h3>
        <form method="POST" action="dashboard.php">
            <input type="hidden" name="event_index" value="' . ($editData["index"] ?? "") . '">
            <select name="category" required>

                <option value="">Select Category</option>
                <option ' . (isset($editData) && $editData["category"] === "Birthday" ? "selected" : "") . '>Birthday</option>
                <option ' . (isset($editData) && $editData["category"] === "Wedding" ? "selected" : "") . '>Wedding</option>
                <option ' . (isset($editData) && $editData["category"] === "Anniversary" ? "selected" : "") . '>Anniversary</option>
                <option ' . (isset($editData) && $editData["category"] === "Corporate Event" ? "selected" : "") . '>Corporate Event</option>
            </select>

            <input type="date" name="date" required value="' . ($editData["date"] ?? "") . '">
            <textarea name="description" placeholder="Description" required>' . htmlspecialchars($editData["description"] ?? "") . '</textarea>
            <input type="time" name="start_time" required value="' . ($editData["start_time"] ?? "") . '">
            <input type="time" name="end_time" required value="' . ($editData["end_time"] ?? "") . '">
            <button type="submit" class="btn" name="update_event">Save Changes</button>
            <a href="dashboard.php" class="close">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>';
}

renderDashboard();
?>