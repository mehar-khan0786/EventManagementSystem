<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Admin Panel</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body class="body-class">

<?php include("navbar.php"); ?>
<?php
include("connection.php");

$query = "SELECT * FROM events";
$data = $conn->prepare($query);
$data->execute();
$result = $data->fetchAll();

if (isset($_GET['deleted'])) {
    echo "<script>alert('" . ($_GET['deleted'] == 1 
        ? "Event deleted successfully!" 
        : "Failed to delete event.") . "');</script>";
}

echo"<div class='search-box'>
        <h4>Enter Title:</h4>
        <form method='post' action='search.php' class='form-search'>
            <input name='searchTitle' type='text' placeholder='Search Here'>
            <button type='submit' name='submitSearch' class='btn'>Search</button>
        </form>
</div>";


if ($result) {
    echo "<div class='table-wrapper'>";  // WRAPPER START
    echo "<table class='table-box'>";
    
    echo "<tr>
            <th>Event Title</th>
            <th>Event Description</th>
            <th>Event Date</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Event Location</th>
            <th>Event Category</th>
            <th>Edit Event</th>
            <th>Delete</th>
          </tr>";

    foreach ($result as $row) {
        $id = $row['events_id'];
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['event_title']) . "</td>";
        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
        echo "<td>" . htmlspecialchars($row['date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['startTime']) . "</td>";
        echo "<td>" . htmlspecialchars($row['endTime']) . "</td>";
        echo "<td>" . htmlspecialchars($row['location']) . "</td>";
        echo "<td>" . htmlspecialchars($row['category']) . "</td>";
        echo "<td><a href='adminEventEdit.php?id=$id' class='btn'>Edit</a></td>";
        echo "<td><a href='request.php?action=delete&id=$id' class='btn'
                 onclick=\"return confirm('Are you sure you want to Delete this event?');\">Delete</a></td>";
        echo "</tr>";
    }

    echo "</table>";
    echo "</div>"; // WRAPPER END
}
else{
    echo "<h2>Oops! No Events Found";
}
?>

</body>
<script src="app.js"></script>
</html>
