<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

</head>

<body>

    <!-- NAVIGATION BAR -->

    <nav class="navbar">
        <div class="container nav-content">

            <div class="logo">
                Municipal Library
            </div>
			
			<button class="menu-toggle" id="menuToggle"
                 aria-label="Open navigation menu"
                 aria-expanded="false">
    ☰
            </button>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#information">Information</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="nav-button">Register</a></li>
            </ul>

        </div>
    </nav>


    <!-- HERO SECTION -->

    <section class="hero" id="home">

        <div class="container">

            <div class="hero-content">

                <h1>Discover the World of Knowledge</h1>

                <p>
                    Welcome to our Municipal Library.
                    Explore books, discover new ideas and enjoy
                    a welcoming space for learning and reading.
                </p>

                <a href="register.php" class="primary-button">
                    Join Our Library
                </a>

            </div>

        </div>

    </section>


    <!-- ABOUT SECTION -->

    <section class="section" id="about">

        <div class="container">

            <h2 class="section-title">About Our Library</h2>

            <p class="section-description">
                Our Municipal Library provides access to knowledge,
                education and culture for everyone in our community.
            </p>

            <div class="about-grid">

                <img
                    src="https://images.unsplash.com/photo-1507842217343-583bb7270b66"
                    alt="Interior of a library"
                    class="about-image"
                >

                <div class="about-text">

                    <h3>A Place for Everyone</h3>

                    <p>
                        Our library is a welcoming environment where
                        visitors can explore literature, study,
                        develop new skills and discover different
                        perspectives.
                    </p>

                    <br>

                    <p>
                        We aim to promote reading, lifelong learning
                        and cultural development within our community.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- INFORMATION SECTION -->

    <section class="section" id="information">

        <div class="container">

            <h2 class="section-title">Library Information</h2>

            <p class="section-description">
                Find useful information about our services
                and opening hours.
            </p>

            <div class="info-grid">

                <div class="info-card">

                    <h3>Opening Hours</h3>

                    <p>Monday - Friday: 08:00 - 20:00</p>
                    <p>Saturday: 09:00 - 14:00</p>
                    <p>Sunday: Closed</p>

                </div>


                <div class="info-card">

                    <h3>Our Services</h3>

                    <p>Book reading and borrowing.</p>
                    <p>Study and reading areas.</p>
                    <p>Educational resources.</p>

                </div>


                <div class="info-card">

                    <h3>Membership</h3>

                    <p>
                        Become a library member and enjoy access
                        to our library services and resources.
                    </p>

                    <br>

                    <a href="register.php" class="primary-button">
                        Register Now
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- CONTACT SECTION -->

    <section class="section" id="contact">

        <div class="container">

            <h2 class="section-title">Find Us</h2>

            <p class="section-description">
                Visit our library or contact us for more information.
            </p>

            <div class="info-card">

                <h3>Contact Information</h3>

                <p>Email: library@example.com</p>
                <p>Phone: +30 22410 00000</p>
                <p>Address: Municipal Library, Greece</p>

                <br>

                <div id="map"></div>

            </div>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="container">

            <p>© 2026 Municipal Library. All rights reserved.</p>

        </div>

    </footer>
	
	


    <!-- Leaflet JavaScript -->

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>

        // Temporary map coordinates.
        // We will replace them with the actual library location.

        const map = L.map('map').setView([36.4349, 28.2176], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([36.4349, 28.2176])
            .addTo(map)
            .bindPopup('Municipal Library')
            .openPopup();

    </script>


    <script>
        // Mobile navigation menu
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.querySelector('.nav-links');

        if (menuToggle && navLinks) {
            menuToggle.addEventListener('click', function () {
                const isOpen = navLinks.classList.toggle('active');
                menuToggle.setAttribute('aria-expanded', String(isOpen));
                menuToggle.setAttribute(
                    'aria-label',
                    isOpen ? 'Close navigation menu' : 'Open navigation menu'
                );
            });

            navLinks.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    navLinks.classList.remove('active');
                    menuToggle.setAttribute('aria-expanded', 'false');
                    menuToggle.setAttribute('aria-label', 'Open navigation menu');
                });
            });
        }
    </script>

</body>
</html>