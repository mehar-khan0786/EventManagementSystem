<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
include("navbar.php");
?>

<?php
include("connection.php");
   
    $query="SELECT * FROM events";
    $data=$conn->prepare($query);
    $data->execute();
    $result=$data->fetchAll();
   
    if ($result) {
    echo "
    <section class='events' id='events'>
        <div class='container'>
        <div class='box-heading'> <h2 class='username'>Welcome, {$_SESSION['name']}</h2>
        <p class='para'>You have successfully signed up as a user. Explore upcoming events below:</p>
        </div>
            <h2 class='section-title'>Upcoming Events</h2>
            <div class='events-grid'>";

    foreach ($result as $row) {
      $id=$row['events_id'];
      $title=ucfirst($row['event_title']);
        echo "
            <div class='event-card'>
                <div class='event-type'>{$row['category']}</div>
                <h3>{$title}</h3>
                <div class='event-details'>
                    <div class='event-detail id-close'>$id</div>
                    <div class='event-detail description'>{$row['description']}</div>
                    <div class='event-detail date'>Date: {$row['date']}</div>
                    <div class='event-detail time'>Start-Time: {$row['startTime']}</div>
                    <div class='event-detail time'>End-Time: {$row['endTime']}</div>
                    <div class='event-detail location'>Location: {$row['location']}</div>
                    <div class='event-detail category'>Category: {$row['category']}</div>
                   <div class='event-detail'><a class='a-tag' href='booking.php?id=$id'>Click Here For Participations: {$row['category']}
                   </a></div> 
                </div>
            </div>
        ";
    }

    echo "
            </div> <!-- .events-grid -->
        </div> <!-- .container -->
    </section>
    ";
}

?>
</body>
<script src="app.js"></script>
</html>
