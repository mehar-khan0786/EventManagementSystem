<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
   
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    
</head>
<body class="parent-body">

   <?php
   include("connection.php");
   include("navbar.php");
   ?>
    
   

    <div class="welcome">
        <h1>Welcome, <?php echo $_SESSION['name'] ?></h1>
        <p>Manage your events and bookings from this dashboard</p>
    </div>

    <div class="dashboard-boxes" >
       <a href="addevent.php" class="link-open">
         <div class="box events-box">
            <h3>Manage Events</h3>
            <p>Create, organize your events. Add new events or modify existing ones.</p>
        </div>
       </a>

       <a href="adminViewEvent.php?adminview=true" class="link-open">
        <div class="box view-edit-box">
            <h3>View & Edit</h3>
            <p>View all events and edit their details. Monitor event status and make changes.</p>
        </div>
       </a>

       <a href="adminBookingView.php?adminview=true" class="link-open">
        <div class="box booking-box">
            <h3>View Bookings</h3>
            <p>Check all event bookings and reservations. Track attendee information and payments.</p>
        </div>
       </a>

       


    </div>
    <script src="app.js"></script>
    <script>
  AOS.init(
    {
      duration:1000
    }
  );
</script>
</body>
</html>