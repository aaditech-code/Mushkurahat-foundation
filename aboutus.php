<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Give</title>
   <link rel="stylesheet" href="style.css">
   <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
      
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: #f7f7f7;
      color: #333;
    }

     
     
    

    

    .about-section {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding: 3rem 2rem;
      background: linear-gradient(to right, #f2f2f2 60%, #e0f7fa 40%);
      flex-wrap: wrap;
    }

    .text-content {
      max-width: 60%;
      
    }

    .text-content h2 {
      font-size: 2rem;
      margin-bottom: 1rem;
      border-bottom: 3px solid #e63946;
      display: inline-block;
      padding-bottom: 0.3rem;
    }

    .text-content p {
      font-size: 1.05rem;
      line-height: 1.8;
      color: #555;
    }

    .image-content img {
      width: 350px;
      border-radius: 10px;
    }

    .stats {
      display: flex;
      justify-content: space-around;
      padding: 2rem;
      background: white;
      border-top: 1px solid #ddd;
      flex-wrap: wrap;
    }

    .stat h3 {
      color: #e63946;
      font-size: 1.8rem;
    }

    .stat p {
      font-size: 0.95rem;
      color: #666;
      text-align: center;
    }

    .founder-section {
      display: flex;
      gap: 2rem;
      padding: 3rem 2rem;
      max-width: 1200px;
      margin: auto;
      flex-wrap: wrap;
      justify-content: center;
    }

    .founder-image img {
      width: 320px;
      border-radius: 10px;
    }

    .founder-text {
      flex: 1;
      min-width: 300px;
    }

    .founder-text h2 {
      font-size: 1.8rem;
      margin-bottom: 1rem;
      border-bottom: 3px solid #e63946;
      display: inline-block;
      padding-bottom: 0.3rem;
    }

    .founder-text p {
      margin-bottom: 1rem;
      line-height: 1.7;
      font-size: 1.05rem;
      color: #444;
    }

    .signature {
      font-style: italic;
      font-weight: bold;
      margin-top: 1.5rem;
      color: #000;
    }

    .values-section {
      text-align: center;
      padding: 3rem 2rem;
      max-width: 1200px;
      margin: auto;
    }

    .values-section h2 {
      font-size: 2rem;
      color: #222;
    }

    .underline {
      width: 50px;
      height: 3px;
      background: #e63946;
      margin: 0.5rem auto 1rem;
    }

    .vision {
      font-size: 1.1rem;
      margin-bottom: 3rem;
      color: #555;
    }

    .values-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
       
    }

    .value-card {
      background: #fff;
      padding: 2rem 1.5rem;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      text-align: left;
     
    
    }

    .value-card img {
      width: 40px;
      margin-bottom: 1rem;
        
    }

    .value-card h3 {
      font-size: 1.1rem;
      margin-bottom: 0.5rem;
      color: #000;
    }

    .value-card p {
      font-size: 0.95rem;
      color: #444;
      line-height: 1.5;
    }

    .team-section {
      padding: 50px 20px;
      text-align: center;
    }

    .subtitle {
      font-weight: bold;
      margin-bottom: 40px;
      font-size: 18px;
    }

    .team-grid {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
    }

    .team-member {
      max-width: 250px;
    }

    .team-member img {
      width: 110%;
      border-radius: 6px;
      border: 2px solid #eee;
        height:300px;
       object-fit:cover;
    }

    .team-member h4 {
      margin: 10px 0 5px;
    }

    .team-member p {
      margin: 0;
      color: #666;
    }
    .topic{
      padding:20px;
    }
    .topic a{

      padding:20px;
       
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
                    <li><a href="aboutus.php" class="active"> ABOUT US</a></li>
                      <li> <a href="contactus.php" class="h"> CONTACT US </a></li>
                      <li> <a href="blog.php" class="h"> BLOG</a></li>
                        <li>  <a href="gallery.php" class="h"> GALLERY </a></li>
              
                        </ul>
                        
              
           
     
  </nav>
  </header>
   <div class="topic">
 <h2>Topics in page</h2>
      <a >ABOUT US</a>
      <a >NOTE FROM CEO</a>
      <a >OUR VALUES</a>
      <a >OUR TEAM</a>
      <a >LEGAL & FINANCIALS</a>
  </div>
  <main class="about-section">
    <div class="text-content">
      <h2>About Mushkurahat</h2>
      <p>
        MUSHKURAHAT'S mission is to "make giving bigger and better". We are the most
        trusted giving platform in India. Through our technology solutions and
        services, we enable individuals and organizations to raise funds for, and
        donate to any cause they care about, with trust and convenience. Our
        community of 2.7M+ individual donors and 300+ organizations supports
        3,000+ verified nonprofits, serving 15M+ people across the country.
      </p>
    </div>
    <div class="image-content">
      <img src="projectimages/charity.jpg" alt="charity Image">
    </div>
  </main>

  <section class="stats">
    <div class="stat"><h3>2.7M+</h3><p>Donors</p></div>
    <div class="stat"><h3>300+</h3><p>Corporate Partners & Brands</p></div>
    <div class="stat"><h3>15M+</h3><p>Lives Served</p></div>
    <div class="stat"><h3>3000+</h3><p>Verified Nonprofits</p></div>
  </section>

  <section class="founder-section">
    <div class="founder-image">
      <img src="projectimages/adityasharma.jpg" alt="Aditya Sharma" />
    </div>
    <div class="founder-text">
      <h2>Note from Founder 2.0</h2>
      <p>
      Dear Friends,

When I founded the Mushkurahat Foundation, my vision was simple — to bring a smile to every face that had forgotten how to. What started as a small effort to support underprivileged children and communities has now grown into a movement powered by compassion, resilience, and the unwavering spirit of change-makers like you.
      </p>
      <p>
Every child deserves a future filled with hope, opportunity, and dignity. Through education, empowerment, and community engagement, we at Mushkurahat strive to make that vision a reality every single day. We've seen lives transform, not just because of what we do, but because of the incredible support we've received from people who believe in humanity.
      </p>
To all our volunteers, partners, and donors — thank you. Your faith in our mission fuels our journey forward. And to those we serve — you are our inspiration. Your courage reminds us why this work matters.
<p>
Together, we’re not just changing lives — we’re shaping a brighter tomorrow.
      </p>

      <p class="signature">– <strong>Aditya sharma, Founder 2.0, Mushkurahat</strong></p>
    </div>
  </section>

  <section class="values-section">
    <h2>Our Values</h2>
    <div class="underline"></div>
    <p class="vision">Our vision is to alleviate poverty by enabling the world to give</p>
    <div class="values-grid">
      <div class="value-card">
        <img src="https://cdn-icons-png.flaticon.com/512/1041/1041916.png" alt="Integrity Icon" />
        <h3>Integrity in everything we do</h3>
        <p>We strive never to take the easy path, but always the honest one.</p>
      </div>
      <div class="value-card">
        <img src="https://cdn-icons-png.flaticon.com/512/833/833472.png" alt="Passion Icon" />
        <h3>Serve with passion</h3>
        <p>We are fiercely committed to our purpose of poverty alleviation.</p>
      </div>
      <div class="value-card">
        <img src="https://cdn-icons-png.flaticon.com/512/709/709592.png" alt="Scale Icon" />
        <h3>Focused on scale</h3>
        <p>We stay laser-focused on large-scale impact. If we can’t scale it, we park it.</p>
      </div>
      <div class="value-card">
        <img src="https://cdn-icons-png.flaticon.com/512/1946/1946780.png" alt="Empathy Icon" />
        <h3>Empathy for all</h3>
        <p>We are committed to working together with respect and trust.</p>
      </div>
    </div>
  </section>
  <section class="team-section">
    <h2>Our Team</h2>
    <div class="underline"></div>
  
    <div class="team-grid">
      <div class="team-member">
       <a href="https://www.instagram.com/brajwashi_ladka?igsh=MWxiMjU5OTl5Y3IwNQ=="> <img src="projectimages/ravitiwari.jpg" alt="Ravi Tiwari">
        <h4>Ravi Tiwari</h4>
        <p>CEO, Mushkurahat</p>
        </a>
      </div>
      <div class="team-member">
      <a href="https://www.instagram.com/vicky_malan0101?igsh=Ymxjb2k0Zm50bWJq">  <img src="projectimages/vikaschaudhary.jpg" alt="Vikas Chaudhary">
        <h4>Vikas Chaudhary</h4>
        <p>COO, Mushkurahat Grants  </p>
        </a>
      </div>
    </div>
  </section>
  <footer>
    &copy; <?php echo date("Y"); ?> Mushkurahat Foundation. All Rights Reserved.
</footer>
</body>
</html>
