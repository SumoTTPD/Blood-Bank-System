<?php include "header.php"; ?>

<div class="hero-section">
    <div class="hero-overlay">
        <div class="hero-content">
            <h1>Blood Bank System</h1>
            <p class="hero-subtitle">Donate blood. Save lives.</p>
            <a href="register.php" class="hero-btn">Become a Donor</a>
        </div>
    </div>
</div>

<div class="dev-credit">
    <p> 
        Developed by <span class="dev-name">Sumaiya Sharmeen</span>
    </p>
</div>

<div class="main-menu-container">
    <div class="menu-grid">
        <a href="register.php" class="menu-box">
            <i class="fa-solid fa-user-plus"></i>
            <span>Donor Registration</span>
        </a>
        <a href="request.php" class="menu-box">
            <i class="fa-solid fa-hand-holding-medical"></i>
            <span>Request Blood</span>
        </a>
        <a href="request_list.php" class="menu-box">
            <i class="fa-solid fa-list-ul"></i>
            <span>View Requests</span>
        </a>
        <a href="donor_list.php" class="menu-box">
            <i class="fa-solid fa-users"></i>
            <span>View Donors</span>
        </a>
        <a href="admin.php" class="menu-box">
            <i class="fa-solid fa-user-shield"></i>
            <span>Admin Dashboard</span>
        </a>
    </div>
</div>

<div class="why-donate">
    <div class="info-card">
        <h2>Why Donate Blood?</h2>
        <div class="red-line"></div>
        <p>Every drop of blood can save a life. Blood donation helps patients during surgeries, accidents, and emergencies. Your small contribution can be a great help for others.</p>
    </div>
</div>

<?php include "footer.php"; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    .content-wrapper { padding: 0 !important; max-width: none !important; display: block !important; }

    .hero-section {
        background: url('bloodbank.jpeg'); 
        background-size: cover;
        background-position: center;
        height: 450px; /* Reduced height slightly */
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
    }

    .hero-overlay {
        background: rgba(0, 0, 0, 0.6); 
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .hero-section h1 { 
        font-size: 3.5rem; /* Scaled down from 4.5 */
        margin-bottom: 5px; 
        font-weight: 900;
        text-transform: uppercase;
    }

    .hero-subtitle { 
        font-size: 1.6rem !important; /* Scaled down from 2.4 */
        margin-bottom: 25px; 
        font-weight: 700 !important; 
        color: #ffffff;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        letter-spacing: 1px;
    }
    
    .hero-btn {
        display: inline-block;
        background: #8B0000;
        color: white;
        padding: 12px 30px;
        text-decoration: none;
        border-radius: 50px;
        font-weight: bold;
        transition: 0.3s;
    }

    .hero-btn:hover { background: #a30000; transform: translateY(-2px); }

    /* Developer Credit - Much cleaner now */
    .dev-credit {
        background: #fdfdfd;
        padding: 15px 10px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }

    .dev-credit p { 
        margin: 0; 
        color: #666; 
        font-size: 1.1rem; /* Balanced size */
    }

    .dev-name { 
        color: #8B0000; 
        font-weight: 700; 
        font-size: 1.25rem; /* Pronounced but not huge */
        margin-left: 5px;
    }

    .main-menu-container { padding: 60px 20px; background: white; }
    .menu-grid { display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; max-width: 1100px; margin: 0 auto; }

    .menu-box {
        background-color: #8B0000;
        color: white;
        padding: 30px 15px;
        text-decoration: none;
        border-radius: 10px;
        width: 170px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        transition: 0.3s;
    }

    .menu-box i { font-size: 2rem; }
    .menu-box span { font-size: 0.95rem; font-weight: bold; }

    .menu-box:hover { background-color: #222; transform: translateY(-5px); }

    .why-donate { text-align: center; padding: 70px 20px; background: #f9f9f9; }
    .info-card { max-width: 800px; margin: 0 auto; }
    .red-line { width: 50px; height: 4px; background: #8B0000; margin: 15px auto; border-radius: 10px; }
    .why-donate h2 { color: #333; font-size: 2rem; }
    .why-donate p { color: #555; font-size: 1.1rem; line-height: 1.6; }
</style>