<?php 
session_start();
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dine-and-Delight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div>
        <!-- Navbar Here-->
        <header>
            <nav class="navbar navbar-expand-lg ">
                <div class="container">
                    <a class="navbar-brand" href="/">
                        <i class="fa-solid fa-bowl-food"></i>
                        Dine and Delight</a>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav m-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Pages</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Menu</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Shop</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="nav-icons">
                        <a href="#">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </a>
                        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <a class="show-login" href="#">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </a>
                        <div class="login-dropdown">
                            <?php if ($isLoggedIn): ?>
                                <div style="margin-bottom: 8px; font-weight: 600;">
                                    Hello, <?php echo htmlspecialchars(explode(' ', $userName)[0]); ?>!
                                </div>
                                <div><a href="logout.php">Logout</a></div>
                            <?php else: ?>
                                <div><a href="./login.php">Login</a></div>
                                <div><a href="./signup.php">Signup</a></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Sections Here -->
        <main>
            <section class="hero text-center text-lg-start">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="hero-content">
                                <span class="sub-title mb-md">
                                    <?php echo $isLoggedIn ? "Welcome back!" : "Hello, new users!"; ?>
                                </span>
                                <h1 class="heading mb-md">
                                    We do not <span>cook</span>,<br>
                                    we <span>create</span> your<br>
                                    emotions!
                                </h1>
                                <p class="para mb-md">
                                    A taste beyond expectation<br>Crafted with care, served with grace
                                </p>
                                <a href="#" class="btn">
                                    <i class="fa-solid fa-utensils"></i>
                                    &nbsp; &nbsp;
                                    Our Menu
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="hero-image mt-5 mt-lg-0">
                                <img src="images/hero-girl.png">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="pt-60">
                <div class="container">
                    <div class="row flex-lg-row flex-column-reverse">
                        <div class="col-lg-6 align-self-center">
                            <div class="interior-frame">
                                <div class="sub-interior">
                                    <img src="images/interior.jpg">
                                </div>
                                <div class="exp">
                                    <div class="exp-content">
                                        <div class="exp-num">17</div>
                                        <div class="exp-text">Years Experience</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 align-self-center">
                            <h2 class="mb-lg">
                                We are doing more than
                                <br>you expect
                            </h2>

                            <ul>
                                <li class="feature-item mb-md">
                                    <div class="number">01</div>
                                    <div>
                                        <h3 class="mb-sm">we are located in the city center</h3>
                                        <p class="para mb-md">we deliever your food within hour just after placing your order</p>
                                    </div>
                                </li>
                                <li class="feature-item mb-md">
                                    <div class="number">02</div>
                                    <div>
                                        <h3 class="mb-sm">Fresh, organic ingredients</h3>
                                        <p class="para mb-md">we deliever your food within hour just after placing your order</p>
                                    </div>
                                </li>
                                <li class="feature-item mb-md">
                                    <div class="number">03</div>
                                    <div>
                                        <h3 class="mb-sm">Own fast delivery</h3>
                                        <p class="para mb-md">we deliever your food within hour just after placing your order</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <section class="pb-60">
                <div class="container">
                    <div class="row mb-md">
                        <div class="col-lg-6 mb-md">
                            <h2 class="mb-md">What do you <span>like today?</span></h2>
                            <p class="para mb-0">Here today, We have special dishes in both <br> Veg and Non-Veg</p>
                        </div>
                        <div class="col-lg-6 d-flex justify-content-lg-end align-self-end mb-md">
                            <a href="#" class="btn">
                                <i class="fa-solid fa-arrow-up-from-bracket"></i>
                                &nbsp; &nbsp;
                                Go Shopping Now
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 mb-md">
                            <a href="#" class="category">
                                <div class="card-body">
                                    <div class="card-icon">
                                        <img src="images/category1.png">
                                    </div>
                                    <div class="card-des">
                                        <h3>Starters</h3>
                                        <p class="card-para">
                                            Fruits Salad, Cold Drinks, Juice
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 mb-md">
                            <a href="#" class="category">
                                <div class="card-body">
                                    <div class="card-icon">
                                        <img src="images/category2.png">
                                    </div>
                                    <div class="card-des">
                                        <h3>Main Dishes</h3>
                                        <p class="card-para">
                                            Chicken Biryani, Veg Biryani, Litti Choka
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 mb-md">
                            <a href="#" class="category">
                                <div class="card-body">
                                    <div class="card-icon">
                                        <img src="images/category3.png">
                                    </div>
                                    <div class="card-des">
                                        <h3>Drinks</h3>
                                        <p class="card-para">
                                            Pepsi, Coca Cola, Beer, Cocktail
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 mb-md">
                            <a href="#" class="category">
                                <div class="card-body">
                                    <div class="card-icon">
                                        <img src="images/category4.png">
                                    </div>
                                    <div class="card-des">
                                        <h3>Desserts</h3>
                                        <p class="card-para">
                                            Cake, Lal Mohan, Brown cake
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="pb-90">
                <div class="container">
                    <div class="row mb-md">
                        <div class="col-lg-6 mb-md">
                            <h2 class="mb-md">
                                Most <span>popular</span> dishes
                            </h2>
                            <p class="para mb-0">Butter chicken, Paneer tika, Grilled fish, <br> Veg Biryani and Margherita pizza </p>
                        </div>
                        <div class="col-lg-6 d-flex justify-content-lg-end align-self-end mb-md">
                            <a href="#" class="btn">
                                <i class="fa-solid fa-utensils"></i>
                                &nbsp; &nbsp;
                                Full Menu
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <a href="#" class="col-lg-3 menu-item">
                            <div class="menu-cover">
                                <img src="images/menu1.jpg">
                            </div>
                            <div class="card-top">
                               <h4 class="title">Spaghetti Carbonara</h4> 
                               <div class="price">
                                <sub>$</sub>
                                09
                               </div>
                            </div>
                            <div>
                                <p class="menu-para">
                                    Spaghetti Carbonara is a creamy Italian pasta
                                </p>
                                <ul class="sb-star d-flex">
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                </ul>
                            </div>
                        </a>
                        <a href="#" class="col-lg-3 menu-item mt-5 mt-lg-0">
                            <div class="menu-cover">
                                <img src="images/menu2.jpg">
                            </div>
                            <div class="card-top">
                               <h4 class="title">Japanese Platter</h4> 
                               <div class="price">
                                <sub>$</sub>
                                16
                               </div>
                            </div>
                            <div>
                                <p class="menu-para">
                                    A delightful assortment of authentic Japanese dishes together
                                </p>
                                <ul class="sb-star d-flex">
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                </ul>
                            </div>
                        </a>
                        <a href="#" class="col-lg-3 menu-item mt-5 mt-lg-0">
                            <div class="menu-cover">
                                <img src="images/menu3.jpg">
                            </div>
                            <div class="card-top">
                               <h4 class="title">Steak Burger</h4> 
                               <div class="price">
                                <sub>$</sub>
                                14
                               </div>
                            </div>
                            <div>
                                <p class="menu-para">
                                    A steaky burger made from tender, flavoral steak meat
                                </p>
                                <ul class="sb-star d-flex">
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                </ul>
                            </div>
                        </a>
                        <a href="#" class="col-lg-3 menu-item mt-5 mt-lg-0">
                            <div class="menu-cover">
                                <img src="images/menu4.jpg">
                            </div>
                            <div class="card-top">
                               <h4 class="title">Italian Chopped Salad</h4> 
                               <div class="price">
                                <sub>$</sub>
                                11
                               </div>
                            </div>
                            <div>
                                <p class="menu-para">
                                    A fresh salad mix of chopped greens, meats, cheese, and Italian dressing 
                                </p>
                                <ul class="sb-star d-flex">
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                </ul>
                            </div>
                        </a>
                    </div>
                </div>
            </section>

            <section class="pb-60">
                <div class="container">
                    <div class="container">
                    <div class="row mb-md">
                        <div class="col-lg-6 mb-md">
                            <h2 class="mb-md">
                                They will <span>cook</span> for you 
                            </h2>
                            <p class="para mb-0">Meet our talented cook, who are passionate about creating delicious dishes <br> that blend authentic flavors with modern style </p>
                        </div>
                        <div class="col-lg-6 d-flex justify-content-lg-end align-self-end mb-md">
                            <a href="#" class="btn">
                                <i class="fa-solid fa-utensils"></i>
                                &nbsp; &nbsp;
                                More about us
                            </a>
                        </div>
                    </div>

                    <div class="row text-center">
                        <div class="col-lg-3">
                            <div class="team-member">
                                <div class="member-frame">
                                    <img src="images/chef1.png">
                                </div>
                                <div class="member-des">
                                    <h3>Thomas Keller</h3>
                                    <p>Assistant Chef</p>
                                    <ul class="social">
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-twitter"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="team-member">
                                <div class="member-frame">
                                    <img src="images/chef2.png">
                                </div>
                                <div class="member-des">
                                    <h3>Clare Smyth</h3>
                                    <p>Chef</p>
                                    <ul class="social">
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-twitter"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="team-member">
                                <div class="member-frame">
                                    <img src="images/chef3.png">
                                </div>
                                <div class="member-des">
                                    <h3>Charlie Trotter</h3>
                                    <p>Head Chef</p>
                                    <ul class="social">
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-twitter"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="team-member">
                                <div class="member-frame">
                                    <img src="images/chef4.png">
                                </div>
                                <div class="member-des">
                                    <h3>Jamie Oliver</h3>
                                    <p>Chef</p>
                                    <ul class="social">
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa-brands fa-twitter"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="call-to-action p-block-60">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 align-self-center mb-md">
                            <h1 class="heading mb-md">Download our <br> mobile app</h1>
                            <p class="para mb-md">
                                Restaurant mobile app allows customers to browse <br> menu, order food, book tables, and track deliveries easily
                            </p>
                            <a href="#" class="btn">
                                <i class="fa-solid fa-download"></i>
                                &nbsp; &nbsp;
                                Download Now
                            </a>
                        </div>

                        <div class="col-lg-6">
                            <div class="phone-app">
                                <img src="images/mobile-app.png" class="mobile-app">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer Here -->
        <footer>
            <div class="container">
                <div class="row footer-frame text-center text-lg-start gap-4 gap-lg-0">
                    <div class="col-lg-4">
                        <a href="#" class="navbar-brand">
                            <i class="fa-solid fa-bowl-food"></i>
                            Dine and Delight
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <ul class="social">
                            <li>
                                <a href="#">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-4 text-center text-lg-end">
                        <div class="copy">
                            &copy;2025 DineandDelight. All Rights Reserved
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="./script.js"></script>
</body>

</html>