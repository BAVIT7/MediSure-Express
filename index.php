<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediSure Express</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --primary: #40b9b3;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --white: #ffffff;
            --shadow: rgba(0, 0, 0, 0.15);
        }

        body {
            background-color:rgba(44, 62, 80, 0.95);
            color: var(--dark);
            font-family: Arial, sans-serif;
            
        }

        /* Header */
        .header {
            background-color: rgba(44, 62, 80, 0.95);
            color: var(--white);
            padding: 3rem 2rem;
            height:120px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px var(--shadow);
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
        }

        /* Search Bar */
        .search-bar {
            display: flex;
            flex-grow: 1;
            justify-content: center;
            margin: 0 2rem;
        }

        .search-bar input {
            width: 300%;
            padding: 0.5rem;
            border: 1px solid var(--dark);
            font-size: 1rem;
        }

        .search-bar button {
            padding: 0.5rem 1rem;
            background: var(--primary);
            color: var(--white);
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        /* Navigation Options */
        .nav-options {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-options button {
            padding: 0.7rem 1rem;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            background: var(--primary);
            color: var(--white);
        }

        /* Hero Section */
        .hero {
            background: rgb(9, 249, 229);
            padding: 2rem;
            max-width: 2000px;
            box-shadow: 0 4px 8px var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .hero-content {
            flex: 1;
        }

        .hero-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .hero-content p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            color: #666;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
        }

        .hero-buttons button {
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            cursor: pointer;
        }

        .primary-button {
            background: var(--primary);
            color: var(--white);
            border: none;
        }

        .secondary-button {
            background: var(--white);
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .hero-image {
            flex: 1;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image img {
            width: 100vh; /* Full width */
            height: 100vh; /* Full viewport height */
            object-fit: cover; /* Maintain aspect ratio and cover full area */
        }


        /* Categories */
        .categories {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 0;
            padding-top: 0;
            margin: 1.5rem 0;
            background-color: #15a69a;
            padding: 20px;
        }

        .dropdown {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            backdrop-filter: blur(10px);
            padding: 0.7rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 130px;
            flex-wrap: wrap; /* Allows wrapping if needed */
            gap: 10px; 
            text-align: center;
        }

        .dropdown:hover {
            transform: translateY(3px);
        }

        .dropdown img {
            height: 110px;
            width: 110px;
            margin-bottom: 0.6rem;
            border: 2px solid var(--primary);
            padding: 1px;
        }

        .dropdown button {
            padding: 0.7rem 0.8rem;
            text-align: center;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            gap: 10rem;
            background: var(--primary);
            color: var(--white);
        }

        .dropdown button:hover {
            background: #359a94;
            transform: scale(1.05);
        }

        /* Dropdown Menu Styling */
        .dropdown-content {
            display: none;
            position: absolute;
            background: var(--white);
            min-width: 130px;
            box-shadow: 0 3px 6px var(--shadow);
            z-index: 10;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            overflow: hidden;
            gap:10rem;
        }

        .dropdown-content h3,
.dropdown-content p {
    color: #2c3e50;
    padding: 8px;
    text-align: center;
    font-size: 14px;
}

        .dropdown-content a {
            color: var(--dark);
            padding: 10px 12px;
            text-decoration: none;
            display: block;
            font-size: 0.7rem;
            transition: background 0.3s ease;
        }

        .dropdown-content a:hover {
            background: var(--light);
        }

        .dropdown:hover .dropdown-content {
            display: block;
            gap:10rem;
        }


        /* Slider */
        .slider-container {
            margin-bottom: 0;
            padding-bottom: 0;
        }

        /* Slider */
    .slider {
        position: relative;
        width: 90%;
        height: 350px;
        margin: 2rem auto;
        border-radius: 15px; /* Rounded Corners */
        overflow: hidden;
        box-shadow: 0 6px 12px var(--shadow); /* Enhanced Shadow */
    }

    /* Slides */
    .slides {
        display: flex;
        width: 300%; /* Increased for multiple slides */
        transition: transform 2.0s ease-in-out;
    }

    /* Slide Styling */
    .slide {
        min-width: 100%;
        height: 350px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 2rem;
        font-weight: bold;
        color: var(--white);
        border-radius: 15px;
    }

    /* Navigation Buttons */
    .prev, .next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0, 0, 0, 0.6); /* More Transparent */
        color: var(--white);
        border: none;
        padding: 12px;
        cursor: pointer;
        font-size: 1.5rem;
        border-radius: 50%; /* Circular Buttons */
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: background 1.0s ease;
    }

    .prev:hover, .next:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .prev { left: 15px; }
    .next { right: 15px; }


        /* Best Sellers Section */
    .best-sellers {
        max-width: 1800px;
        margin: 2rem auto;
        padding: 2rem;
        background: var(--white);
        box-shadow: 0 4px 8px var(--shadow);
    }

    .best-sellers h2 {
        text-align: center;
        color: var(--primary);
        font-size: 2rem;
        margin-bottom: 1.5rem;
    }

    .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
    }

    .product-card {
            background: var(--white);
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 4px var(--shadow);
    }

    .product-card del {
            color: #e74c3c;
            font-size: 0.9rem;
    }

    .product-card strong {
            color: #2ecc71;
    }

    .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
    }

    .product-card h3 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
    }

    .product-card p {
            font-size: 1rem;
            font-weight: bold;
    }

    .buy-button {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 0.7rem 1rem;
            font-size: 1rem;
            cursor: pointer;
            border-radius: 5px;
            width: 100%;
            margin-top: 10px;
            transition: background 0.3s ease;
    }

    .buy-button:hover {
            background: #359a94;
    }
        /* Footer */
    .footer {
            background: var(--dark);
            color: var(--white);
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
    }

    .footer div {
            margin-bottom: 1rem;
    }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">MediSure Express</div>
       <form class="search-bar" action="shop.php" method="GET">

<input
type="text"
name="search"
list="medicineList"
placeholder="Search for medicines...">

<datalist id="medicineList">

<?php

include "db.php";

$result = mysqli_query($conn,"SELECT name FROM medicine");

while($row = mysqli_fetch_assoc($result))
{
?>

<option value="<?php echo $row['name']; ?>">

<?php
}
?>

</datalist>

<button type="submit">
Search
</button>

</form>
        <div class="nav-options">
            <button onclick="window.location.href='view_cart.php'">
    🛒 Cart
</button>
            
            <div class="dropdown">
                <button class="dropdown-button">👤Account</button>
               <div class="dropdown-content">

<?php
if(isset($_SESSION['customer_name'])) {
?>

  <h3>
👤 <?php echo $_SESSION['customer_name']; ?>
</h3>

<p>
<?php echo $_SESSION['customer_email']; ?>
</p>

    <a href="my_orders.php">Orders</a>
    <a href="logout.php">Logout</a>

<?php
}
else {
?>

    <a href="role.php">Sign Up / Login</a>

<?php
}
?>

</div>
            </div>
            
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Online Pharmacy</h1>
            <p>Online medicine delivery is the process of ordering medications through a digital platform. From generic medicines to specialized treatments, we've got you covered.</p>
            <div class="hero-buttons">
                <button class="primary-button" onclick="window.location.href='shop.php'">
Shop Medicines
</button>
            </div>
        </div>
        <div class="hero-image">
            <img src="image/image copy.png" alt="Pharmacist with medicine">
        </div>
    </section>

    <div class="slider">
        <div class="slides">
            <div class="slide" style="background: #3498db;">50% Off on Medicines</div>
            <div class="slide" style="background: #e74c3c;">Buy 1 Get 1 Free on Wellness</div>
            <div class="slide" style="background: #2ecc71;">Free Consultation with Every Order</div>
        </div>
        <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
        <button class="next" onclick="moveSlide(1)">&#10095;</button>
    </div>
    <div class="dots">
        <span class="dot active" onclick="moveSlide(0)"></span>
        <span class="dot" onclick="moveSlide(1)"></span>
        <span class="dot" onclick="moveSlide(2)"></span>
    </div>
    <h2 style="
text-align:center;
margin:40px 0;
color:#007bff;
font-size:40px;
font-weight:bold;
">
🔥 Featured Medicines 🔥
</h2>

<div style="
color:white;
display:flex;
justify-content:center;
gap:30px;
flex-wrap:wrap;
">

<?php

include 'db.php';

$sql="SELECT * FROM medicine LIMIT 4";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

?>

<div style="
width:240px;
background:white;
border-radius:15px;
padding:20px;
box-shadow:0 5px 15px rgba(0,0,0,.2);
text-align:center;
">

<img
src="image/<?php echo $row['image'];?>"
width="150"
height="150">

<h3>
<?php echo $row['name'];?>
</h3>

<h2 style="color:green;">
₹<?php echo $row['price'];?>
</h2>

<p>
Stock :
<?php echo $row['stock'];?>
</p>

<?php

if($row['stock']>0){

?>

<a href="shop.php">

<button style="
width:100%;
padding:10px;
background:#00b894;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
">

🛒 Shop Now

</button>

</a>

<?php

}else{

?>

<button style="
width:100%;
padding:10px;
background:red;
color:white;
border:none;
border-radius:8px;
">

Out of Stock

</button>

<?php
}
?>

</div>

<?php
}
?>

</div>

    <footer class="footer">
        <div>Company | About Us | Customers Speak | In the News | Career | Contact</div>
        <div>Our Policies | Terms and Conditions | Privacy Policy | Shipping Policy | Return Policy</div>
        <div>Shopping | Browse by A-Z | Browse by Manufacturers | Health Articles | Offers / Coupons</div>
        <div>Categories | Fitness | Personal Care | Ayurveda | Homeopathy | Treatments</div>
        <div>Social | Facebook | Twitter | LinkedIn | Youtube | Instagram</div>
        <p>&copy; 2025 MediSure Express. All rights reserved.</p>
    </footer>

    <script>
        let index = 0;
        function moveSlide(step) {
            const slides = document.querySelector(".slides");
            const dots = document.querySelectorAll(".dot");
            const totalSlides = document.querySelectorAll(".slide").length;

            index += step;
            if (index >= totalSlides) index = 0;
            if (index < 0) index = totalSlides - 1;

            slides.style.transform = `translateX(-${index * 100}%)`;

            dots.forEach(dot => dot.classList.remove("active"));
            dots[index].classList.add("active");
        }
        // Auto-slide every 10 seconds
        setInterval(() => moveSlide(1), 10000);
    </script>
</body>
</html>