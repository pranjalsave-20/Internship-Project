<?php include ('header.php');?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Event Booking</title>
    <link rel="stylesheet" href="eventcss.css">
</head>
<body>

    <header>
        <div class="header-content">
            <img src="birthday.jpg" alt="Cafe Event" height='200' width='400'>
            <h1>Celebrate Your Special Moments with Us</h1>
        </div>
    </header>
    <main>
        <section class="events">
            <h2>Choose Your Event</h2>
            <div class="event-grid">
                <div class="event-item">
                    <img src="birth.png" alt="Birthday Party">
                    <h3>Birthday Parties</h3>
                    <button>Book Event</button>
                </div>
                <div class="event-item">
                    <img src="bridetobe.webp" alt="Bride to Be Party" height='400' weight='300'>
                    <h3>Bride to Be Parties</h3>
                    <button>Book Event</button>
                </div>
                <div class="event-item">
                    <img src="co.png" alt="Corporate Event">
                    <br>
                    <h3>Corporate and Team Building Events</h3>
                    <button>Book Event</button>
                </div>
                <div class="event-item">
                    <img src="kids.png" alt="Kids Party">
                    <h3>Kids Parties</h3>
                    <button>Book Event</button>
                </div>
                <div class="event-item">
                    <img src="others.jpg" alt="Other Party">
                    <h3>For Other Parties</h3>
                    <button onclick="contactus.php">Contact Us</button>
                </div>
            </div>
        </section>
    </main>
    <?php include ('footer.php');?>
</body>
</html>
