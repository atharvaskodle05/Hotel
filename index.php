< !DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Heritage Hotels</title>
<link rel="stylesheet" href="stylee.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>
<!-- TOP BAR -->
<div class="top-bar">
<div class="top-left">
<span>Luxury Hospitality Since 1901</span>
</div>
<div class="top-right">
<a href="#" onclick="openModal('offersModal')">Offers</a>
<a href="#" onclick="openModal('membershipModal')">Membership</a>
<a href="#" onclick="openModal('contactModal')">Contact</a>
</div>
</div>
<!-- OFFERS MODAL -->
<div class="modal" id="offersModal">
<div class="modal-content">
<span class="close"
onclick="closeModal('offersModal')">&times;</span>
<h2>Exclusive Offers</h2>
<div class="popup-card">
<h3>Summer Escape</h3>
<p>Save up to 25% on luxury stays.</p>
</div>
<div class="popup-card">
<h3>Weekend Retreat</h3>
<p>Free breakfast and late checkout.</p>
</div>
</div>
</div>
<!-- MEMBERSHIP MODAL -->
<div class="modal" id="membershipModal">
<div class="modal-content">
<span class="close"
onclick="closeModal('membershipModal')">&times;</span>
<h2>Royal Rewards</h2>
<p>Join our loyalty program and enjoy:</p>
<ul>
<li>Exclusive Discounts</li>
<li>Room Upgrades</li>
<li>Priority Check-In</li>
<li>Dining Benefits</li>
</ul>
</div>
</div>
<!-- CONTACT MODAL -->
<div class="modal" id="contactModal">
<div class="modal-content">
<span class="close"
onclick="closeModal('contactModal')">&times;</span>
<h2>Contact Us</h2>
<form>
<input type="text" placeholder="Your Name">
<input type="email" placeholder="Email">
<textarea placeholder="Message"></textarea>
<button type="submit">Send Message</button>
</form>
</div>
</div>
<!-- HEADER -->
<header class="header">
<div class="logo">
<img src="https://cdn-icons-png.flaticon.com/512/139/139899.png">
<div>
<h2>Royal Heritage</h2>
<span>Luxury Hotels</span>
</div>
</div>
<!--nav-->
<nav class="navbar">
<ul>
<li><a href="#home">Home</a></li>
<li><a href="#destinations">Destinations</a></li>
<li><a href="#experiences">Experiences</a></li>
<li><a href="#collections">Collections</a></li>
<li><a href="#contact">Contact</a></li>
</ul>
</nav>
<div class="menu-btn">
<i class="fa-solid fa-bars"></i>
</div>
</header>
<!-- HERO -->
<section class="hero" id="home">
<div class="slide active">
<img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1800">
</div>
<div class="slide">
<img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=1800">
</div>
<div class="slide">
<img src="https://images.unsplash.com/photo-1522798514-97ceb8c4f1c8?w=1800">
</div>
<div class="hero-overlay">
<h1>Experience Timeless Luxury</h1>
<p>Curated hospitality, royal experiences and unforgettable stays.</p>
<a href="#booking" class="hero-btn">Book Your Stay</a>
</div>
</section>
<!-- BOOKING -->
<section class="booking" id="booking">
<div class="booking-container">
<div class="field">
<label>Destination</label>
<select>
<option>Select Destination</option>
<option>Delhi</option>
<option>Mumbai</option>
<option>Kolkata</option>
<option>Goa</option>
</select>
</div>
<div class="field">
<label>Check In</label>
<input type="date">
</div>
<div class="field">
<label>Check Out</label>
<input type="date">
</div>
<div class="field">
<label>Guests</label>
<select>
<option>1 Guest</option>
<option>2 Guests</option>
<option>3 Guests</option>
<option>4 Guests</option>
</select>
</div>
<button>
Search Hotels
</button>
</div>
</section>
<!-- DESTINATIONS -->
<section class="destinations" id="destinations">
<div class="section-title">
<span>DISCOVER</span>
<h2>Featured Destinations</h2>
</div>
<div class="destination-grid">
<div class="destination-card">
<img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?w=1200">
<div class="destination-content">
<h3>Goa Resorts</h3>
<p>Luxury beachfront experiences.</p>
</div>
</div>
<div class="destination-card">
<img src="https://images.unsplash.com/photo-1548013146-72479768bada?w=1200">
<div class="destination-content">
<h3>Royal Palaces</h3>
<p>Historic elegance and grandeur.</p>
</div>
</div>
<div class="destination-card">
<img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200">
<div class="destination-content">
<h3>City Hotels</h3>
<p>Premium urban luxury.</p>
</div>
</div>
</div>
</section>
<!-- EXPERIENCES -->
<section class="experiences" id="experiences">
<div class="section-title">
<span>EXPERIENCES</span>
<h2>Luxury Beyond Stay</h2>
<div class="experience-grid">
    <div class="experience-card">
        <i class="fas fa-utensils"></i>
        <h3>Fine Dining</h3>
        <p>Award-winning culinary experiences crafted by renowned chefs.</p>
    </div>
    <div class="experience-card">
        <i class="fas fa-spa"></i>
        <h3>Spa & Wellness</h3>
        <p>Rejuvenating therapies and wellness treatments.</p>
    </div>
    <div class="experience-card">
        <i class="fas fa-ring"></i>
        <h3>Luxury Weddings</h3>
        <p> Celebrate unforgettable moments in royal settings.</p>
    </div>
    <div class="experience-card">
        <i class="fas fa-briefcase"></i>
        <h3>Business Events</h3>
        <p>Premium meeting rooms and conference facilities.</p>
    </div>
    <div class="experience-card">
        <i class="fas fa-water-ladder"></i>
        <h3>Infinity Pool</h3>
        <p>Relax with stunning panoramic views and luxury comfort.</p>
    </div>
    <div class="experience-card">
        <i class="fas fa-dumbbell"></i>
        <h3>Fitness Centre</h3>
        <p>State-of-the-art gym with professional equipment.</p>
    </div>
</div>
</section>
<!-- COLLECTIONS -->
<section class="collections" id="collections">
<div class="section-title">
<span>COLLECTIONS</span>
<h2>Luxury Hotel Collections</h2>
</div>
<div class="collection-grid">
<div class="collection-large">
<img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1500">
<div class="collection-overlay">
<h3>Royal Heritage Suites</h3>
</div>
</div>
<div class="collection-small">
<div>
<img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200">
<h4>Luxury Rooms</h4>
</div>
<div>
<img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1200">
<h4>Dining Experiences</h4>
</div>
</div>
</div>
</section>
<!-- PROMOTION -->
<section class="promo">
<div class="promo-content">
<h2>Exclusive Summer Offer</h2>
<p>Save up to 25% on luxury stays.</p>
<a href="#">Explore Offer</a>
</div>
</section>
<!-- TESTIMONIALS -->
<section class="testimonials">
<div class="section-title">
<span>GUEST STORIES</span>
<h2>What Our Guests Say</h2>
</div>
<div class="testimonial-slider">
    <div class="testimonial-track">
        <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/women/44.jpg">
            <h3>Sarah Johnson</h3>
            <p>"Exceptional service and unforgettable hospitality."</p>
        </div>
        <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/men/32.jpg">
            <h3>Michael Brown</h3>
            <p>"One of the finest luxury experiences I've had."</p>
        </div>
        <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/women/65.jpg">
            <h3>Emily Davis</h3>
            <p>"Beautiful property and amazing staff."</p>
        </div>
        <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/men/45.jpg">
            <h3>James Wilson</h3>
            <p>"Outstanding dining and luxurious rooms."</p>
        </div>
        <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/women/52.jpg">
            <h3>Sophia Lee</h3>
            <p>"Perfect destination for a relaxing vacation."</p>
        </div>
        <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/men/55.jpg">
            <h3>David Smith</h3>
            <p>"Excellent staff and world-class hospitality."</p>
        </div>
    </div>
</div>
</div>
</section>
<!-- CONTACT -->
<section class="contact" id="contact">
<div class="section-title">
<span>GET IN TOUCH</span>
<h2>Lead Form</h2>
</div>
<form class="lead-form" action="save.php" method="POST">
<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email Address" required>
<input type="tel" name="phone" placeholder="Phone Number" required>
<select name="service" required>
<option>Select Service</option>
<option>Room Booking</option>
<option>Dining Reservation</option>
<option>Spa Booking</option>
<option>Wedding Inquiry</option>
</select>
<textarea name="message" placeholder="Your Message"></textarea>
<button type="submit">Submit Inquiry</button>
</form>
</section>
<!-- FOOTER -->
<footer>
<div class="footer-grid">
<div>
<h3>Royal Heritage</h3>
<p>Luxury hospitality reimagined.</p>
</div>
<div>
<h4>Quick Links</h4>
<a href="#">Home</a>
<a href="#">Hotels</a>
<a href="#">Offers</a>
</div>
<div>
<h4>Experiences</h4>
<a href="#">Dining</a>
<a href="#">Spa</a>
<a href="#">Events</a>
</div>
<div>
<h4>Follow Us</h4>
<div class="socials">
<i class="fab fa-facebook-f"></i>
<i class="fab fa-instagram"></i>
<i class="fab fa-twitter"></i>
<i class="fab fa-linkedin-in"></i>
</div>
</div>
</div>
<div class="copyright">
© 2026 Royal Heritage Hotels.
All Rights Reserved.
</div>
</footer>
<script src="script.js"></script>
</body>
</html>