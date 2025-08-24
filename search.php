<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body class="body-class">
    <?php
include("connection.php");

$search = $_POST['searchTitle'] ?? ''; // GET se value le rahe hain

$query = "SELECT * FROM events WHERE event_title LIKE :search";
$data = $conn->prepare($query);
$data->execute(['search' => "%$search%"]);
$result = $data->fetchAll();


echo "<h2 style='text-align:center; margin-top:20px'>Search Results for " .$search. "</h2>";


echo"<div class='search-box'>
        <h4>Enter Title:</h4>
        <form method='post' action='search.php' class='form-search'>
            <input name='searchTitle' type='text' placeholder='Search Here'>
            <button type='submit' name='submitSearch' class='btn'>Search</button>
        </form>
</div>";


if (!empty($result)) {
    echo "<div class='table-wrapper'>";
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
else {
    echo "<h2>No events found!</h2>"; 
 } 
    
echo "<div class='Go-back' '>
        <a href='adminViewEvent.php?back=true'>Go Back</a>
      </div>";
      
?>
</body>
<script src="app.js"></script>
</html>
