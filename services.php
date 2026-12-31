
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Services | Gather & Grace</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .page-hero {
            background: #542B32;
            color: white;
            padding: 85px 5%;
            text-align: center;
        }

        .page-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            margin: 12px 0;
        }

        .page-hero p {
            color: #E9D9D0;
            font-size: 13px;
        }

        .services-section {
            padding: 75px 0;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .service-card {
            background: #FFFCF8;
            overflow: hidden;
            transition: 0.3s ease;
            border: 1px solid #eee4da;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(84, 43, 50, 0.10);
        }

        .service-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .service-info {
            padding: 25px;
        }

        .service-number {
            color: #B49A77;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .service-info h2 {
            font-family: 'Playfair Display', serif;
            color: #542B32;
            font-size: 24px;
            margin: 12px 0;
        }

        .service-info p {
            color: #8C5D54;
            font-size: 12px;
            line-height: 1.8;
            min-height: 65px;
            margin-bottom: 20px;
        }

        .service-link {
            display: inline-block;
            color: #542B32;
            font-size: 12px;
            font-weight: 700;
            border-bottom: 1px solid #D8C3A5;
            padding-bottom: 5px;
        }

        .service-link:hover {
            color: #8C5D54;
        }

        .section-heading {
            margin-bottom: 45px;
        }

        @media (max-width: 850px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .services-grid {
                grid-template-columns: 1fr;
            }

            .page-hero h1 {
                font-size: 36px;
            }

            .service-info p {
                min-height: auto;
            }
        }
    </style>

</head>

<body>

    <!-- NAVIGATION -->

    <header class="navbar">

        <a href="index.php" class="logo">
            Gather & Grace
        </a>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="gallery.php">Gallery</a></li>
            </ul>
        </nav>

        <a href="accounts.php" class="nav-button">
            Book Your Event
        </a>

    </header>


    <!-- PAGE BANNER -->

    <section class="page-hero">

        <span class="eyebrow">WHAT WE OFFER</span>

        <h1>Our Services</h1>

        <p>
            Thoughtfully planned celebrations for every occasion.
        </p>

    </section>


    <!-- SERVICES SECTION -->

    <section class="services-section">

        <div class="container">

            <div class="section-heading">

                <span class="eyebrow">CELEBRATE WITH US</span>

                <h2>Events Designed Around You</h2>

                <p>
                    Every event has its own story.
                    We help bring your ideas to life through
                    creative planning and careful coordination.
                </p>

            </div>


            <div class="services-grid">


                <!-- SERVICE 01: WEDDINGS -->

                <div class="service-card">

                    <img
                        src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=85"
                        alt="Elegant wedding celebration"
                    >

                    <div class="service-info">

                        <span class="service-number">01 / WEDDINGS</span>

                        <h2>Wedding Celebrations</h2>

                        <p>
                            From beautiful decor to event coordination,
                            we help create a memorable wedding experience
                            that reflects your vision.
                        </p>

                        <a href="accounts.php" class="service-link">
                            Plan Your Wedding →
                        </a>

                    </div>

                </div>


                <!-- SERVICE 02: BIRTHDAYS -->

                <div class="service-card">

                    <img
                        src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=900&q=85"
                        alt="Birthday party celebration"
                    >

                    <div class="service-info">

                        <span class="service-number">02 / BIRTHDAYS</span>

                        <h2>Birthday Parties</h2>

                        <p>
                            Celebrate another year with personalised
                            themes, thoughtful decorations and
                            joyful arrangements.
                        </p>

                        <a href="accounts.php" class="service-link">
                            Plan Your Birthday →
                        </a>

                    </div>

                </div>


                <!-- SERVICE 03: ENGAGEMENTS -->

                <div class="service-card">

                    <img
                        src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=900&q=85"
                        alt="Elegant engagement celebration"
                    >

                    <div class="service-info">

                        <span class="service-number">03 / ENGAGEMENTS</span>

                        <h2>Engagement Events</h2>

                        <p>
                            Make your special announcement memorable
                            with elegant arrangements and
                            beautifully coordinated details.
                        </p>

                        <a href="accounts.php" class="service-link">
                            Plan Your Engagement →
                        </a>

                    </div>

                </div>


                <!-- SERVICE 04: CORPORATE EVENTS -->

                <div class="service-card">

                    <img
                        src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=85"
                        alt="Corporate event arrangement"
                    >

                    <div class="service-info">

                        <span class="service-number">04 / CORPORATE</span>

                        <h2>Corporate Events</h2>

                        <p>
                            Professional event planning for
                            business gatherings, meetings and
                            corporate celebrations.
                        </p>

                        <a href="accounts.php" class="service-link">
                            Plan Your Corporate Event →
                        </a>

                    </div>

                </div>


                <!-- SERVICE 05: GRADUATION -->

                <div class="service-card">

                    <img
                        src="https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?auto=compress&cs=tinysrgb&w=900"
                        alt="Graduation celebration and graduation ceremony"
                    >

                    <div class="service-info">

                        <span class="service-number">05 / GRADUATION</span>

                        <h2>Graduation Parties</h2>

                        <p>
                            Celebrate academic achievements and
                            milestones with a special gathering
                            designed for the occasion.
                        </p>

                        <a href="accounts.php" class="service-link">
                            Plan Your Graduation →
                        </a>

                    </div>

                </div>


                <!-- SERVICE 06: PRIVATE EVENTS -->

                <div class="service-card">

                    <img
                        src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=85"
                        alt="Private event dinner arrangement"
                    >

                    <div class="service-info">

                        <span class="service-number">06 / PRIVATE EVENTS</span>

                        <h2>Private Gatherings</h2>

                        <p>
                            From intimate dinners to special family
                            occasions, we help create comfortable
                            and meaningful experiences.
                        </p>

                        <a href="accounts.php" class="service-link">
                            Plan Your Gathering →
                        </a>

                    </div>

                </div>


            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="cta-section">

        <div class="container">

            <span class="eyebrow">YOUR IDEA, OUR PLANNING</span>

            <h2>Let's Make It Happen.</h2>

            <p>
                Choose your event and let us help you get started.
            </p>

            <a href="accounts.php" class="btn btn-outline">
                Book Your Event
            </a>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="footer-content">

            <div>

                <h3>Gather & Grace</h3>

                <p>
                    Creating Moments, Crafting Memories.
                </p>

                <p>Karachi, Pakistan</p>

            </div>


            <div>

                <h3>Explore</h3>

                <p><a href="index.php">Home</a></p>

                <p><a href="about.php">About Us</a></p>

                <p><a href="gallery.php">Gallery</a></p>

            </div>


            <div>

                <h3>Contact Us</h3>

                <p>Email: hello@example.com</p>

                <p>Phone: +92 300 0000000</p>

            </div>

        </div>


        <div class="footer-bottom">

            © 2026 Gather & Grace. All Rights Reserved.

        </div>

    </footer>

</body>

</html>
