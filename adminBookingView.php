<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style5.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>
    <?php

include("connection.php");
include("navbar.php");

$query = "SELECT * FROM booking";
$data = $conn->prepare($query);
$data->execute();
$result = $data->fetchAll();

if(isset($_GET['view']) && isset($_GET['id'])){
$id=$_GET['id'];
    
$query = "SELECT * FROM events where events_id=?";
$data = $conn->prepare($query);
$data->execute([$id]);
$row = $data->fetch();


if($row){
 $title = ucfirst($row['event_title']);
 echo "<div class='event-display' >
     <div class='event-type event-div'>{$row['category']}</div>
     <h3>{$title}</h3>
       <div class='event-details'>
               <div>Description: {$row['description']}</div>
                <div>Date: {$row['date']}</div>
                <div>Start-Time: {$row['startTime']}</div>
                <div>End-Time: {$row['endTime']}</div>
                <div>Location: {$row['location']}</div> 
                <div class='event-type event-div'>
                <a href='adminBookingView.php'>OK</a>
                </div>
        </div>
        
 </div>";
}
else{
    echo "Event not found";
}

}

echo "<div class='container'>
        <div class='header'>
            <h1>Admin Dashboard</h1>
            <p>student bookings and event registrations</p>
        </div>";

if ($result) {
    echo "<div class='bookings-table'>
            <div class='table-header'>
                <h3>Student Bookings Details</h3>
            </div>
            <div class='table-container'>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Rollno</th>
                            <th>Course</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th>Gender</th>
                            <th>Event</th>
                            <th>Phone no</th>
                        </tr>
                    </thead>
                    <tbody>";
    
    foreach ($result as $row) {
        echo "<tr>
                <td>
                    <div class='student-info'>
                        <div class='student-avatar'>
                            <img class='student-avatar' src='https://th.bing.com/th/id/OIP.wJtKcjuG1qXocMka6EZVcAHaHa?w=204&h=204&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3' alt=''>
                        </div>
                        <div class='student-details'>
                            <h4>{$row['full_name']}</h4>
                        </div>
                    </div>
                </td>
                <td>{$row['rollno']}</td>
                <td>{$row['course']}</td>
                <td>{$row['departement']}</td>
                <td>{$row['sem']}</td>
                <td>{$row['gender']}</td>

                <td><div class='phno'>
                <a class='btn btn-sm btn-secondary' name='view' href='adminBookingView.php?view=true&id={$row['event_id']}'>View</a> </div></td>

                <td>{$row['phno']}</td>

              </tr>";
    }

    echo "          </tbody>
                </table>
            </div>
          </div>";
} else {
    echo "<h2 class='notFound'>No bookings found.</h2>";
}

echo "</div>";
?>

</body>
<script src="app.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
AOS.init({
  duration: 1000  
});
</script>
</html>