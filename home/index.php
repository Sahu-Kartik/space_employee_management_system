<?php
require "../includes/header.php";
?>

<style>
    body {
        background-color: #000000;
        background-image: radial-gradient(circle at top right, rgba(0, 150, 70, 0.3) 0%, rgba(0, 0, 0, 1) 60%);
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    /* Media Slider */
    .slider-container {
        width: 90%;
        max-width: 1200px;
        margin: 40px auto;
        height: 500px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0, 255, 100, 0.2);
        border: 2px solid rgba(0, 150, 70, 0.5);
        position: relative;
        background: #000;
    }
    
    .slider-container video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .slider-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.4);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        pointer-events: none;
    }
    
    .slider-overlay h1 {
        font-size: 3.5rem;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
        margin: 0;
        color: #fff;
    }
    
    .slider-overlay h2 {
        font-size: 1.5rem;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.8);
        color: #00b050;
        margin-top: 10px;
    }

    /* Navigation Grid */
    .features-section {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto 60px auto;
        text-align: center;
    }
    
    .features-section h2 {
        font-size: 2.5rem;
        color: #00b050;
        margin-bottom: 30px;
    }

    .grid-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        justify-content: center;
    }

    .grid-card {
        background: rgba(0, 0, 0, 0.65);
        border: 1px solid rgba(0, 150, 70, 0.3);
        border-radius: 16px;
        padding: 40px 20px;
        text-decoration: none;
        color: white;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.5);
    }

    .grid-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 24px rgba(0, 255, 100, 0.2);
        border-color: #00b050;
        background: rgba(0, 50, 20, 0.4);
    }

    .grid-card i {
        font-size: 3rem;
        color: #00b050;
    }

    .grid-card h3 {
        margin: 0;
        font-size: 1.5rem;
    }

    .grid-card p {
        margin: 0;
        color: #ccc;
        font-size: 0.9rem;
    }

    /* About & Contact Cards */
    .info-container {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
        width: 90%;
        max-width: 1200px;
        margin: 0 auto 60px auto;
    }
    
    .info-card {
        flex: 1;
        min-width: 300px;
        background: rgba(0, 0, 0, 0.65);
        border: 1px solid rgba(0, 150, 70, 0.3);
        border-radius: 16px;
        padding: 30px;
        text-align: left;
    }
    
    .info-card h1 {
        color: #00b050;
        margin-top: 0;
    }
    
    .info-card h2 {
        font-size: 1.1rem;
        color: #ddd;
        line-height: 1.6;
        font-weight: 300;
    }
    
    .info-card a {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #00b050;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        transition: background 0.3s;
    }
    
    .info-card a:hover {
        background: #008f40;
    }
</style>

<!-- Media Slider -->
<div class="slider-container">
    <video autoplay loop muted playsinline>
        <source src="../img/slider_video.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="slider-overlay">
        <h1>Welcome to SPACE</h1>
        <h2>Smart Personnel Administration and Company Ecosystem</h2>
    </div>
</div>

<!-- Features Grid Navigation -->
<div class="features-section">
    <h2>System Modules</h2>
    <div class="grid-container">
        
        <a href="<?php echo WEBURL; ?>/auth/admin_login.php" class="grid-card">
            <i class="fas fa-user-shield"></i>
            <h3>Admin Portal</h3>
            <p>Manage employees, payroll, and system analytics securely.</p>
        </a>

        <a href="<?php echo WEBURL; ?>/auth/sign_up.php" class="grid-card">
            <i class="fas fa-user-plus"></i>
            <h3>Employee Registration</h3>
            <p>New employee can register and request entry passes here.</p>
        </a>

        <a href="<?php echo WEBURL; ?>/auth/login.php" class="grid-card">
            <i class="fas fa-id-card"></i>
            <h3>Employee Dashboard</h3>
            <p>Check pass status, attendance, leaves, and salary.</p>
        </a>

        <a href="<?php echo WEBURL; ?>/leaves/employee_leave.php" class="grid-card">
            <i class="fas fa-calendar-alt"></i>
            <h3>Leave Management</h3>
            <p>Apply for leaves and track your approval status.</p>
        </a>

    </div>
</div>

<!-- Info Cards -->
<div class="info-container">
    <div class="info-card" id="about">
        <h1>About Us</h1>
        <h2>SPACE is one of the world's leading steel manufacturing companies, founded in 1907 and part of the SPACE Group, one of India's largest and most respected business conglomerates.</h2>
        <a href="https://www.space.com/corporate/our-organisation/company-profile/">Learn More</a>
    </div>
    <div class="info-card">
        <h1>Contact Us</h1>
        <h2>The world of SPACE is one without boundaries – growing, changing, and challenging. A world that embraces different skills, continuous innovation, sustainable growth and better quality of life.</h2>
        <a href="https://www.space.com/contact-us/">Get in Touch</a>
    </div>
</div>

<?php require "../includes/footer.php"; ?>
