
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Gather & Grace</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .page-hero {
            background: #542B32;
            color: white;
            padding: 80px 5%;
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

        .story-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
            align-items: center;
        }

        .story-section img {
            width: 100%;
            height: 420px;
            object-fit: cover;
        }

        .story-section h2 {
            font-family: 'Playfair Display', serif;
            color: #542B32;
            font-size: 38px;
            line-height: 1.3;
            margin: 15px 0;
        }

        .story-section p {
            color: #8C5D54;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .value-card {
            background: #FFFCF8;
            padding: 30px;
            border-top: 3px solid #D8C3A5;
        }

        .value-card h3 {
            font-family: 'Playfair Display', serif;
            color: #542B32;
            font-size: 23px;
            margin-bottom: 12px;
        }

        .value-card p {
            color: #8C5D54;
            font-size: 12px;
        }

        @media (max-width: 750px) {
            .story-section {
                grid-template-columns: 1fr;
            }

            .values-grid {
                grid-template-columns: 1fr;
            }

            .page-hero h1 {
                font-size: 36px;
            }
        }
    </style>

</head>

<body>

    <!-- NAVIGATION -->

    <header class="navbar">

        <a href="index.php" class="logo">Gather & Grace</a>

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

        <span class="eyebrow">GET TO KNOW US</span>

        <h1>Our Story</h1>

        <p>
            Creating Moments, Crafting Memories.
        </p>

    </section>


    <!-- ABOUT OUR BRAND -->

    <section class="section">

        <div class="container story-section">

            <img
                src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1000&q=85"
                alt="Elegant event table arrangement"
            >

            <div>

                <span class="eyebrow">WHO WE ARE</span>

                <h2>Turning Special Moments Into Lasting Memories</h2>

                <p>
                    Gather & Grace is an event management brand
                    based in Karachi, Pakistan. We believe every
                    celebration deserves thoughtful planning,
                    creative ideas and attention to detail.
                </p>

                <p>
                    From intimate gatherings to grand celebrations,
                    our goal is to make every event meaningful,
                    beautiful and enjoyable.
                </p>

                <p>
                    We bring your ideas together with careful
                    coordination and a personal approach.
                </p>

                <a href="services.php" class="btn">
                    Explore Our Services
                </a>

            </div>

        </div>

    </section>


    <!-- MISSION AND VISION -->

    <section class="section about-section">

        <div class="container">

            <div class="about-content">

                <div class="about-text">

                    <span class="eyebrow">OUR MISSION</span>

                    <h2>Making Every Celebration Meaningful</h2>

                    <p>
                        Our mission is to provide thoughtful event
                        planning and coordination that brings
                        our customers' visions to life.
                    </p>

                </div>


                <div class="about-text">

                    <span class="eyebrow">OUR VISION</span>

                    <h2>Creating Experiences Worth Remembering</h2>

                    <p>
                        Our vision is to become a trusted event
                        management brand known for creativity,
                        quality and memorable experiences.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- OUR VALUES -->

    <section class="section">

        <div class="container">

            <div class="section-heading">

                <span class="eyebrow">WHAT WE BELIEVE IN</span>

                <h2>Our Core Values</h2>

                <p>
                    The principles behind every celebration we plan.
                </p>

            </div>


            <div class="values-grid">

                <div class="value-card">

                    <h3>Creativity</h3>

                    <p>
                        We value fresh ideas and thoughtful details
                        that make every event feel special.
                    </p>

                </div>


                <div class="value-card">

                    <h3>Commitment</h3>

                    <p>
                        We believe in careful planning,
                        coordination and attention to every detail.
                    </p>

                </div>


                <div class="value-card">

                    <h3>Trust</h3>

                    <p>
                        We value clear communication, reliability
                        and a positive customer experience.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="cta-section">

        <div class="container">

            <span class="eyebrow">LET'S MAKE IT SPECIAL</span>

            <h2>Your Story Deserves a Celebration.</h2>

            <p>
                Let us help you plan an occasion worth remembering.
            </p>

            <a href="accounts.php" class="btn btn-outline">
                Plan Your Event
            </a>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="footer-content">

            <div>
                <h3>Gather & Grace</h3>
                <p>Creating Moments, Crafting Memories.</p>
                <p>Karachi, Pakistan</p>
            </div>

            <div>
                <h3>Explore</h3>
                <p><a href="index.php">Home</a></p>
                <p><a href="services.php">Services</a></p>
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
