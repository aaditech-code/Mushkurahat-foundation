<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mushkurahat Foundation | Blog</title>
    <link rel="stylesheet" href="style.css" >
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body {
            margin: 0;
            background-color: #f5f5f5;
        }

        .blog-content-section {
            display: flex;
            align-items: center;
            gap: 40px;
            padding: 60px 50px;
            border-bottom: 1px solid #ddd;
            background-color: #ffffff;
            position: relative;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
            
        }

        .blog-content-section:nth-child(even) {
            flex-direction: row-reverse;
            background-color: #f9f9f9;
        }

        .image-container {
            position: relative;
            width: 45%;
            max-width: 400px;
        }

       

        .image-container img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
            display: block;
            z-index: 0;
            margin-top:40px;
        }

        .text-block {
            flex: 1;
            z-index: 2;
        }

        .text-block h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 15px;
        }

        .text-block p {
            font-size: 16px;
            line-height: 1.6;
            color: #555;
        }

        footer {
            background-color: #e53935;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .content-section {
                flex-direction: column;
                padding: 40px 20px;
            }

            .image-container {
                width: 100%;
                max-width: 100%;
                
            }

            .image-container::before {
                display: none;
            }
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
                      <li> <a href="contactus.php" class="h"> CONTACT US </a></li>
                      <li> <a href="blog.php" class="active"> BLOG</a></li>
                        <li>  <a href="gallery.php" class="h"> GALLERY </a></li>
                        
                        </ul>
                        
                </nav>

<div class="blog-content-section">
    <div class="image-container">
        <img src="projectimages/cowhospital.jpg" alt="Cow medical checkup">
    </div>
    <div class="text-block">
        <h2>Hope for the Homeless</h2>
        <p>
            With your support, we can make a real difference in the lives of those facing the harsh realities of homelessness.
            Together, we can provide nourishment, comfort, and a renewed sense of dignity to those in need.
        </p>
    </div>
</div>

<div class="blog-content-section">
    <div class="image-container">
        <img src="projectimages/menhospital.jpg" alt="Free hospital for humans">
    </div>
    <div class="text-block">
        <h2>Free Hospital for Humans</h2>
        <p>
            With your generous help, we are able to provide a hospital for poor people who cannot afford treatment.
            Your support gives them a chance at recovery and hope for a better future.
        </p>
    </div>
</div>

<div class="blog-content-section">
    <div class="image-container">
        <img src="projectimages/dog hospital.jpg" alt="Free hospital for dogs">
    </div>
    <div class="text-block">
        <h2>Free Hospital for Dogs</h2>
        <p>
            We believe animals deserve care too. Our dog hospital initiative ensures stray and injured dogs receive medical treatment,
            food, and shelter. Help us bring healing to our furry friends.
        </p>
    </div>
</div>
<footer>
    &copy; <?php echo date("Y"); ?> Mushkurahat Foundation. All Rights Reserved.
</footer>
 

</body>
</html>
