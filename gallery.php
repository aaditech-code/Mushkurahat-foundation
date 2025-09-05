<?php
session_start();
?>
<html>
<head>
    <title>GALLERY || Mushkurahat Foundation</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <style>
        body {
            margin: 0;
        }

        .gallery-container {
            background-color: #f4f8fb;
            padding: 100px 50px;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-heading {
            font-size: 36px;
            text-align: center;
            font-weight: bold;
            color: #333;
            margin-bottom: 40px;
        }

        .gallery-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .gallery-item {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid #ddd;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            background-color: #e53935;
            color:white;
        }

        .gallery-img {
            width: 100%;
            height: 280px;
            border-radius: 10px;
            object-fit: cover;
        }

        .gallery-caption {
            margin-top: 15px;
            font-size: 18px;
            color: #444;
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
        <li><a href="donation.php" class="h"><i class="fa-solid fa-house"></i>HOME</a></li>
        <li><a href="aboutus.php" class="h">ABOUT US</a></li>
        <li><a href="contactus.php" class="h">CONTACT US</a></li>
        <li><a href="blog.php" class="h">BLOG</a></li>
        <li><a href="gallery.php" class="active">GALLERY</a></li>
    </ul>
</nav>

<div class="gallery-container">
    <h1 class="main-heading">Our Gallery</h1>
    <div class="gallery-section">
    <?php
    $images = [
        "projectimages/helped1.jpg",
        "projectimages/helped2.jpg",
        "projectimages/helped3.jpg",
        "projectimages/helped4.jpg",
        "projectimages/helped5.jpg",
        "projectimages/helped6.jpg",
        "projectimages/helped7.jpg",
        "projectimages/helped8.jpg",
        "projectimages/helped9.jpg"
    ];
    $captions = [
        "Providing food to families in need.",
        "Blanket distribution during winter season.",
        "Provide shelter for cattles",
        "Provide food for street dogs",
        "Team of volunteers providing food",
        "Team of volunteers providing food kit",
        "Keeping safe animals from unwanted accidents or injuries",
        "Provide food for no living areas",
        "Hygiene awareness and sanitation campaign."
    ];

    for ($i = 0; $i < count($images); $i++) {
        echo '
        <div class="gallery-item">
            <img class="gallery-img" src="' . $images[$i] . '" alt="Helped Image ' . ($i + 1) . '">
            <div class="gallery-caption">' . $captions[$i] . '</div>
        </div>';
    }
    ?>
</div>

    </div>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> Mushkurahat Foundation. All Rights Reserved.
</footer>
</body> 
</html>
