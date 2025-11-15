<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legal Ease - Book Notary Appointment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a3a5f;
            --secondary-color: #2c5a8c;
            --accent-color: #d4af37;
            --light-color: #f5f7fa;
            --dark-color: #333;
            --success-color: #28a745;
            --gray-color: #6c757d;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: var(--dark-color);
            line-height: 1.6;
        }

        /* Header Styles */
        header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-right: 10px;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(26, 58, 95, 0.9), rgba(26, 58, 95, 0.8)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }

        /* Booking Section */
        .booking-section {
            padding: 60px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: var(--primary-color);
        }

        .section-title h2 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .section-title p {
            color: var(--gray-color);
            max-width: 600px;
            margin: 0 auto;
        }

        .booking-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }

        .booking-form {
            flex: 1;
            min-width: 300px;
            padding: 30px;
        }

        .booking-sidebar {
            flex: 0 0 300px;
            background-color: var(--light-color);
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary-color);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(26, 58, 95, 0.1);
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .calendar-container {
            margin-bottom: 20px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
        }

        .calendar-day {
            text-align: center;
            padding: 8px 5px;
            font-weight: 500;
            color: var(--gray-color);
            font-size: 0.9rem;
        }

        .calendar-date {
            text-align: center;
            padding: 10px 5px;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
        }

        .calendar-date:hover {
            background-color: var(--light-color);
        }

        .calendar-date.selected {
            background-color: var(--primary-color);
            color: white;
        }

        .calendar-date.disabled {
            color: #ccc;
            cursor: not-allowed;
        }

        .time-slots {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 20px;
        }

        .time-slot {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
        }

        .time-slot:hover {
            border-color: var(--primary-color);
        }

        .time-slot.selected {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .time-slot.disabled {
            background-color: #f8f9fa;
            color: #ccc;
            cursor: not-allowed;
        }

        .office-info {
            margin-bottom: 30px;
        }

        .office-info h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .info-item {
            display: flex;
            margin-bottom: 15px;
        }

        .info-item i {
            color: var(--primary-color);
            margin-right: 10px;
            width: 20px;
        }

        /* Services Section */
        .services-section {
            padding: 60px 0;
            background-color: white;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .service-card {
            background-color: var(--light-color);
            border-radius: var(--border-radius);
            padding: 30px;
            text-align: center;
            transition: var(--transition);
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background-color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.5rem;
        }

        .service-card h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        /* Testimonials */
        .testimonials-section {
            padding: 60px 0;
            background-color: var(--light-color);
        }

        .testimonials-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .testimonial {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            position: relative;
        }

        .testimonial-text:before {
            content: '' '';
            /* Fixed: proper escape for quote */
            font-size: 4rem;
            /* Fixed: colon instead of semicolon */
            color: var(--accent-color);
            /* Fixed: colon instead of semicolon */
            position: absolute;
            /* Fixed: colon instead of semicolon */
            top: -20px;
            /* Fixed: colon instead of semicolon */
            left: -10px;
            /* Fixed: colon instead of semicolon */
            opacity: 0.3;
            /* Fixed: colon instead of semicolon */
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .testimonial-author img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .author-info h4 {
            margin-bottom: 5px;
        }

        .author-info p {
            color: var(--gray-color);
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background-color: var(--primary-color);
            color: white;
            padding: 60px 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: var(--transition);
        }

        .social-links a:hover {
            background-color: var(--accent-color);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 15px 0;
            }

            .nav-links {
                margin-top: 15px;
            }

            .nav-links li {
                margin: 0 10px;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .booking-container {
                flex-direction: column;
            }

            .booking-sidebar {
                flex: 1;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }

            .time-slots {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Success Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-icon {
            width: 80px;
            height: 80px;
            background-color: var(--success-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 2rem;
        }

        .modal h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .modal p {
            margin-bottom: 20px;
            color: var(--gray-color);
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-balance-scale"></i>
                    <span class="logo-text">Legal Ease</span>
                </div>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#booking">Book Appointment</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                @guest
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('login') }}" class="btn btn-outline">Sign In</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
                    </div>
                @else
                    <a href="{{ route('client.appointments.create') }}" class="btn btn-primary">Book Now</a>
                @endguest
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Professional Notary Services Made Easy</h1>
            <p>Book your notary appointment online with our convenient scheduling system. Fast, reliable, and
                professional services for all your document authentication needs.</p>
            <a href="#booking" class="btn btn-primary">Book Appointment</a>
        </div>
    </section>

    <!-- Booking Section -->
    <section class="booking-section" id="booking">
        <div class="container">
            <div class="section-title">
                <h2>Book Your Appointment</h2>
                <p>Select your preferred date and time for notary services</p>
            </div>
            <div class="booking-container">
                <div class="booking-form">
                    <form id="appointmentForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name</label>
                                <input type="text" id="firstName" class="form-control"
                                    placeholder="Enter your first name" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name</label>
                                <input type="text" id="lastName" class="form-control" placeholder="Enter your last name"
                                    required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" class="form-control" placeholder="Enter your email"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" class="form-control" placeholder="Enter your phone number"
                                    required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="documentType">Document Type</label>
                            <select id="documentType" class="form-control" required>
                                <option value="">Select document type</option>
                                <option value="affidavit">Affidavit</option>
                                <option value="spa">Special Power of Attorney</option>
                                <option value="deed">Deed of Sale</option>
                                <option value="contract">Contract</option>
                                <option value="affidavit-of-loss">Affidavit of Loss</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="notes">Additional Notes</label>
                            <textarea id="notes" class="form-control" rows="3"
                                placeholder="Any special requirements or notes"></textarea>
                        </div>

                        <div class="calendar-container">
                            <div class="calendar-header">
                                <h3>Select Date</h3>
                                <div>
                                    <button type="button" id="prevMonth" class="btn btn-outline btn-sm"><i
                                            class="fas fa-chevron-left"></i></button>
                                    <span id="currentMonth">October 2024</span>
                                    <button type="button" id="nextMonth" class="btn btn-outline btn-sm"><i
                                            class="fas fa-chevron-right"></i></button>
                                </div>
                            </div>
                            <div class="calendar-grid" id="calendarDates">
                                <!-- Calendar will be populated by JavaScript -->
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Select Time</label>
                            <div class="time-slots" id="timeSlots">
                                <!-- Time slots will be populated by JavaScript -->
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">Book
                            Appointment</button>
                    </form>
                </div>
                <div class="booking-sidebar">
                    <div class="office-info">
                        <h3>Office Information</h3>
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Address</strong>
                                <p> Legal Street, Oriental Mindoro, Philippines</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Office Hours</strong>
                                <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
                                <p>Saturday: 9:00 AM - 12:00 PM</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Contact</strong>
                                <p>+63 912 345 6789</p>
                                <p>info@legalease.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="office-info">
                        <h3>What to Bring</h3>
                        <div class="info-item">
                            <i class="fas fa-id-card"></i>
                            <div>
                                <strong>Valid ID</strong>
                                <p>Government-issued identification</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-file"></i>
                            <div>
                                <strong>Document</strong>
                                <p>Unsigned document to be notarized</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-money-bill"></i>
                            <div>
                                <strong>Payment</strong>
                                <p>Notarial fee (varies by document)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Notary Services</h2>
                <p>We provide a wide range of notarial services to meet your legal documentation needs</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h3>Affidavits</h3>
                    <p>Sworn statements for various legal purposes including loss, identity, and residency.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Special Power of Attorney</h3>
                    <p>Authorize someone to act on your behalf for specific transactions or decisions.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Deeds & Contracts</h3>
                    <p>Notarization of property deeds, sales agreements, and various contracts.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-passport"></i>
                    </div>
                    <h3>Document Authentication</h3>
                    <p>Certification of documents for travel, employment, or academic purposes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Clients Say</h2>
                <p>Read testimonials from our satisfied clients</p>
            </div>
            <div class="testimonials-container">
                <div class="testimonial">
                    <div class="testimonial-text">
                        "The online booking system made scheduling my notary appointment so convenient. I was in and out
                        in 15 minutes with my documents properly notarized."
                    </div>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/150?img=1" alt="Client">
                        <div class="author-info">
                            <h4>Glenford Macasa</h4>
                            <p>Business Owner</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial">
                    <div class="testimonial-text">
                        "Professional service with a modern touch. The reminder texts before my appointment were very
                        helpful. Will definitely use their services again."
                    </div>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/150?img=5" alt="Client">
                        <div class="author-info">
                            <h4>Silwen Galos</h4>
                            <p>Real Estate Agent</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Legal Ease</h3>
                    <p>Professional notary services with modern convenience. Book your appointment online and experience
                        efficient, reliable document authentication.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#booking">Book Appointment</a></li>
                        <li><a href="#testimonials">Testimonials</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="#">Affidavits</a></li>
                        <li><a href="#">Special Power of Attorney</a></li>
                        <li><a href="#">Deeds & Contracts</a></li>
                        <li><a href="#">Document Authentication</a></li>
                        <li><a href="#">Oaths & Affirmations</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i>Legal Street, Oriental Mindoro</li>
                        <li><i class="fas fa-phone"></i> +63 912 345 6789</li>
                        <li><i class="fas fa-envelope"></i> info@legalease.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9AM-5PM, Sat: 9AM-12PM</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 Legal Ease - Law Office Appointments System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Success Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-check"></i>
            </div>
            <h3>Appointment Booked Successfully!</h3>
            <p>Thank you for booking with Legal Ease. We have sent a confirmation email with your appointment details.
            </p>
            <p><strong>Date:</strong> <span id="confirmDate"></span></p>
            <p><strong>Time:</strong> <span id="confirmTime"></span></p>
            <button class="btn btn-primary" id="closeModal">Close</button>
        </div>
    </div>

    <!-- Auth Modal -->
    <div class="modal" id="authModal">
        <div class="modal-content">
            <div class="modal-icon" style="background-color: var(--primary-color);">
                <i class="fas fa-user"></i>
            </div>
            <h3>Authentication Required</h3>
            <p>Please sign in or create an account to book an appointment.</p>
            <div style="display: flex; gap: 10px; justify-content: center;">
                <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-outline">Sign Up</a>
            </div>
        </div>
    </div>

    <script>
        // Calendar functionality
        document.addEventListener('DOMContentLoaded', function () {
            const currentMonthElement = document.getElementById('currentMonth');
            const calendarDatesElement = document.getElementById('calendarDates');
            const timeSlotsElement = document.getElementById('timeSlots');
            const prevMonthButton = document.getElementById('prevMonth');
            const nextMonthButton = document.getElementById('nextMonth');
            const appointmentForm = document.getElementById('appointmentForm');
            const successModal = document.getElementById('successModal');
            const closeModalButton = document.getElementById('closeModal');
            const confirmDateElement = document.getElementById('confirmDate');
            const confirmTimeElement = document.getElementById('confirmTime');

            let currentDate = new Date();
            let selectedDate = null;
            let selectedTime = null;

            // Generate calendar
            function generateCalendar(date) {
                const year = date.getFullYear();
                const month = date.getMonth();

                // Update current month display
                currentMonthElement.textContent = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

                // Clear previous calendar
                calendarDatesElement.innerHTML = '';

                // Add day headers
                const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                days.forEach(day => {
                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    dayElement.textContent = day;
                    calendarDatesElement.appendChild(dayElement);
                });

                // Get first day of month and number of days
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();

                // Add empty cells for days before the first day of the month
                for (let i = 0; i < firstDay; i++) {
                    const emptyElement = document.createElement('div');
                    emptyElement.className = 'calendar-date disabled';
                    calendarDatesElement.appendChild(emptyElement);
                }

                // Add days of the month
                for (let i = 1; i <= daysInMonth; i++) {
                    const dateElement = document.createElement('div');
                    dateElement.className = 'calendar-date';
                    dateElement.textContent = i;

                    const currentDay = new Date(year, month, i);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    // Disable past dates and weekends
                    if (currentDay < today || currentDay.getDay() === 0 || currentDay.getDay() === 6) {
                        dateElement.classList.add('disabled');
                    } else {
                        dateElement.addEventListener('click', function () {
                            // Remove selected class from all dates
                            document.querySelectorAll('.calendar-date').forEach(el => {
                                el.classList.remove('selected');
                            });

                            // Add selected class to clicked date
                            dateElement.classList.add('selected');
                            selectedDate = currentDay;

                            // Generate time slots for selected date
                            generateTimeSlots();
                        });
                    }

                    calendarDatesElement.appendChild(dateElement);
                }
            }

            // Generate time slots
            function generateTimeSlots() {
                // Clear previous time slots
                timeSlotsElement.innerHTML = '';

                const timeSlots = [
                    '9:00 AM', '9:30 AM', '10:00 AM', '10:30 AM',
                    '11:00 AM', '11:30 AM', '1:00 PM', '1:30 PM',
                    '2:00 PM', '2:30 PM', '3:00 PM', '3:30 PM',
                    '4:00 PM', '4:30 PM'
                ];

                timeSlots.forEach(time => {
                    const timeSlotElement = document.createElement('div');
                    timeSlotElement.className = 'time-slot';
                    timeSlotElement.textContent = time;

                    // Randomly disable some time slots for demo purposes
                    if (Math.random() > 0.7) {
                        timeSlotElement.classList.add('disabled');
                    } else {
                        timeSlotElement.addEventListener('click', function () {
                            // Remove selected class from all time slots
                            document.querySelectorAll('.time-slot').forEach(el => {
                                el.classList.remove('selected');
                            });

                            // Add selected class to clicked time slot
                            timeSlotElement.classList.add('selected');
                            selectedTime = time;
                        });
                    }

                    timeSlotsElement.appendChild(timeSlotElement);
                });
            }

            // Initialize calendar
            generateCalendar(currentDate);

            // Month navigation
            prevMonthButton.addEventListener('click', function () {
                currentDate.setMonth(currentDate.getMonth() - 1);
                generateCalendar(currentDate);
            });

            nextMonthButton.addEventListener('click', function () {
                currentDate.setMonth(currentDate.getMonth() + 1);
                generateCalendar(currentDate);
            });

            // Form submission
            appointmentForm.addEventListener('submit', function (e) {
                e.preventDefault();

                // Check if user is authenticated
                const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};

                if (!isAuthenticated) {
                    // Show auth modal to guests
                    document.getElementById('authModal').style.display = 'flex';
                    return;
                }

                // If authenticated, redirect to the real booking page so the server-side form
                // can handle validation and persistence.
                window.location.href = '{{ route('client.appointments.create') }}';
            });

            // Close success modal
            closeModalButton.addEventListener('click', function () {
                successModal.style.display = 'none';
                // Reset form
                appointmentForm.reset();
                selectedDate = null;
                selectedTime = null;

                // Reset calendar and time slots
                document.querySelectorAll('.calendar-date').forEach(el => {
                    el.classList.remove('selected');
                });
                document.querySelectorAll('.time-slot').forEach(el => {
                    el.classList.remove('selected');
                });
            });

            // Handle "Book Now" clicks in navigation and hero buttons that point to #booking
            document.querySelectorAll('a[href="#booking"]').forEach(link => {
                link.addEventListener('click', function (e) {
                    const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
                    if (!isAuthenticated) {
                        e.preventDefault();
                        document.getElementById('authModal').style.display = 'flex';
                    } else {
                        // Redirect authenticated users to the real create page
                        e.preventDefault();
                        window.location.href = '{{ route('client.appointments.create') }}';
                    }
                });
            });

            // Close auth modal when clicking outside
            document.getElementById('authModal').addEventListener('click', function (e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>