<?php session_start(); ?>
<html>
<head>
<title>Mushkurahat Foundation</title>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="style.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>.active{background-color:red;}</style>
</head>
<body>
<nav class="n">
  <div class="logo"><i class="fa-brands fa-servicestack"></i><span>Mushkurahat Foundation</span></div>
  <ul class="u">
    <li><a href="donation.php" class="active"><i class="fa-solid fa-house"></i>HOME</a></li>
    <li><a href="aboutus.php" class="h">ABOUT US</a></li>
    <li><a href="contactus.php" class="h">CONTACT US</a></li>
    <li><a href="blog.php" class="h">BLOG</a></li>
    <li><a href="gallery.php" class="h">GALLERY</a></li>
    <?php if(isset($_SESSION['email'])): ?>
      <li><a href="profile.php" class="profile-btn"><i class="fa-solid fa-user"></i>PROFILE</a></li>
    <?php else: ?>
      <li><a href="home.php" class="login-btn">LOGIN</a></li>
    <?php endif; ?>
  </ul>
</nav>

<div class="container">
  <div class="wrapper">
    <?php for($i=1;$i<=8;$i++): ?>
      <div id="img-<?= $i ?>" class="slide"></div>
    <?php endfor; ?>
  </div>
  <div class="button-holder">
    <?php for($i=1;$i<=8;$i++): ?>
      <a href="#img-<?= $i ?>" class="button"></a>
    <?php endfor; ?>
  </div>
</div>

<div class="about-container">
  <div class="about-wrapper">
    <h1 align="center">Give Monthly</h1>
    <p class="p">Mushkurahat foundation<br>Monthly Create sustained impact. 
    Support verified projects. 
    Get regular updates.
     Save tax.
      Cancel anytime.</p>
  </div>
</div>

<div class="watch">
  <h1 align="center">CAUSES: LATEST CAUSES OF MUSHKURAHAT FOUNATION</h1>
</div>

<div class="headings">
  <div class="headings-wrapper">
    <?php
    $projects = [
      ["bheed.jpg","Help them by give them a blanket"],
      ["calf.jpg","Donate for the cattles who don't have anybody who cares them except us."],
      ["child.jpg","Donate for childs who don't have support for their parents to face this world"],
      ["cow.jpg","Donate for those childs who yearn after disease."],
      ["cow2.jpg","Donate for those childs who have been thrown after use."],
      ["deer.jpg","Donate for the animals who yearn after accient on roads and nobody cares about them"],
      ["crowd.jpg","Donate for those childs who are unable to go to school"],
      ["dog5.jpg","Donate for those child who don't have shelter in summer winter and rain."],
      ["old.jpg","Donate for senior citizens whose life has become hell now."],
      ["templep.jpg","Donate for handicapped people by a electric wheel chair."],
      ["dogwithmen.jpg","Donate for the men whose life has become hell now."]
    ];
    foreach($projects as $proj): ?>
      <div class="box">
        <img src="projectimages/<?= $proj[0] ?>">
        <p><?= $proj[1] ?></p>
        <a class="btn" href="form.html"><i class="fa-solid fa-indian-rupee-sign"></i>Donate </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<h1 align="center" class="add">How to help us</h1>
<div class="category-container">
   <?php if(!isset($_SESSION['email'])): ?>
  <div class="cat-box">
    <h1>Volunteer</h1>
    <p>you can be the part of our foundation by become a volunteer and help us by helping them</p>
    <a href="volunteer.html">Become a volunteer</a>
  </div>
<?php endif; ?>

  <div class="cat-box">
    <h1>Donar</h1>
    <p>you can be the part of our organization by donate us what you want to donate it will be a great help for us</p>
    <a href="form.html">Become a donor</a>
  </div>
  <div class="cat-box">
    <h1>Marketing</h1>
    <p>If you do not want to be volunteer and donar then share about our fondation on social media by advertising us and help us a huge.</p>
    <a>Share on Social media</a>
  </div>

  <div class="content content-1">
    <p>Sense of Fulfillment: Helping others can bring a deep sense of purpose and satisfaction. Builds Empathy and Compassion: Volunteering puts you in touch with people from different walks of life, enhancing your emotional intelligence. Skill Development: Gain or improve valuable skills like communication, teamwork, leadership, and time management.</p>
  </div>
  <div class="content content-2">
    <p>Feel Good Factor: Knowing your contribution makes a real difference can bring a deep sense of satisfaction. Sense of Purpose: Supporting a cause you care about gives your actions meaning and direction. Acts of Kindness: Donating promotes compassion and empathy, enriching your emotional well-being.</p>
  </div>
  <div class="content content-3">
    <p>Amplify a Cause: As a marketer, you help spread awareness of important missions—reaching people who may never have known how to help. Drive Donations: Your promotional efforts directly increase the resources available to those in need. Inspire Action: Your words, designs, or campaigns can inspire people to donate, volunteer, or share the message.</p>
  </div>
</div>

<div class="bottom-nav">
  <div class="bottom-nav-wrapper">
    <div class="name">
      <h1><i class="fa-brands fa-servicestack"></i> Mushkurahat foundation</h1>
    </div>
    <div id="bottom-nav-content" class="contact">
      <ul>contact
        <a href="contactus.php"><li><i class="fa-solid fa-address-card"></i>No-6,SectorNo-134, pushpvihar, Saket, delhi 11-00-17</li></a>
        <li><i class="fa-solid fa-mobile"></i>7505817673</li>
        <li><i class="fa-regular fa-envelope"></i>officialarakls@gmail.com</li>
      </ul>
    </div>
    <div id="bottom-nav-content" class="support">
      <ul>our support
        <li><a href="volunteer.html"><i class="fa-solid fa-handshake-angle"></i>Volunteer</a></li>
        <li><a href="contactus.php"><i class="fa-solid fa-address-book"></i>Contact us</a></li>
        <li><a href="reportbug.php"><i class="fa-solid fa-bug"></i>Report bugs</a></li>
        <li><a href="feedback.php"><i class="fa-solid fa-handshake"></i>feedback</a></li>
      </ul>
    </div>
  </div>
</div>

<div class="final-container">
  <div class="final-wrapper">
    <div class="final-list">
      <p>Follow us on:</p>
      <ul>
        <li><i class="fa-solid fa-arrow-right"></i></li>
        <li><i class="fa-brands fa-square-whatsapp"></i></li>
        <li><i class="fa-brands fa-facebook"></i></li>
        <li><i class="fa-brands fa-x-twitter"></i></li>
        <li><i class="fa-brands fa-square-instagram"></i></li>
      </ul>
    </div>
    <h1>© 2020 Mushkurahat Foundation. All rights reserved</h1>
    <h2>Founder Aditya</h2>
    <h3>Visitor Count: 11248137</h3>
    <h4>Terms & Condition || Privacy Policy</h4>
  </div>
</div>
</body>
</html>
