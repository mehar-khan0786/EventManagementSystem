<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Add Event</title>
    <link rel="stylesheet" href="style7.css">
</head>

<body class="color-body">
    <?php
    include("connection.php");
    include("navbar.php");
    ?>
    
    <div class="container">
        <header class="header">
            <div class="header-content">
                <div class="header-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z" fill="currentColor"/>
                    </svg>
                </div>
                <h1>Add New Event</h1>
                <p>Fill out the form below to create a new event</p>
            </div>
        </header>
        <main class="main-content">

            <form class="event-form" method="post" action="request.php">
                <div class="form-section">
                     <div class="section-header">
                        <div class="section-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="currentColor"/>
                            </svg>
                        </div>
                        <h2>Event Details</h2>
                    </div>

                     <div class="form-group">
                        <label for="title">Event Title</label>
                        <input type="text" id="title" name="title" placeholder="Enter an engaging event title" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Describe your event in detail..." required></textarea>
                    </div>


                    <div class="form-section">
                      <div class="form-section">
                        <div class="section-header">
                        <div class="section-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z" fill="currentColor"/>
                            </svg>
                        </div>
                        <h2>Date & Time</h2>
                    </div>
                    

                   <div class="form-row">
                        <div class="form-group">
                            <label for="date">Date of the Event</label>
                            <input type="date" id="start-date" name="start-date" required>
                           
                        </div>

                        <div class="form-group">
                            <label for="start-time">Event Starting Timing</label>
                            <input type="time" id="start-time" name="start-time" required>
                        </div>

                        <div class="form-group">
                             <label for="end-time">Event Ending Time</label>
                            <input type="time" id="end-time" name="end-time" required>
                        </div>
                           
                    </div>
                   </div>   
                </div>

                    <div class="form-section">
                         <div class="form-section">
                           <div class="section-header">
                               <div class="section-icon">
                               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/>
                               </svg>
                           </div>
                        <h2>Location</h2>
                    </div>

                   <div class="form-group">
                        <label for="venue">Venue</label>
                        <input type="text" id="venue" name="venue" placeholder="Enter venue name" required>
                        
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                         <input type="text" id="category" name="category" rows="3" placeholder="Enter venue name" required>
                       
                    </div>
                </div>

                <button type="submit" name="create-event" class="btn">
                    <span class="btn-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" fill="currentColor"/>
                        </svg>
                    </span>
                    Create Event
                    
                </button>

                </div>
            </form>
        </main>
    </div>

    <?php
    if(isset($_GET['submitted']) && $_GET['submitted']==1){ ?>
    <script>alert("New Events has been Successfully added");</script>
    <?php } ?>

</body>
<script src="app.js"></script>

</html>