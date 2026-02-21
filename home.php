<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}    

// Get user's bookings
$user_id = $_SESSION['user_id'];
$bookings_query = "SELECT b.*, r.room_number, r.room_type, r.price_per_night 
                   FROM bookings b 
                   JOIN rooms r ON b.room_id = r.id 
                   WHERE b.user_id = $user_id 
                   ORDER BY b.created_at DESC 
                   LIMIT 5";
$bookings_result = mysqli_query($conn, $bookings_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hotelbooking | Dashboard</title>
    <!-- Font Awesome 5 (free) -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <!-- Serif headings: Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* === global style (shared by all pages) === */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f6fc;
            color: #1e1e1e;
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
            line-height: 1.6;
        }

        h1, h2, h3, h4, .page-title, .logo, .nav-links a, .hero-title {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 600;
        }

        /* navigation (sticky on all pages) */
        .navbar {
            background: #0a1c2e;
            color: white;
            padding: 1rem 5%;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 16px rgba(0,20,40,0.5);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font-size: 2.2rem;
            letter-spacing: 1px;
            color: white;
        }
        .logo span {
            font-weight: 400;
            color: #b0d4f0;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 1.8rem;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 0;
            border-bottom: 2px solid transparent;
            transition: 0.2s;
            font-size: 1.1rem;
        }
        .nav-links a:hover {
            border-bottom-color: #ffffff;
            color: #d4eaff;
        }
        .nav-links a.active {
            border-bottom-color: #ffffff;
            color: #d4eaff;
        }
        .nav-links .logout-btn {
            background: #dc3545;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            border-bottom: none;
        }
        .nav-links .logout-btn:hover {
            background: #c82333;
            border-bottom: none;
        }

        /* page container (margin auto, max-width) */
        .page-container {
            max-width: 1300px;
            margin: 2.5rem auto;
            padding: 0 5%;
        }

        /* base card style (every page uses it) */
        .page-card {
            background: white;
            border-radius: 28px;
            padding: 2.2rem 2.8rem;
            margin-bottom: 3rem;
            box-shadow: 0 16px 32px rgba(0, 30, 60, 0.12);
            border: 1px solid #cbdbe9;
        }

        .page-title {
            font-size: 2.4rem;
            font-weight: 700;
            border-left: 8px solid #0f2f4f;
            padding-left: 1.5rem;
            margin-bottom: 2rem;
            color: #0a1c2e;
        }
        .page-title i {
            color: #1f4b75;
            margin-right: 1rem;
        }

        /* grids */
        .grid-2, .grid-3, .grid-4 {
            display: grid;
            grid-gap: 2rem;
            margin-top: 2rem;
        }
        .grid-2 { grid-template-columns: repeat(2,1fr); }
        .grid-3 { grid-template-columns: repeat(3,1fr); }
        .grid-4 { grid-template-columns: repeat(4,1fr); }

        /* image styling (real unsplash) */
        .real-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 20px;
            border: 3px solid white;
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }
        .real-image:hover {
            transform: scale(1.02);
        }
        .image-card {
            background: transparent;
            border-radius: 24px;
            overflow: hidden;
        }
        .image-caption {
            text-align: center;
            margin-top: 0.5rem;
            color: #0a1c2e;
            font-weight: 500;
            font-size: 0.95rem;
        }

        /* stats cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #f2f7fd;
            padding: 1.5rem;
            border-radius: 28px;
            border: 1px solid #bed3e8;
            text-align: center;
            transition: 0.15s;
        }
        .stat-card:hover {
            background: white;
            box-shadow: 0 12px 24px rgba(0,40,70,0.1);
        }
        .stat-card h3 {
            color: #0f2f4f;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }
        .stat-card .number {
            color: #0a1c2e;
            font-size: 2.5rem;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
        }

        /* bookings table */
        .bookings-table {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            border: 1px solid #cbdbe9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #e1edf7;
            color: #0a1c2e;
            font-weight: 600;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #a0c2db;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #cbdbe9;
            color: #1e3b4f;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .status-completed { background: #cce5ff; color: #004085; }
        
        .action-btn {
            padding: 5px 15px;
            background: #0a1c2e;
            color: white;
            text-decoration: none;
            border-radius: 40px;
            font-size: 12px;
            display: inline-block;
            transition: 0.2s;
        }
        .action-btn:hover {
            background: #1f4b75;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .book-now-btn {
            display: inline-block;
            padding: 12px 30px;
            background: #0a1c2e;
            color: white;
            text-decoration: none;
            border-radius: 60px;
            font-weight: 600;
            margin-top: 20px;
            transition: background 0.3s;
            border: 1px solid #608ab0;
        }
        .book-now-btn:hover {
            background: #1f4b75;
        }

        .welcome-card {
            background: linear-gradient(135deg, #e1edf7 0%, #f2f7fd 100%);
            border-radius: 28px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid #a0c2db;
        }

        .welcome-card h1 {
            color: #0a1c2e;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .welcome-card p {
            color: #1e3b4f;
            font-size: 1.1rem;
        }

        .hero-heading {
            font-size: 3.2rem;
            font-weight: 700;
            color: #0a1c2e;
            line-height: 1.2;
        }
        .hero-sub {
            font-size: 1.3rem;
            color: #2b4d6a;
            margin: 1rem 0 2rem;
        }

        .badge {
            background: #0f2f4f;
            color: white;
            padding: 0.25rem 1.2rem;
            border-radius: 40px;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .service-detailed-card {
            background: #f2f7fd;
            border-radius: 28px;
            padding: 1.8rem;
            border: 1px solid #bed3e8;
            transition: 0.15s;
        }
        .service-detailed-card:hover {
            background: white;
            box-shadow: 0 12px 24px rgba(0,40,70,0.1);
        }
        .service-icon {
            font-size: 2.8rem;
            color: #0a1c2e;
            margin-bottom: 0.8rem;
        }
        .service-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0a1c2e;
            margin-bottom: 0.8rem;
        }

        .rating-category-card {
            background: #f2f7fd;
            border-radius: 28px;
            padding: 1.8rem;
            border: 1px solid #bed3e8;
            text-align: center;
        }
        .rating-score {
            font-size: 2.8rem;
            font-weight: 700;
            color: #0a1c2e;
            line-height: 1.2;
        }
        .stars i {
            color: #f5b342;
        }

        .contact-info {
            display: flex;
            flex-wrap: wrap;
            gap: 2.5rem;
            background: #e1edf7;
            border-radius: 50px;
            padding: 2.2rem;
            border: 1px solid #a0c2db;
        }
        .contact-detail {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            font-size: 1.2rem;
        }

        @media (max-width: 900px) {
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
            .navbar { flex-direction: column; gap: 0.8rem; }
            .nav-links { justify-content: center; }
        }

        footer {
            text-align: center;
            padding: 2rem;
            color: #0a1c2e;
            background: #e1edf7;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <!-- ========== GLOBAL NAVIGATION ========== -->
    <header class="navbar">
        <div class="logo"><span>GRAND</span> HOTEL</div>
        <div class="nav-links">
            <a href="#home" class="active" onclick="showSection('home')">Home</a>
            <a href="#about" onclick="showSection('about')">About</a>
            <a href="#booking" onclick="showSection('booking')">Booking</a>
            <a href="#management" onclick="showSection('management')">Management</a>
            <a href="#services" onclick="showSection('services')">Services</a>
            <a href="#reviews" onclick="showSection('reviews')">Reviews</a>
            <a href="#events" onclick="showSection('events')">Events</a>
            <a href="#attractions" onclick="showSection('attractions')">Nearby</a>
            <a href="#contact" onclick="showSection('contact')">Contact</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <!-- ========== MAIN CONTENT CONTAINER ========== -->
    <main class="page-container" id="main-content">
        <!-- Dashboard Section (default view) -->
        <section id="dashboard-section" class="page-card">
            <div class="welcome-card">
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
                <p>We're glad to see you again at Grand Hotel. Manage your bookings, explore our services, or make a new reservation.</p>
                <a href="#booking" onclick="showSection('booking')" class="book-now-btn"><i class="fas fa-calendar-check"></i> Book a Room Now</a>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><i class="fas fa-suitcase"></i> Total Bookings</h3>
                    <div class="number"><?php 
                        $count_query = "SELECT COUNT(*) as total FROM bookings WHERE user_id = $user_id";
                        $count_result = mysqli_query($conn, $count_query);
                        $count = mysqli_fetch_assoc($count_result);
                        echo $count['total'];
                    ?></div>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-clock"></i> Active Bookings</h3>
                    <div class="number"><?php 
                        $active_query = "SELECT COUNT(*) as total FROM bookings WHERE user_id = $user_id AND status IN ('pending', 'confirmed')";
                        $active_result = mysqli_query($conn, $active_query);
                        $active = mysqli_fetch_assoc($active_result);
                        echo $active['total'];
                    ?></div>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-check-circle"></i> Completed Stays</h3>
                    <div class="number"><?php 
                        $completed_query = "SELECT COUNT(*) as total FROM bookings WHERE user_id = $user_id AND status = 'completed'";
                        $completed_result = mysqli_query($conn, $completed_query);
                        $completed = mysqli_fetch_assoc($completed_result);
                        echo $completed['total'];
                    ?></div>
                </div>
            </div>
            
            <h2 class="page-title"><i class="fas fa-history"></i> Recent Bookings</h2>
            
            <div class="bookings-table">
                <?php if (mysqli_num_rows($bookings_result) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Room</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Guests</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($booking = mysqli_fetch_assoc($bookings_result)): ?>
                            <tr>
                                <td><strong>Room <?php echo $booking['room_number']; ?></strong><br><small><?php echo $booking['room_type']; ?></small></td>
                                <td><?php echo date('M d, Y', strtotime($booking['check_in'])); ?></td>
                                <td><?php echo date('M d, Y', strtotime($booking['check_out'])); ?></td>
                                <td><?php echo $booking['guests']; ?></td>
                                <td><strong>$<?php echo number_format($booking['total_price'], 2); ?></strong></td>
                                <td>
                                    <span class="status-badge status-<?php echo $booking['status']; ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="booking_details.php?id=<?php echo $booking['id']; ?>" class="action-btn">View</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-times fa-3x" style="color: #a0c2db; margin-bottom: 1rem;"></i>
                        <p>You haven't made any bookings yet.</p>
                        <a href="#booking" onclick="showSection('booking')" style="color: #0a1c2e; text-decoration: none; font-weight: 600;">Browse available rooms →</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Home Section (Grand Hotel homepage) -->
        <section id="home-section" style="display: none;">
            <div class="page-card">
                <div style="margin-bottom: 2rem;">
                    <h1 class="hero-heading">GRAND HOTEL<br><span style="color:#1f4b75;">where the sky meets the tide</span></h1>
                    <p class="hero-sub">Perched on black cliffs · boutique luxury · endless blue horizons</p>
                </div>
                
                <div style="margin: 2.5rem 0;">
                    <h3 style="font-size: 1.8rem; color:#0a1c2e; margin-bottom:1.5rem;"><i class="fas fa-camera"></i> hotel overview</h3>
                    <div class="grid-4">
                        <div class="image-card"><img class="real-image" src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop" alt="Hotel exterior"><div class="image-caption">grand facade · black stone</div></div>
                        <div class="image-card"><img class="real-image" src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400&h=250&fit=crop" alt="Infinity pool"><div class="image-caption">infinity pool · ocean edge</div></div>
                        <div class="image-card"><img class="real-image" src="https://images.unsplash.com/photo-1600334129128-685c5582fd35?w=400&h=250&fit=crop" alt="Blue spa"><div class="image-caption">blue spa · serenity</div></div>
                        <div class="image-card"><img class="real-image" src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400&h=250&fit=crop" alt="Restaurant"><div class="image-caption">cliff restaurant · seafood grill</div></div>
                        <div class="image-card"><img class="real-image" src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=400&h=250&fit=crop" alt="Ocean suite"><div class="image-caption">ocean suite · private terrace</div></div>
                        <div class="image-card"><img class="real-image" src="https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=400&h=250&fit=crop" alt="Marina"><div class="image-caption">private marina · yacht</div></div>
                        <div class="image-card"><img class="real-image" src="https://images.unsplash.com/photo-1544984243-ec57ea16fe25?w=400&h=250&fit=crop" alt="Lighthouse view"><div class="image-caption">lighthouse view from hotel</div></div>
                        <div class="image-card"><img class="real-image" src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=400&h=250&fit=crop" alt="Gym"><div class="image-caption">black iron gym · ocean view</div></div>
                    </div>
                </div>
                
                <div style="background: #e7f0f9; border-radius: 48px; padding: 2.5rem; margin: 2rem 0;">
                    <h2 style="font-size: 2.4rem; color:#0a1c2e; margin-bottom:2rem;"><i class="fas fa-star" style="color:#1f4b75;"></i> why choose grand hotel</h2>
                    <div class="grid-2" style="align-items: center;">
                        <div>
                            <div style="display: flex; gap: 1.2rem; margin-bottom: 2rem;"><i class="fas fa-medal" style="font-size:2.5rem; color:#0f2f4f;"></i><div><h3 style="font-size:1.6rem;">unmatched location</h3><p>Directly on the black rock coastline – the only hotel with private access to tidal caves and sunset cliffs.</p></div></div>
                            <div style="display: flex; gap: 1.2rem; margin-bottom: 2rem;"><i class="fas fa-wine-glass-alt" style="font-size:2.5rem; color:#0f2f4f;"></i><div><h3 style="font-size:1.6rem;">curated experiences</h3><p>Whale watching, private sailing, and sommelier-led tastings in our basalt wine cellar.</p></div></div>
                            <div style="display: flex; gap: 1.2rem; margin-bottom: 2rem;"><i class="fas fa-leaf" style="font-size:2.5rem; color:#0f2f4f;"></i><div><h3 style="font-size:1.6rem;">sustainable luxury</h3><p>Fully solar-powered, organic linens, and zero‑plastic bathrooms – without compromising comfort.</p></div></div>
                        </div>
                        <div class="grid-2" style="gap:1.2rem;">
                            <img class="real-image" style="height:160px;" src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=400&h=250&fit=crop" alt="Cliff view">
                            <img class="real-image" style="height:160px;" src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop" alt="Hotel building">
                            <img class="real-image" style="height:160px;" src="https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=400&h=250&fit=crop" alt="Wine cellar">
                            <img class="real-image" style="height:160px;" src="https://images.unsplash.com/photo-1602002418082-a4443e081dd1?w=400&h=250&fit=crop" alt="Spa treatment">
                        </div>
                    </div>
                </div>
                
                <div class="grid-2" style="margin-top:1rem;">
                    <img class="real-image" style="height:180px;" src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=600&h=300&fit=crop" alt="Reception">
                    <img class="real-image" style="height:180px;" src="https://images.unsplash.com/photo-1582719508461-905c673771fd?w=600&h=300&fit=crop" alt="Lobby">
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about-section" style="display: none;">
            <div class="page-card">
                <h2 class="page-title"><i class="fas fa-water"></i> About us</h2>
                <div style="margin-bottom: 2.5rem; background:#f2f7fd; border-radius:28px; padding:2rem;">
                    <p><span class="badge">EST. 1912 · 113 YEARS</span></p>
                    <p style="font-size:1.3rem;">Grand Hotel first opened its doors in <strong>1912</strong>, making it <strong>113 years</strong> old in 2025. What began as a seaside inn for travelers has grown into a <strong>5‑acre (approx. 21,000 m²)</strong> cliffside estate, blending historic charm with modern luxury. The property includes the main building, private beach, gardens, and a marina.</p>
                </div>
                <div class="grid-2" style="margin: 1rem 0;">
                    <div style="background: #e1edf7; border-radius: 28px; padding: 2rem;">
                        <h3 style="font-size: 2rem; color:#0a1c2e; margin-bottom:1.5rem;"><i class="fas fa-handshake"></i> hotel collaborations</h3>
                        <ul style="list-style: none; font-size: 1.2rem;">
                            <li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> Veuve Clicquot · champagne bar</li>
                            <li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> Ferrari Trento · official wine</li>
                            <li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> La Mer · spa exclusivity</li>
                            <li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> BMW i · electric fleet</li>
                        </ul>
                    </div>
                    <div style="background: #e1edf7; border-radius: 28px; padding: 2rem;">
                        <h3 style="font-size: 2rem; color:#0a1c2e; margin-bottom:1.5rem;"><i class="fas fa-crown"></i> grand celebrities</h3>
                        <p>Audrey Hepburn (1965), Frank Sinatra (1972), Princess Grace (1983), George Clooney (2015), Cate Blanchett (2022).</p>
                    </div>
                </div>
                <div class="grid-4" style="margin-top: 2rem;">
                    <div class="rating-category-card"><span class="rating-score">113</span> years</div>
                    <div class="rating-category-card"><span class="rating-score">5</span> acres</div>
                    <div class="rating-category-card"><span class="rating-score">20+</span> collab</div>
                    <div class="rating-category-card"><span class="rating-score">40+</span> celebs</div>
                </div>
            </div>
        </section>

        <!-- Booking Section -->
        <section id="booking-section" style="display: none;">
            <div class="page-card">
                <h2 class="page-title"><i class="fas fa-calendar-alt"></i> Booking</h2>
                <div class="booking-form" style="margin-bottom: 2.5rem; background:#e1edf7; border-radius:32px; padding:2.2rem; border:1px solid #a0c2db;">
                    <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 1.8rem; margin-bottom: 1.8rem;">
                        <div class="form-group" style="flex: 1 1 200px;"><label>arrival</label><input type="date" value="2025-08-01" style="width:100%; padding:0.9rem 1.2rem; border:1px solid #96b8d4; border-radius:60px;"></div>
                        <div class="form-group" style="flex: 1 1 200px;"><label>departure</label><input type="date" value="2025-08-07" style="width:100%; padding:0.9rem 1.2rem; border:1px solid #96b8d4; border-radius:60px;"></div>
                    </div>
                    <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 1.8rem; margin-bottom: 1.8rem;">
                        <div class="form-group" style="flex: 1 1 200px;"><label>adults</label><select style="width:100%; padding:0.9rem 1.2rem; border:1px solid #96b8d4; border-radius:60px;"><option>2</option><option>1</option><option>3</option><option>4</option></select></div>
                        <div class="form-group" style="flex: 1 1 200px;"><label>children</label><select style="width:100%; padding:0.9rem 1.2rem; border:1px solid #96b8d4; border-radius:60px;"><option>0</option><option>1</option><option>2</option><option>3</option></select></div>
                        <div class="form-group" style="flex: 1 1 200px;"><label>room</label><select style="width:100%; padding:0.9rem 1.2rem; border:1px solid #96b8d4; border-radius:60px;"><option>deluxe ocean</option><option>cliff suite</option><option>lighthouse</option><option>presidential</option></select></div>
                    </div>
                    <button class="btn" style="background:#0a1c2e; color:white; border:none; padding:0.9rem 2.8rem; border-radius:60px; font-size:1.2rem; cursor:pointer;"><i class="fas fa-magnifying-glass"></i> check availability</button>
                </div>
                <div class="grid-2">
                    <div class="info-card" style="background:#e1edf7; padding:2rem; border-radius:28px;">
                        <h3><i class="fas fa-mobile-alt"></i> online / <i class="fas fa-phone"></i> offline</h3>
                        <p>Website, Expedia, or call +1 (888) 297-2583</p>
                        <h3><i class="fas fa-tags"></i> discounts</h3>
                        <p>Early bird 15% · Last minute 10% · Member 12%</p>
                    </div>
                    <div class="info-card" style="background:#e1edf7; padding:2rem; border-radius:28px;">
                        <h3><i class="fas fa-dollar-sign"></i> cost overview</h3>
                        <p>Deluxe $680 · Cliff suite $980 · Lighthouse $520 + taxes</p>
                        <h3><i class="fas fa-clock"></i> cancellation</h3>
                        <p>Free up to 14 days · 50% 7‑13 days · 0% under 7 days</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Management Section -->
        <section id="management-section" style="display: none;">
            <div class="page-card">
                <h2 class="page-title"><i class="fas fa-anchor"></i> Management & key personnel</h2>
                <div class="grid-3">
                    <div class="staff-card" style="background:#e1edf7; border-radius:28px; padding:1.8rem; border:1px solid #a0c2db;"><i class="fas fa-user-tie fa-3x"></i><div style="font-size:1.6rem; font-weight:700; color:#0a1c2e;">Helena Blackwood</div><div>General Manager</div><div style="display:flex; align-items:center; gap:0.8rem; margin:0.5rem 0;"><i class="fas fa-phone-alt"></i> +1 (888) 297-1001</div><div style="display:flex; align-items:center; gap:0.8rem;"><i class="fas fa-envelope"></i> h.blackwood@grandhotel.com</div></div>
                    <div class="staff-card" style="background:#e1edf7; border-radius:28px; padding:1.8rem; border:1px solid #a0c2db;"><i class="fas fa-utensils fa-3x"></i><div style="font-size:1.6rem; font-weight:700; color:#0a1c2e;">Naomi Blue</div><div>Executive Chef</div><div style="display:flex; align-items:center; gap:0.8rem; margin:0.5rem 0;"><i class="fas fa-phone-alt"></i> +1 (888) 297-1002</div><div style="display:flex; align-items:center; gap:0.8rem;"><i class="fas fa-envelope"></i> n.blue@grandhotel.com</div></div>
                    <div class="staff-card" style="background:#e1edf7; border-radius:28px; padding:1.8rem; border:1px solid #a0c2db;"><i class="fas fa-hard-hat fa-3x"></i><div style="font-size:1.6rem; font-weight:700; color:#0a1c2e;">James Kerr</div><div>Ops Director</div><div style="display:flex; align-items:center; gap:0.8rem; margin:0.5rem 0;"><i class="fas fa-phone-alt"></i> +1 (888) 297-1003</div><div style="display:flex; align-items:center; gap:0.8rem;"><i class="fas fa-envelope"></i> j.kerr@grandhotel.com</div></div>
                    <div class="staff-card" style="background:#e1edf7; border-radius:28px; padding:1.8rem; border:1px solid #a0c2db;"><i class="fas fa-broom fa-3x"></i><div style="font-size:1.6rem; font-weight:700; color:#0a1c2e;">Eliza Stone</div><div>Housekeeping Mgr</div><div style="display:flex; align-items:center; gap:0.8rem; margin:0.5rem 0;"><i class="fas fa-phone-alt"></i> +1 (888) 297-1004</div><div style="display:flex; align-items:center; gap:0.8rem;"><i class="fas fa-envelope"></i> e.stone@grandhotel.com</div></div>
                    <div class="staff-card" style="background:#e1edf7; border-radius:28px; padding:1.8rem; border:1px solid #a0c2db;"><i class="fas fa-calendar-alt fa-3x"></i><div style="font-size:1.6rem; font-weight:700; color:#0a1c2e;">Marcus Cole</div><div>Events Manager</div><div style="display:flex; align-items:center; gap:0.8rem; margin:0.5rem 0;"><i class="fas fa-phone-alt"></i> +1 (888) 297-1005</div><div style="display:flex; align-items:center; gap:0.8rem;"><i class="fas fa-envelope"></i> m.cole@grandhotel.com</div></div>
                    <div class="staff-card" style="background:#e1edf7; border-radius:28px; padding:1.8rem; border:1px solid #a0c2db;"><i class="fas fa-user-md fa-3x"></i><div style="font-size:1.6rem; font-weight:700; color:#0a1c2e;">Dr. Anjali Roy</div><div>Guest Experience</div><div style="display:flex; align-items:center; gap:0.8rem; margin:0.5rem 0;"><i class="fas fa-phone-alt"></i> +1 (888) 297-1006</div><div style="display:flex; align-items:center; gap:0.8rem;"><i class="fas fa-envelope"></i> a.roy@grandhotel.com</div></div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services-section" style="display: none;">
            <div class="page-card">
                <h2 class="page-title"><i class="fas fa-concierge-bell"></i> Our services</h2>
                <div class="grid-2">
                    <div class="service-detailed-card"><i class="fas fa-utensils service-icon"></i><div class="service-title">Restaurant</div><img class="real-image" src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&h=400&fit=crop" alt="Restaurant"><div class="service-desc" style="margin-top:1rem;">Cliffside fine dining with ocean view. Breakfast 7–11am, dinner 6–10pm. Chef's tasting menu available.</div></div>
                    <div class="service-detailed-card"><i class="fas fa-broom service-icon"></i><div class="service-title">Housekeeping</div><img class="real-image" src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=600&h=400&fit=crop" alt="Housekeeping"><div class="service-desc" style="margin-top:1rem;">Twice-daily service, eco-friendly products, same-day laundry, turndown with chocolates.</div></div>
                    <div class="service-detailed-card"><i class="fas fa-wifi service-icon"></i><div class="service-title">Free WiFi</div><img class="real-image" src="https://images.unsplash.com/photo-1584433144859-1fc3ab64a957?w=600&h=400&fit=crop" alt="WiFi"><div class="service-desc" style="margin-top:1rem;">Gigabit fiber throughout hotel, no bandwidth limits, secure and free for guests.</div></div>
                    <div class="service-detailed-card"><i class="fas fa-tv service-icon"></i><div class="service-title">Room appliances</div><img class="real-image" src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=600&h=400&fit=crop" alt="Room appliances"><div class="service-desc" style="margin-top:1rem;">55" smart TV, Nespresso, minibar, Dyson fan, illy coffee maker in suites.</div></div>
                    <div class="service-detailed-card"><i class="fas fa-car service-icon"></i><div class="service-title">Vehicle services</div><img class="real-image" src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&h=400&fit=crop" alt="Car service"><div class="service-desc" style="margin-top:1rem;">Valet parking, EV charging, airport transfers, luxury car rentals, yacht charters.</div></div>
                    <div class="service-detailed-card"><i class="fas fa-swimmer service-icon"></i><div class="service-title">Pool & wellness</div><img class="real-image" src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=600&h=400&fit=crop" alt="Pool"><div class="service-desc" style="margin-top:1rem;">Heated infinity pool, hydrotherapy, sauna, steam room. Poolside service daily.</div></div>
                </div>
            </div>
        </section>

        <!-- Reviews Section -->
        <section id="reviews-section" style="display: none;">
            <div class="page-card">
                <h2 class="page-title"><i class="fas fa-star"></i> Ratings & reviews</h2>
                <div class="grid-2" style="margin-bottom:2rem;">
                    <div><p style="font-size:1.3rem;">Based on <strong>2,180 verified guest reviews</strong> (2024–2025).</p></div>
                    <div class="rating-category-card"><span class="rating-label" style="font-size:1.4rem; font-weight:600; color:#1f4b75;">Overall</span><span class="rating-score">4.92</span><span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span></div>
                </div>
                <div class="grid-3">
                    <div class="rating-category-card"><i class="fas fa-smile fa-2x"></i><div class="rating-label">Hospitality</div><div class="rating-score">4.95</div><span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span></div>
                    <div class="rating-category-card"><i class="fas fa-building fa-2x"></i><div class="rating-label">Facilities</div><div class="rating-score">4.88</div><span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></span></div>
                    <div class="rating-category-card"><i class="fas fa-utensils fa-2x"></i><div class="rating-label">Food</div><div class="rating-score">4.93</div><span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span></div>
                    <div class="rating-category-card"><i class="fas fa-bed fa-2x"></i><div class="rating-label">Room</div><div class="rating-score">4.90</div><span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span></div>
                    <div class="rating-category-card"><i class="fas fa-tree fa-2x"></i><div class="rating-label">Ambience</div><div class="rating-score">4.96</div><span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span></div>
                    <img class="real-image" src="https://images.unsplash.com/photo-1582719508461-905c673771fd?w=600&h=300&fit=crop" alt="Ambience">
                </div>
                <div class="suggestion-card" style="margin-top:2rem; background:#e1edf7; border-radius:28px; padding:2rem;">
                    <h3><i class="fas fa-lightbulb"></i> Guest suggestions</h3>
                    <div class="grid-2">
                        <ul style="list-style:none;"><li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> More vegan options (June 2025)</li><li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> Later check-out for members</li><li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> Extra outlets (completed)</li></ul>
                        <ul style="list-style:none;"><li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> Yoga on terrace</li><li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> Quieter AC (solved)</li><li><i class="fas fa-check-circle" style="color:#1f4b75;"></i> More tours (now 3 daily)</li></ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Events Section -->
        <section id="events-section" style="display: none;">
            <div class="page-card">
                <h2 class="page-title"><i class="fas fa-champagne-glasses"></i> Meetings & events</h2>
                <div class="grid-3">
                    <div class="event-card" style="background:#f2f7fd; border-radius:28px; padding:1.8rem; border:1px solid #bed3e8;">
                        <img class="real-image" style="height:160px;" src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600&h=400&fit=crop" alt="Atlantic hall">
                        <div class="service-title" style="margin-top:1rem;">Atlantic hall</div>
                        <div class="service-desc"><i class="fas fa-users"></i> Capacity: 250 (theatre) / 180 (banquet)<br><i class="fas fa-utensils"></i> Catering: gourmet plated or buffet<br><i class="fas fa-coins"></i> Cost: $4,500/day (incl. AV)</div>
                    </div>
                    <div class="event-card" style="background:#f2f7fd; border-radius:28px; padding:1.8rem; border:1px solid #bed3e8;">
                        <img class="real-image" style="height:160px;" src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=600&h=400&fit=crop" alt="Blue terrace">
                        <div class="service-title" style="margin-top:1rem;">Blue terrace</div>
                        <div class="service-desc"><i class="fas fa-users"></i> Capacity: 200 (outdoor ceremony)<br><i class="fas fa-utensils"></i> Catering: champagne reception + seafood<br><i class="fas fa-coins"></i> Cost: $3,800/day</div>
                    </div>
                    <div class="event-card" style="background:#f2f7fd; border-radius:28px; padding:1.8rem; border:1px solid #bed3e8;">
                        <img class="real-image" style="height:160px;" src="https://images.unsplash.com/photo-1572025442646-866d16c84a54?w=600&h=400&fit=crop" alt="Boardroom">
                        <div class="service-title" style="margin-top:1rem;">Boardroom</div>
                        <div class="service-desc"><i class="fas fa-users"></i> Capacity: 20 (conference style)<br><i class="fas fa-utensils"></i> Catering: executive lunch / coffee breaks<br><i class="fas fa-coins"></i> Cost: $1,200/day</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Attractions Section -->
        <section id="attractions-section" style="display: none;">
            <div class="page-card">
                <h2 class="page-title"><i class="fas fa-map-location-dot"></i> Nearby attractions</h2>
                <div class="grid-4">
                    <div><img class="real-image" src="https://images.unsplash.com/photo-1518709268805-07e9046278d9?w=400&h=250&fit=crop" alt="Lighthouse"><div class="image-caption">black rock lighthouse (0.6mi)</div></div>
                    <div><img class="real-image" src="https://images.unsplash.com/photo-1566125881257-7d6f2c5b3c9a?w=400&h=250&fit=crop" alt="Museum"><div class="image-caption">maritime museum (1.2mi)</div></div>
                    <div><img class="real-image" src="https://images.unsplash.com/photo-1519331379826-f10be5486c6f?w=400&h=250&fit=crop" alt="Park"><div class="image-caption">cliffside park (0.3mi)</div></div>
                    <div><img class="real-image" src="https://images.unsplash.com/photo-1565967511849-76a60a516170?w=400&h=250&fit=crop" alt="Tide pools"><div class="image-caption">tidal pools (0.2mi)</div></div>
                    <div><img class="real-image" src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=250&fit=crop" alt="Sunset point"><div class="image-caption">sunset point (0.7mi)</div></div>
                    <div><img class="real-image" src="https://images.unsplash.com/photo-1580137189272-c9379f8864fd?w=400&h=250&fit=crop" alt="Sea caves"><div class="image-caption">sea caves (2.3mi)</div></div>
                    <div><img class="real-image" src="https://images.unsplash.com/photo-1575550959106-5a7defe28b56?w=400&h=250&fit=crop" alt="Whale watching"><div class="image-caption">whale lookout (seasonal)</div></div>
                    <div><img class="real-image" src="https://images.unsplash.com/photo-1594756202469-9ff9799b2e4e?w=400&h=250&fit=crop" alt="Gemstone cove"><div class="image-caption">gemstone cove (1.8mi)</div></div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact-section" style="display: none;">
            <div class="page-card">
                <h2 class="page-title"><i class="fas fa-address-book"></i> Contact us</h2>
                <div class="contact-info">
                    <div class="contact-detail"><i class="fas fa-phone fa-2x"></i> +1 (888) 297-BLUE</div>
                    <div class="contact-detail"><i class="fas fa-envelope fa-2x"></i> stay@grandhotel.com</div>
                    <div class="contact-detail"><i class="fas fa-map-marker-alt fa-2x"></i> 40 Blackrock Point</div>
                </div>
                <div style="display: flex; gap: 2rem; margin-top: 2rem; flex-wrap: wrap;">
                    <img class="real-image" style="height:180px; flex:1;" src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&h=300&fit=crop" alt="Hotel exterior">
                    <img class="real-image" style="height:180px; flex:1;" src="https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=600&h=300&fit=crop" alt="Reception desk">
                </div>
                <div style="margin-top: 2rem; background:#e1edf7; border-radius:28px; padding:2rem;">
                    <h3><i class="fas fa-clock"></i> Office Hours</h3>
                    <p>Monday - Sunday: 24/7 Reception</p>
                    <p>Management Office: 9:00 AM - 6:00 PM</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2025 GRAND HOTEL · All rights reserved · Blue · Black · White</p>
    </footer>

    <script>
        // Function to show/hide sections
        function showSection(sectionId) {
            // Hide all sections
            const sections = [
                'dashboard-section',
                'home-section',
                'about-section',
                'booking-section',
                'management-section',
                'services-section',
                'reviews-section',
                'events-section',
                'attractions-section',
                'contact-section'
            ];
            
            sections.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.style.display = 'none';
                }
            });
            
            // Show selected section
            const selectedSection = document.getElementById(sectionId + '-section');
            if (selectedSection) {
                selectedSection.style.display = 'block';
            }
            
            // Update active class in navigation
            document.querySelectorAll('.nav-links a').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('onclick')?.includes(sectionId)) {
                    link.classList.add('active');
                }
            });
            
            // Update URL hash
            history.pushState(null, null, '#' + sectionId);
        }

        // Initialize based on URL hash or show dashboard by default
        window.addEventListener('load', () => {
            const hash = window.location.hash.substring(1);
            if (hash && ['home', 'about', 'booking', 'management', 'services', 'reviews', 'events', 'attractions', 'contact'].includes(hash)) {
                showSection(hash);
            } else {
                // Show dashboard by default
                showSection('dashboard');
            }
        });

        // Handle browser back/forward buttons
        window.addEventListener('popstate', () => {
            const hash = window.location.hash.substring(1);
            if (hash && ['home', 'about', 'booking', 'management', 'services', 'reviews', 'events', 'attractions', 'contact'].includes(hash)) {
                showSection(hash);
            } else {
                showSection('dashboard');
            }
        });
    </script>
</body>
</html>