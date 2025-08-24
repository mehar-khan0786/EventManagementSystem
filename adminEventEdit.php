<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Admin</title>
    <link rel="stylesheet" href="style6.css">
</head>
<body class="edit-body">
    <?php
include("connection.php");

// Event ID validate
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM Events WHERE events_id = ?";
    $data = $conn->prepare($query);
    $data->execute([$id]);
    $row = $data->fetch();

    if (!$row) {
        echo "Event not found";
        exit;
    }
} else {
    echo "Invalid Request";
    exit;
}
?>
    <div class="event-container">
        <header>
            <h1>Edit Event</h1>
        </header>

        <!-- Form -->
        <form class="event-form" method="post" action="request.php">
            <!-- Hidden Event ID -->
            <div class="form-group">
                <label for="id"></label>
                <input type="hidden"  name="events_id" value="<?php echo htmlspecialchars($row['events_id']); ?>">
            </div>

            <div class="form-group">
                <label for="eventName">Event Name:</label>
                <input type="text" id="eventName" name="title" value="<?php echo htmlspecialchars($row['event_title']); ?>">
            </div>
            

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($row['date']); ?>" required>
            </div>

            <div class="form-group">
                <label for="time">Start Time:</label>
                <input type="time" id="time" name="start-time" value="<?php echo htmlspecialchars($row['startTime']); ?>" required>
            </div>

            <div class="form-group">
                <label for="time">End Time:</label>
                <input type="time" id="time" name="end-time" value="<?php echo htmlspecialchars($row['endTime']); ?>" required>
            </div>

            <div class="form-group">
                <label for="venue">Location:</label>
                <input type="text" id="venue" name="venue" value="<?php echo htmlspecialchars($row['location']); ?>" required>
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <input type="text" id="contact" name="category" value="<?php echo htmlspecialchars($row['category']); ?>" required>
            </div>

            <div class="action-buttons">
                <a href="adminViewEvent.php" class="btn-cancel">Cancel</a>
                <button type="submit" name="editButton" class="btn-save">Save Event</button>
            </div>

        </form>
    </div>
</body>
<script src="app.js"></script>
</html>
