<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CONVENEKE | Bringing People Together</title>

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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="booking.php" class="nav-button">Book Now</a></li>
            </ul>

        </nav>
    </header>


    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">

            <p class="hero-subtitle">DISCOVER. CONNECT. EXPERIENCE.</p>

            <h1>Bringing People <br> Together Through <span>Events.</span></h1>

            <p class="hero-description">
                Discover exciting events, connect with people and create
                unforgettable experiences. Find your next experience with ConveneKe.
            </p>

            <div class="hero-buttons">

                <a href="events.php" class="btn-primary">Explore Events</a>

                <a href="booking.php" class="btn-secondary">Book Your Spot</a>

            </div>

        </div>

    </section>


    <!-- Introduction Section -->
    <section class="introduction">

        <div class="section-heading">

            <p class="section-subtitle">WELCOME TO CONVENEKE</p>

            <h2>Where Every Event Creates <span>Connections.</span></h2>

        </div>

        <p class="intro-text">
            At ConveneKe, we make discovering and booking events simple.
            Whether you're interested in conferences, entertainment,
            workshops or social gatherings, we help you find experiences
            worth being part of.
        </p>

    </section>


    <!-- Featured Events Section -->
    <section class="featured-events">

        <div class="section-heading">

            <p class="section-subtitle">WHAT'S HAPPENING</p>

            <h2>Explore Featured Events</h2>

        </div>


        <div class="event-container">

            <!-- Business Conference -->
            <div class="event-card">

                <div class="event-image">
                    <img src="images/conference.jpg" alt="Business conference">
                </div>

                <div class="event-info">

                    <span class="event-category">BUSINESS</span>

                    <h3>Business & Innovation Summit</h3>

                    <p>
                        Connect with professionals and discover
                        new business opportunities.
                    </p>

                    <a href="events.php">Explore Event →</a>

                </div>

            </div>


            <!-- Music Event -->
            <div class="event-card">

                <div class="event-image">
                    <img src="images/music.jpg" alt="Live music event">
                </div>

                <div class="event-info">

                    <span class="event-category">ENTERTAINMENT</span>

                    <h3>Live Music Experience</h3>

                    <p>
                        Enjoy great music, entertainment and
                        unforgettable moments.
                    </p>

                    <a href="events.php">Explore Event →</a>

                </div>

            </div>


            <!-- Workshop -->
            <div class="event-card">

                <div class="event-image">
                    <img src="images/workshop.jpg" alt="Professional workshop">
                </div>

                <div class="event-info">

                    <span class="event-category">EDUCATION</span>

                    <h3>Creative Skills Workshop</h3>

                    <p>
                        Learn new skills, share ideas and
                        connect with creative minds.
                    </p>

                    <a href="events.php">Explore Event →</a>

                </div>

            </div>

        </div>


        <div class="view-events">
            <a href="events.php" class="btn-primary">View All Events</a>
        </div>

    </section>


    <!-- Call To Action -->
    <section class="cta">

        <h2>Ready for Your Next Experience?</h2>

        <p>Discover exciting events and reserve your spot today.</p>

        <a href="events.php" class="btn-primary">Find Your Next Event</a>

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