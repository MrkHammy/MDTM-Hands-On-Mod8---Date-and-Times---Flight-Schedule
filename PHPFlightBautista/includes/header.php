<!-- Header Include -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="css/styles.css">
<header class="site-header">
    <div class="header-content">
        <div class="header-left">
            <img src="logo-circle.png" alt="HAU Airlines Logo" class="airline-logo">
            <div>
                <h1>HAU Airlines</h1>
                <p class="subtitle">International & Domestic Flights</p>
            </div>
        </div>        <div class="header-right">
            <div class="current-datetime">
                <i class="fas fa-clock"></i>
                <?php 
                date_default_timezone_set('Asia/Manila');
                echo date('l, F d, Y'); 
                ?><br>
                <span class="time-now"><?php echo date('H:i:s'); ?></span>
                <span class="tz-label">Asia/Manila</span>
            </div>
        </div>
    </div>
</header>
<div class="banner-wrapper">
    <img src="img/boracay.png" alt="Banner" class="header-banner">
    <div class="banner-text">FLIGHT SCHEDULE</div>
</div>
