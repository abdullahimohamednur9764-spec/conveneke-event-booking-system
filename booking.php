<?php

// Available events
$events = [
    "Business & Innovation Summit",
    "Live Music Experience",
    "Creative Skills Workshop",
    "Food & Culture Festival",
    "Digital Marketing Masterclass",
    "Photography & Film Meetup"
];

// Get selected event from URL
$selectedEvent = $_GET['event'] ?? '';

// Only accept event names from the available list
if (!in_array($selectedEvent, $events, true)) {
    $selectedEvent = '';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book an Event | CONVENEKE</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>


    <!-- Navigation Bar -->

    <header>

        <nav class="navbar">

            <a href="index.php" class="logo">
                CONVENE<span>KE</span>
            </a>

            <ul class="nav-links">

                <li><a href="index.php">Home</a></li>

                <li><a href="events.php">Events</a></li>

                <li><a href="booking.php" class="nav-button active">Book Now</a></li>

            </ul>

        </nav>

    </header>


    <!-- Booking Hero Section -->

    <section class="booking-hero">

        <div class="booking-hero-content">

            <p>SECURE YOUR PLACE</p>

            <h1>Make Your <span>Booking.</span></h1>

            <p>
                You're just a few steps away from an amazing experience.
                Complete the form below to reserve your place.
            </p>

        </div>

    </section>


    <!-- Booking Form Section -->

    <section class="booking-section">

        <div class="booking-container">


            <!-- Form Introduction -->

            <div class="booking-heading">

                <p class="section-subtitle">EVENT REGISTRATION</p>

                <h2>Booking Details</h2>

                <p>
                    Please provide your details below to complete your event booking.
                </p>

            </div>


            <!-- Booking Form -->

            <form action="process_booking.php" method="POST" class="booking-form">


                <div class="form-row">

                    <!-- Full Name -->

                    <div class="form-group">

                        <label for="full_name">Full Name *</label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            placeholder="Enter your full name"
                            required
                            maxlength="100"
                            autocomplete="name"
                        >

                    </div>


                    <!-- Email -->

                    <div class="form-group">

                        <label for="email">Email Address *</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email address"
                            required
                            maxlength="150"
                            autocomplete="email"
                        >

                    </div>

                </div>


                <div class="form-row">

                    <!-- Phone Number -->

                    <div class="form-group">

                        <label for="phone">Phone Number *</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="e.g. 0712345678"
                            required
                            maxlength="20"
                            autocomplete="tel"
                        >

                    </div>


                    <!-- Event Selection -->

                    <div class="form-group">

                        <label for="event">Select Event *</label>

                        <select id="event" name="event" required>

                            <option value="">Choose an event</option>

                            <?php foreach ($events as $event): ?>

                                <option
                                    value="<?php echo htmlspecialchars($event, ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php echo ($selectedEvent === $event) ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($event, ENT_QUOTES, 'UTF-8'); ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>


                <!-- Number of Tickets -->

                <div class="form-group">

                    <label for="tickets">Number of Tickets *</label>

                    <input
                        type="number"
                        id="tickets"
                        name="tickets"
                        min="1"
                        max="10"
                        value="1"
                        required
                    >

                    <small>You can book a maximum of 10 tickets.</small>

                </div>


                <!-- Additional Message -->

                <div class="form-group">

                    <label for="message">Additional Message (Optional)</label>

                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        placeholder="Enter any additional information..."
                        maxlength="500"
                    ></textarea>

                </div>


                <!-- Submit Button -->

                <button type="submit" class="booking-submit">
                    Submit Booking
                </button>


                <p class="form-note">
                    By submitting this form, you confirm that the information provided is accurate.
                </p>


            </form>

        </div>

    </section>


    <!-- Footer -->

    <footer>

        <div class="footer-content">

            <a href="index.php" class="logo">
                CONVENE<span>KE</span>
            </a>

            <p>Bringing People Together.</p>

            <p class="copyright">
                &copy; <?php echo date("Y"); ?> CONVENEKE. All Rights Reserved.
            </p>

        </div>

    </footer>


</body>
</html>