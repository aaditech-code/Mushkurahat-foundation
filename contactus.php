<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - Mushkurahat Foundation</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
  <style>
    body {
      margin: 0;
     
      background-color: #f5f5f5;
      color: #333;
    }

    .header {
      background-color: #0d1b2a;
      padding: 20px;
      color: white;
      text-align: center;
      font-size: 2rem;
      font-weight: bold;
    }

    .contact-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 100px 20px;
      gap: 30px;
       font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .contact-box {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 30px;
      width: 500px;
    }

    .contact-box h2 {
      font-size: 28px;
      border-bottom: 3px solid #e63946;
      display: inline-block;
      margin-bottom: 20px;
    }

    .contact-info {
      margin: 20px 0;
      font-size: 18px;
    }

    .contact-info i {
      color: #e63946;
      margin-right: 10px;
    }

    .map-container {
      flex: 1;
      min-width: 300px;
    }

    iframe {
      width: 100%;
      height: 400px;
      border: none;
      border-radius: 12px;
    }

    .highlight {
      font-weight: bold;
    }
     footer {
            background-color: #e53935;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 14px;
        }
  </style>
</head>
<body>
 <nav class="n">
               <div class="logo"> 
                <i class="fa-brands fa-servicestack"></i>
                 <span>Mushkurahat Foundation</span>
               </div>
                <ul class="u">
                   <li> <a href="donation.php" class="h"> <i class="fa-solid fa-house"></i>HOME </a></li>
                    <li><a href="aboutus.php" class="h"> ABOUT US</a></li>
                      <li> <a href="contactus.php" class="active"> CONTACT US </a></li>
                      <li> <a href="blog.php" class="h"> BLOG</a></li>
                        <li>  <a href="gallery.php" class="h"> GALLERY </a></li>
             
                        </ul>
                        
                </nav>
  <div class="contact-container">
    <div class="contact-box">
      <h2>Contact Us</h2>
      <div class="contact-info">
        📞 <span class="highlight">Phone:</span> +91 7505817673
      </div>
      <div class="contact-info">
        📧 <span class="highlight">Email:</span> officialmushkurahat@gmail.com
      </div>
      <div class="contact-info">
        📍 <span class="highlight">Address:</span> No-6, Sector No-134, Pushp Vihar, Saket, Delhi 110017
      </div>
    </div>

    <div class="map-container">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d112094.78344540266!2d77.14740925432403!3d28.528072085302523!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce1e59e86509d%3A0x3d35b527e72bb6f!2sSaket%2C%20New%20Delhi%2C%20Delhi%20110017!5e0!3m2!1sen!2sin!4v1715706633043!5m2!1sen!2sin" allowfullscreen></iframe>
    </div>
  </div>
  <footer>
    &copy; <?php echo date("Y"); ?> Mushkurahat Foundation. All Rights Reserved.
</footer>
</body>
</html>
