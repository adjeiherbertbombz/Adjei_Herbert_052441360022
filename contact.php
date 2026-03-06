<?php
session_start();

// Check if someone is logged in
$isLoggedIn = isset($_SESSION['islogged_in']);
$userData   = $isLoggedIn ? $_SESSION['user_data'] : null;
$profilePath = $userData ? "profiles/" . $userData['profile_image'] : "";


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

  <nav>
        <a href="index.html" id="logo">Vibes.</a>
        <div class="nav-links">
            <?php if($isLoggedIn):?>
            <a href="dashboard.php">Dashboard</a>
            <a href="shop.php">Shop</a>
            <a href="about.php">About</a>
            <?php else:?>
            <a href="index.html">Home</a>
            <a href="shop.php">Shop</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <?php endif?>
            <span class="separator"></span>
            <?php if ($isLoggedIn): ?>
                <div class="user-profile">
                    <img src="<?php echo $profilePath; ?>" alt="Profile Photo">
                    <div class="user-info">
                        <h3><?php echo $userData['fullname']; ?></h3>
                        <p><?php echo $userData['email']; ?></p>
                    </div>
                </div>
                <a href="logout.php" class="cta">Logout</a>
            <?php else: ?>
                <a href="login.php" class="cta">Login</a>
                <a href="register.php" class="cta">Join the club</a>
            <?php endif; ?>
        </div>
    </nav>
       <!-- Contact Section -->
    <section id="contact" class="contact-section" style="min-height:87vh;">
      <h2>Contact Us</h2>
      <div class="insideDiv">
        <div class="leftSide"></div>
        <div class="rightSide">
          <form action="#" method="POST" style="text-align: left">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required />

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required />

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <input type="submit" value="Send Message" />
          </form>
        </div>
      </div>
    </section>

</body>
</html>