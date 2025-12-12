<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$eventFile = "events.json";

if (!file_exists($eventFile)) {
    file_put_contents($eventFile, "[]");
}

$events = json_decode(file_get_contents($eventFile), true) ?: [];

$calendarEvents = [];
foreach ($events as $e) {
    if ($e["username"] == $_SESSION["username"]) {
        $calendarEvents[$e["date"]][] = $e;
    }
}

$month = isset($_GET["month"]) ? intval($_GET["month"]) : date("m");
$year  = isset($_GET["year"])  ? intval($_GET["year"])  : date("Y");

$prevMonth = $month - 1;
$nextMonth = $month + 1;
$prevYear  = $year;
$nextYear  = $year;

if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }
if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }

$firstDay = mktime(0,0,0,$month,1,$year);
$daysInMonth = date("t", $firstDay);
$startDay = date("w", $firstDay);
$todayDate = date("Y-m-d");

$weekDays = ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Event Calendar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body class="calendar-body">

<div class="container">
    <div class="header-container">
        <h1 class="dashboard-h2">EVENT CALENDAR</h1>
    </div>

    <div class="calendar-nav">
        <a href="?month=<?= $prevMonth ?>&year=<?= $prevYear ?>">Previous</a>
        <span><?= date("F Y", $firstDay) ?></span>
        <a href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>">Next</a>
    </div>

    <div class="calendar-container">
        <div class="calendar">
            <?php 
        
            foreach($weekDays as $w) {
                echo "<div class='weekday'>$w</div>";
            }

            for ($i = 0; $i < $startDay; $i++) {
                echo "<div class='empty-day'></div>";
            }

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $date = sprintf("%04d-%02d-%02d", $year, $month, $d);
                $isToday = ($date == $todayDate);
                
                echo "<div class='day" . ($isToday ? " today" : "") . "'>";
                echo "<span class='day-number'>$d</span>";

                if (isset($calendarEvents[$date])) {
                    foreach ($calendarEvents[$date] as $ev) {
                        echo "<div class='event'>";
                        echo "<span class='event-category'>" . htmlspecialchars($ev["category"]) . "</span>";
                        echo "<span class='event-time'>" . htmlspecialchars($ev["start_time"]) . " - " . htmlspecialchars($ev["end_time"]) . "</span>";
                        echo "</div>";
                    }
                }

                echo "</div>";
            }
        
            $totalCells = $startDay + $daysInMonth;
            $remainingCells = 7 - ($totalCells % 7);
            if ($remainingCells < 7) {
                for ($i = 0; $i < $remainingCells; $i++) {
                    echo "<div class='empty-day'></div>";
                }
            }
            ?>
        </div>
    </div>

    <div class="back-btn-container">
        <a href="dashboard.php"><button class="btn">Back to Dashboard</button></a>
    </div>
</div>

</body>
</html>