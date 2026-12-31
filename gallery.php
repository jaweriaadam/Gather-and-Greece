
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gallery | Gather & Grace</title>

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

        .gallery-section {
            padding: 75px 0;
        }

        .gallery-note {
            text-align: center;
            color: #8C5D54;
            font-size: 11px;
            margin-top: -25px;
            margin-bottom: 35px;
        }

        /* FILTER BUTTONS */

        .gallery-filters {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 40px;
        }

        .filter-btn {
            background: transparent;
            border: 1px solid #D8C3A5;
            color: #542B32;
            padding: 11px 20px;
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #542B32;
            color: white;
            border-color: #542B32;
        }

        /* GALLERY GRID */

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            background: #FFFCF8;
        }

        .gallery-item img {
            width: 100%;
            height: 290px;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.06);
        }

        .gallery-overlay {
            background: rgba(48, 35, 38, 0.85);
            color: white;
            padding: 18px;
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            opacity: 0;
            transition: 0.3s;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay span {
            color: #D8C3A5;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .gallery-overlay h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-top: 5px;
        }

        .gallery-item.hidden {
            display: none;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .page-hero h1 {
                font-size: 36px;
            }

            .gallery-item img {
                height: 260px;
            }

            .gallery-overlay {
                opacity: 1;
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

        <span class="eyebrow">A WORLD OF CELEBRATIONS</span>

        <h1>Our Gallery</h1>

        <p>
            A little inspiration for your next special occasion.
        </p>

    </section>


    <!-- GALLERY SECTION -->

    <section class="gallery-section">

        <div class="container">

            <div class="section-heading">

                <span class="eyebrow">VISUAL INSPIRATION</span>

                <h2>Moments, Details & Celebrations</h2>

                <p>
                    Explore different event styles and discover
                    ideas for your own special celebration.
                </p>

            </div>


            <p class="gallery-note">
                Illustrative inspiration photographs, not verified client event photographs.
            </p>


            <!-- FILTER BUTTONS -->

            <div class="gallery-filters">

                <button class="filter-btn active" data-filter="all">
                    All Events
                </button>

                <button class="filter-btn" data-filter="wedding">
                    Weddings
                </button>

                <button class="filter-btn" data-filter="birthday">
                    Birthdays
                </button>

                <button class="filter-btn" data-filter="engagement">
                    Engagements
                </button>

                <button class="filter-btn" data-filter="corporate">
                    Corporate
                </button>

                <button class="filter-btn" data-filter="graduation">
                    Graduation
                </button>

                <button class="filter-btn" data-filter="private">
                    Private Events
                </button>

            </div>


            <!-- GALLERY IMAGES -->

            <div class="gallery-grid">


                <!-- WEDDING -->

                <div class="gallery-item" data-category="wedding">

                    <img
                        src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=85"
                        alt="Elegant wedding celebration"
                    >

                    <div class="gallery-overlay">
                        <span>Weddings</span>
                        <h3>Elegant Celebrations</h3>
                    </div>

                </div>


                <!-- BIRTHDAY -->

                <div class="gallery-item" data-category="birthday">

                    <img
                        src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=900&q=85"
                        alt="Birthday celebration decorations"
                    >

                    <div class="gallery-overlay">
                        <span>Birthdays</span>
                        <h3>Celebrating Together</h3>
                    </div>

                </div>


                <!-- ENGAGEMENT -->

                <div class="gallery-item" data-category="engagement">

                    <img
                        src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=900&q=85"
                        alt="Engagement event arrangement"
                    >

                    <div class="gallery-overlay">
                        <span>Engagements</span>
                        <h3>Beautiful Beginnings</h3>
                    </div>

                </div>


                <!-- CORPORATE -->

                <div class="gallery-item" data-category="corporate">

                    <img
                        src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=85"
                        alt="Corporate gathering"
                    >

                    <div class="gallery-overlay">
                        <span>Corporate</span>
                        <h3>Professional Gatherings</h3>
                    </div>

                </div>


                <!-- GRADUATION -->

                <div class="gallery-item" data-category="graduation">

                    <img
                        src="https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?auto=compress&cs=tinysrgb&w=900"
                        alt="Graduation celebration"
                    >

                    <div class="gallery-overlay">
                        <span>Graduation</span>
                        <h3>Celebrating Achievements</h3>
                    </div>

                </div>


                <!-- PRIVATE EVENTS -->

                <div class="gallery-item" data-category="private">

                    <img
                        src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=85"
                        alt="Private dinner celebration"
                    >

                    <div class="gallery-overlay">
                        <span>Private Events</span>
                        <h3>Intimate Gatherings</h3>
                    </div>

                </div>


                <!-- WEDDING DECOR -->

                <div class="gallery-item" data-category="wedding">

                    <img
                        src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=900&q=85"
                        alt="Wedding table decorations"
                    >

                    <div class="gallery-overlay">
                        <span>Weddings</span>
                        <h3>Thoughtful Details</h3>
                    </div>

                </div>


                <!-- BIRTHDAY CELEBRATION -->

                <div class="gallery-item" data-category="birthday">

                    <img
                        src="https://images.pexels.com/photos/169198/pexels-photo-169198.jpeg?auto=compress&cs=tinysrgb&w=900"
                        alt="Birthday party celebration"
                    >

                    <div class="gallery-overlay">
                        <span>Birthdays</span>
                        <h3>Special Celebrations</h3>
                    </div>

                </div>


                <!-- PRIVATE DINING -->

                <div class="gallery-item" data-category="private">

                    <img
                        src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85"
                        alt="Elegant private dining setup"
                    >

                    <div class="gallery-overlay">
                        <span>Private Events</span>
                        <h3>Meaningful Moments</h3>
                    </div>

                </div>


            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="cta-section">

        <div class="container">

            <span class="eyebrow">INSPIRED BY WHAT YOU SEE?</span>

            <h2>Let's Create Your Special Moment.</h2>

            <p>
                Your celebration, your vision, our thoughtful planning.
            </p>

            <a href="accounts.php" class="btn btn-outline">
                Start Planning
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

                <p><a href="services.php">Services</a></p>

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


    <!-- GALLERY FILTER JAVASCRIPT -->

    <script>

        const filterButtons = document.querySelectorAll(".filter-btn");

        const galleryItems = document.querySelectorAll(".gallery-item");

        filterButtons.forEach(function(button) {

            button.addEventListener("click", function() {

                const selectedCategory = button.dataset.filter;

                // Update active filter button
                filterButtons.forEach(function(item) {
                    item.classList.remove("active");
                });

                button.classList.add("active");


                // Show matching gallery images
                galleryItems.forEach(function(image) {

                    if (
                        selectedCategory === "all" ||
                        image.dataset.category === selectedCategory
                    ) {
                        image.classList.remove("hidden");
                    } else {
                        image.classList.add("hidden");
                    }

                });

            });

        });

    </script>

</body>

</html>
