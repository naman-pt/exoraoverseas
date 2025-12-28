<?php
include("include/connection.php");

$sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_form'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['Name']);
    $email    = mysqli_real_escape_string($conn, $_POST['Email']);
    $message  = mysqli_real_escape_string($conn, $_POST['Feedback']);

    // OPTIONAL DEFAULT VALUES
    $phone = '';
    $topic = 'Website Feedback';

    $sql = "INSERT INTO contact_messages 
            (name, email, message, submitted_at)
            VALUES
            ('$name', '$email', '$message', NOW())";

    if (mysqli_query($conn, $sql)) {
        $sent = true;
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>
   

<?php
include("include/connection.php");

/* ===== MIXED CHART DATA ===== */
$dates = [];
$visitorCounts = [];
$orderCounts = [];
$messageCounts = [];

$q = mysqli_query($conn,"
    SELECT d,
           SUM(visitors) AS visitors,
           SUM(orders) AS orders,
           SUM(messages) AS messages
    FROM (
        SELECT DATE(visited_at) d, COUNT(*) visitors, 0 orders, 0 messages
        FROM site_visitors
        GROUP BY d

        UNION ALL

        SELECT DATE(created_at) d, 0, COUNT(*), 0
        FROM orders
        GROUP BY d

        UNION ALL

        SELECT DATE(submitted_at) d, 0, 0, COUNT(*)
        FROM contact_messages
        GROUP BY d
    ) t
    GROUP BY d
    ORDER BY d ASC
");

while ($row = mysqli_fetch_assoc($q)) {
    $dates[] = $row['d'];
    $visitorCounts[] = (int)$row['visitors'];
    $orderCounts[]   = (int)$row['orders'];
    $messageCounts[] = (int)$row['messages'];
}
?>

<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">

<head>
     <?php include("track_visitor.php"); ?>

    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-F3HWW4MQE6"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-F3HWW4MQE6');
</script>

<?php
include "include/connection.php";

$ip = $_SERVER['REMOTE_ADDR'];
$page = $_SERVER['REQUEST_URI'];
$agent = $_SERVER['HTTP_USER_AGENT'];

mysqli_query($conn,
"INSERT INTO site_visitors (ip_address, page, user_agent)
 VALUES ('$ip','$page','$agent')");
?>
    <meta charset="utf-8">
    <title>Exora Overseas - About Us</title>

    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- font -->
    <link rel="stylesheet" href="fonts/fonts.css">
    <!-- Icons -->
    <link rel="stylesheet" href="fonts/font-icons.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/styles.css" />

    <!-- Favicon and Touch Icons  -->
    <link rel="shortcut icon" href="images/logo/logo.jpg">
    <link rel="apple-touch-icon-precomposed" href="images/logo/logo s.png">

</head>

<body class="preload-wrapper">



    <button id="scroll-top">
        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_15741_24194)">
                <path
                    d="M3 11.9175L12 2.91748L21 11.9175H16.5V20.1675C16.5 20.3664 16.421 20.5572 16.2803 20.6978C16.1397 20.8385 15.9489 20.9175 15.75 20.9175H8.25C8.05109 20.9175 7.86032 20.8385 7.71967 20.6978C7.57902 20.5572 7.5 20.3664 7.5 20.1675V11.9175H3Z"
                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </g>
            <defs>
                <clipPath id="clip0_15741_24194">
                    <rect width="24" height="24" fill="white" transform="translate(0 0.66748)" />
                </clipPath>
            </defs>
        </svg>
    </button>

    <!-- preload -->
    <div class="preload preload-container">
        <div class="preload-logo">
            <div class="spinner"></div>
        </div>
    </div>
    <!-- /preload -->
    <div id="wrapper">

        <!-- topbar -->
        <div class="tf-topbar">
            <div class="container-full">
                <div class="row">
                    <div class="col-xl-4">
                        <div class="topbar-left d-none d-xl-flex">
                            <div class="tf-languages">
                                    <div id="google_translate_element"  ></div>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en',
    // 'includedLanguages' is omitted to show ALL supported languages
    layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL
  }, 'google_translate_element');
}
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>





                                <!-- <select class="image-select center style-default color-white type-languages">
                                    <option>English</option>
                                    <option>Vietnam</option>
                                </select> -->
                            </div>
                            <!-- <div class="tf-currencies">
                                <select class="image-select center style-default color-white type-currencies">
                                    <option selected data-thumbnail="images/country/us.svg">USD</option>
                                    <option data-thumbnail="images/country/vn.svg">VND</option>
                                </select>
                            </div> -->
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="wrapper-slider-topbar">
                            <div class="swiper tf-sw-top_bar" data-preview="1" data-space="0" data-loop="true"
                                data-speed="2000" data-auto-play="true" data-delay="2000">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <p class="text-caption-1 text_white">
                                            Precision Verified. Global Standards Guaranteed. 
                                            </p>
                                    </div>
                                    <div class="swiper-slide">
                                        <p class="text-caption-1 text_white">
                                            Domestic Speed. Worldwide Delivery. Zero Risk.
                                        </p>
                                    </div>
                                    <div class="swiper-slide">
                                        <p class="text-caption-1 text_white">
                                            Your Success is Our Technical Priority.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="navigation-topbar nav-next-topbar"><span class="icon icon-left"></span></div>
                            <div class="navigation-topbar nav-prev-topbar"><span class="icon icon-right"></span></div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="topbar-right justify-content-end d-none d-xl-flex">
                            <a href="aboutus.php" class="text_white text-caption-1 link">About</a>
                            <a href="contact.php" class="text_white text-caption-1 link">Contact</a>
                            <a href="https://maps.app.goo.gl/VRAfX11QWAiBMP5h6.php" class="text_white text-caption-1 link">Location</a>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- /topbar -->

          <header id="header" class="header-default">
            <div class="main-header">
                <div class="container-full">
                    <div class="row wrapper-header align-items-center">
                        <div class="col-xl-5 d-none d-xl-block">
                            <nav class="box-navigation text-center" style="font-weight: 600; ">
                                <ul class="box-nav-ul justify-content-start">
                                    <li class="">
                                        <a href="index.php" class="item-link">Home</a>
                                        
                                    </li>
                                    <li class="menu-item">
                                        <a href="prod.php" class="item-link">Our Products<i class="icon icon-down"></i></a>
                                        <div class="sub-menu mega-menu mega-menu-1">
                                            <div class="container">
                                                <div class="row-demo-1">
                                                    <div class="mega-menu-list">
                                                        
                                                        <div class="mega-menu-item">
                                                            <ul class="menu-list">
                                                                <li><a href="puff-fryums-snacks.php" class="menu-link-text text_secondary link">Puff - Fryums - Snacks - Seasoning</a></li>
                                                                <li><a href="namkeen-masala.php" class="menu-link-text text_secondary link">Namkeen Masala</a></li>
                                                                <li><a href="chips-masala.php" class="menu-link-text text_secondary link">Chips Masala</a></li>
                                                                <li><a href="bhel-masala.php" class="menu-link-text text_secondary link">Bhel Masala & Falahari Masala</a></li>
                                                                <li><a href="other-spices.php" class="menu-link-text text_secondary link">Other Spices</a></li>
                                                                <li><a href="dehydrated-powder.php" class="menu-link-text text_secondary link">Dehydrated Powder</a></li>
                                                            </ul>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="menu-item position-relative">
                                        <a href="checkout.php" class="item-link">Get sample</a>
                                        
                                    </li>
                                    <li class="menu-item position-relative">
                                        <a href="aboutus.php" class="item-link">About Us</a>
                                        
                                    </li>
                                    <li class="menu-item position-relative">
                                        <a href="contact.php" class="item-link">Contact Us   </a>
                                        
                                    </li>
                                    
                                </ul>
                            </nav>
                        </div>
                        <div class="col-md-4 col-2 d-xl-none">
                            <a href="#mobileMenu" class="mobile-menu" data-bs-toggle="offcanvas"
                                aria-controls="mobileMenu">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                                    <path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                        <div class="col-xl-2 col-md-4 col-8 text-center">
                            <a href="index.php" class="logo-header">
                                <img src="images/logo/png logo 2.png" alt="logo" class="logo">
                            </a>
                        </div>
                        <div class="col-xl-5 col-md-4 col-2">
                            <ul class="nav-icon">
                                
                                <li class="nav-account">
                                    <a href="https://www.facebook.com/profile.php?id=61584449934228" target="_blank" class="nav-icon-item">
                                        <span class="icon icon-facebook"></span>
                                    </a>
                                </li>
                                <li class="nav-account">
                                    <a href="https://www.instagram.com/exoraoverseas/" target="_blank" class="nav-icon-item">
                                        <span class="icon icon-instagram"></span>
                                    </a>
                                </li>
                                <li class="nav-account">
                                    <a  href="tel:+917773099818" target="_blank" class="nav-icon-item">
                                        <span class="icon icon-telegram"></span>
                                    </a>
                                </li>
                                
                               
                                <li class="nav-cart">
                                      <a href="https://wa.me/917773099818" target="_blank" class="site-nav-icon">

                                    <img src="images/icon/whatsapp.png" alt="" width="28px">
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header><!-- /Header -->

      <!-- .page-title -->
        <div class="page-title relative">
            <div class="paralaximg" data-parallax="scroll" data-image-src="images/page-title/page-title-3.jpg">
            </div>
            <div class="content">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="title">Search</h3>
                            <ul class="breadcrumb">
                                <li><a href="index.php">Homepage</a></li>
                                <li>Search</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-title -->

        <!-- section-wishlist -->
        <section class="flat-spacing pb-0">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8">
                        <form class="form-search mb_12" action="#">
                            <fieldset class="text">
                                <input type="text" placeholder="Searching..." class="" name="text" tabindex="0"
                                    value="" aria-required="true" required="">
                            </fieldset>
                            <button class="" type="submit">
                                <i class="icon icon-search"></i>
                            </button>
                        </form>
                        <div class="tf-col-quicklink">
                            <span class="title fw-5">Quick link:</span>
                            <a class="link" href="shop-default.php">Chair</a>,
                            <a class="link" href="shop-default.php">Men</a>,
                            <a class="link" href="shop-default.php">Women</a>,
                        </div>
                    </div>
                </div>
            </div>
        </section> 
        <!-- section-wishlist -->

        <!-- Related Products -->
        <section class="flat-spacing ">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4 class="mb_40 wow fadeInUp">You may be interested in…
                        </h4>
                        <div dir="ltr" class="swiper tf-sw-latest" data-preview="4" data-tablet="3" data-mobile="2"
                            data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1"
                            data-pagination-md="1" data-pagination-lg="1">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="card-product style-1 wow fadeInUp" data-wow-delay="0s">
                                        <div class="card-product-wrapper">
                                            <a href="product-detail.php" class="image-wrap">
                                                <img class="lazyload img-product" data-src="images/shop/product-1.jpg"
                                                    src="images/shop/product-1.jpg" alt="image-product">
                                                <img class="lazyload img-hover" data-src="images/shop/product-1.1.jpg"
                                                    src="images/shop/product-1.1.jpg" alt="image-product">
                                            </a>
                                            <div class="list-product-btn">
                                                <a href="javascript:void(0);" class="box-icon wishlist btn-icon-action">
                                                    <span class="icon icon-heart"></span>
                                                    <span class="tooltip">Wishlist</span>
                                                </a>
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                    class="box-icon compare">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Compare</span>
                                                </a>
                                                <a href="#quickView" aria-controls="quickView" data-bs-toggle="modal"
                                                    class="box-icon quickview tf-btn-loading">
                                                    <span class="icon icon-eye"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </div>
                                            <div class="list-btn-main">
                                                <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Add
                                                    To
                                                    cart</a>
                                            </div>
                                        </div>
                                        <div class="card-product-info ">
                                            <a href="product-detail.php" class="title link line-clamp-1">Ergonomic
                                                Chair Pro</a>
                                            <div class="price text-body-default "><span
                                                    class="text-caption-1 old-price">$98.00</span>$79.99</div>
                                            <ul class="list-color-product">
                                                <li class="list-color-item color-swatch active">
                                                    <span class="d-none text-capitalize color-filter">Light Blue</span>
                                                    <span class="swatch-value bg-light-blue"></span>
                                                    <img class="lazyload" data-src="images/shop/product-1.2.jpg"
                                                        src="images/shop/product-1.2.jpg" alt="image-product">
                                                </li>
                                                <li class="list-color-item color-swatch">
                                                    <span class="d-none text-capitalize color-filter">Light Blue</span>
                                                    <span class="swatch-value bg-light-blue-2"></span>
                                                    <img class="lazyload" data-src="images/shop/product-1.3.jpg"
                                                        src="images/shop/product-1.3.jpg" alt="image-product">
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="card-product style-1 wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="card-product-wrapper">
                                            <a href="product-detail.php" class="image-wrap">
                                                <img class="lazyload img-product" data-src="images/shop/product-2.jpg"
                                                    src="images/shop/product-2.jpg" alt="image-product">
                                                <img class="lazyload img-hover" data-src="images/shop/product-2.1.jpg"
                                                    src="images/shop/product-2.1.jpg" alt="image-product">
                                            </a>
                                            <div class="on-sale-wrap"><span class="on-sale-item">-25%</span>
                                            </div>
                                            <div class="list-product-btn">
                                                <a href="wish-list.php" class="box-icon wishlist btn-icon-action">
                                                    <span class="icon icon-heart"></span>
                                                    <span class="tooltip">Wishlist</span>
                                                </a>
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                    class="box-icon compare">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Compare</span>
                                                </a>
                                                <a href="#quickView" aria-controls="quickView" data-bs-toggle="modal"
                                                    class="box-icon quickview tf-btn-loading">
                                                    <span class="icon icon-eye"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </div>
                                            <div class="list-btn-main">
                                                <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Add
                                                    To
                                                    cart</a>
                                            </div>
                                        </div>
                                        <div class="card-product-info ">
                                            <a href="product-detail.php" class="title link line-clamp-1">Open Box -
                                                Adjustable Laptop Stand</a>
                                            <div class="price text-body-default "><span
                                                    class="text-caption-1 old-price">$98.00</span>$79.99</div>
                                            <ul class="list-color-product">
                                                <li class="list-color-item color-swatch active">
                                                    <span class="d-none text-capitalize color-filter">Light Blue</span>
                                                    <span class="swatch-value bg-light-blue"></span>
                                                    <img class="lazyload" data-src="images/shop/product-2.jpg"
                                                        src="images/shop/product-2.jpg" alt="image-product">
                                                </li>
                                                <li class="list-color-item color-swatch">
                                                    <span class="d-none text-capitalize color-filter">Light Blue</span>
                                                    <span class="swatch-value bg-light-blue-2"></span>
                                                    <img class="lazyload" data-src="images/shop/product-2.2.jpg"
                                                        src="images/shop/product-2.2.jpg" alt="image-product">
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="card-product style-1 wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="card-product-wrapper">
                                            <a href="product-detail.php" class="image-wrap">
                                                <img class="lazyload img-product" data-src="images/shop/product-3.jpg"
                                                    src="images/shop/product-3.jpg" alt="image-product">
                                                <img class="lazyload img-hover" data-src="images/shop/product-3.1.jpg"
                                                    src="images/shop/product-3.1.jpg" alt="image-product">
                                            </a>
                                            <div class="on-sale-wrap"><span class="on-sale-item">-25%</span>
                                            </div>
                                            <div class="list-product-btn">
                                                <a href="javascript:void(0);" class="box-icon wishlist btn-icon-action">
                                                    <span class="icon icon-heart"></span>
                                                    <span class="tooltip">Wishlist</span>
                                                </a>
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                    class="box-icon compare">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Compare</span>
                                                </a>
                                                <a href="#quickView" aria-controls="quickView" data-bs-toggle="modal"
                                                    class="box-icon quickview tf-btn-loading">
                                                    <span class="icon icon-eye"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </div>
                                            <div class="list-btn-main">
                                                <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Add
                                                    To
                                                    cart</a>
                                            </div>
                                        </div>
                                        <div class="card-product-info ">
                                            <a href="product-detail.php" class="title link line-clamp-1">Laptop
                                                Stand</a>
                                            <div class="price text-body-default "><span
                                                    class="text-caption-1 old-price">$98.00</span>$89.99</div>
                                            <ul class="list-color-product">
                                                <li class="list-color-item color-swatch active">
                                                    <span class="d-none text-capitalize color-filter">Light
                                                        Orange</span>
                                                    <span class="swatch-value bg-light-orange"></span>
                                                    <img class="lazyload" data-src="images/shop/product-3.2.jpg"
                                                        src="images/shop/product-3.2.jpg" alt="image-product">
                                                </li>
                                                <li class="list-color-item color-swatch">
                                                    <span class="d-none text-capitalize color-filter">Light Grey</span>
                                                    <span class="swatch-value bg-light-grey"></span>
                                                    <img class="lazyload" data-src="images/shop/product-3.3.jpg"
                                                        src="images/shop/product-3.3.jpg" alt="image-product">
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="card-product style-1 wow fadeInUp" data-wow-delay="0.3s">
                                        <div class="card-product-wrapper">
                                            <a href="product-detail.php" class="image-wrap">
                                                <img class="lazyload img-product" data-src="images/shop/product-4.jpg"
                                                    src="images/shop/product-4.jpg" alt="image-product">
                                                <img class="lazyload img-hover" data-src="images/shop/product-4.1.jpg"
                                                    src="images/shop/product-4.1.jpg" alt="image-product">
                                            </a>
                                            <div class="list-product-btn">
                                                <a href="javascript:void(0);" class="box-icon wishlist btn-icon-action">
                                                    <span class="icon icon-heart"></span>
                                                    <span class="tooltip">Wishlist</span>
                                                </a>
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                    class="box-icon compare">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Compare</span>
                                                </a>
                                                <a href="#quickView" aria-controls="quickView" data-bs-toggle="modal"
                                                    class="box-icon quickview tf-btn-loading">
                                                    <span class="icon icon-eye"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </div>
                                            <div class="list-btn-main">
                                                <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Add
                                                    To
                                                    cart</a>
                                            </div>
                                        </div>
                                        <div class="card-product-info ">
                                            <a href="product-detail.php" class="title link line-clamp-1">Double
                                                Standing Desk</a>
                                            <div class="price text-body-default ">$69.99</div>
                                            <ul class="list-color-product">
                                                <li class="list-color-item color-swatch active">
                                                    <span class="d-none text-capitalize color-filter">Light Brown</span>
                                                    <span class="swatch-value bg-light-brown"></span>
                                                    <img class="lazyload" data-src="images/shop/product-4.2.jpg"
                                                        src="images/shop/product-4.2.jpg" alt="image-product">
                                                </li>
                                                <li class="list-color-item color-swatch">
                                                    <span class="d-none text-capitalize color-filter">Light Bink</span>
                                                    <span class="swatch-value bg-light-pink"></span>
                                                    <img class="lazyload" data-src="images/shop/product-4.3.jpg"
                                                        src="images/shop/product-4.3.jpg" alt="image-product">
                                                </li>
                                                <li class="list-color-item color-swatch">
                                                    <span class="d-none text-capitalize color-filter">Light Grey</span>
                                                    <span class="swatch-value bg-dark-grey-2"></span>
                                                    <img class="lazyload" data-src="images/shop/product-4.4.jpg"
                                                        src="images/shop/product-4.4.jpg" alt="image-product">
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="sw-pagination-latest sw-dots type-circle justify-content-center"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Related Products -->

        <!-- Footer -->
        <div class="bot d-flex justify-content-between gap-10 flex-wrap">
            <ul class="list-tags has-bg">
                <li class="text-body-default">Category:</li>
                <li><a href="#" class="link text-caption-2">Spices</a></li>
                <li><a href="#" class="link text-caption-2">Exports</a></li>
            </ul>

            <div class="d-flex align-items-center justify-content-between gap-16">
                <p class="text-body-default">Share:</p>
                <ul class="tf-social-icon style-1">
                    <li><a href="#" class="social-facebook"><i class="icon icon-facebook"></i></a></li>
                    <li><a href="#" class="social-twiter"><i class="icon icon-x"></i></a></li>
                    <li><a href="#" class="social-pinterest"><i class="icon icon-instagram"></i></a></li>
                    <li><a href="#" class="social-instagram"><i class="icon icon-telegram"></i></a></li>
                </ul>
            </div>
        </div>

        <br><br>

    </div>
</div>


            

        </div><!-- main-content -->

      
        <!-- .footer -->
        <footer id="footer" class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="footer-body">
                            <div class="footer-left">
                                <div class="footer-infor flex-grow-1">
                                    <div class="footer-menu">
                                        <div class="footer-col-block">
                                            <h5 class="footer-heading text_white footer-heading-mobile">
                                                Infomation
                                            </h5>
                                            <div class="tf-collapse-content">
                                                <ul class="footer-menu-list">
                                                    <li class="text-body-default">
                                                        <a href="aboutus.php" class="link footer-menu_item">About Us</a>
                                                    </li>
                                                    <li class="text-body-default">
                                                        <a href="checkout.php" class="link footer-menu_item">Our Stories</a>
                                                    </li>
                                                   
                                                    <li class="text-body-default">
                                                        <a href="contact.php" class="link footer-menu_item">Contact us</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="footer-col-block">
                                            <h5 class="footer-heading text_white footer-heading-mobile">
                                                Customer Services
                                            </h5>
                                            <div class="tf-collapse-content">
                                                <ul class="footer-menu-list">
                                                  
                                                    <li class="text-body-default">
                                                        <a href="privacypolicy.php" class="link footer-menu_item">Privacy Policy</a>
                                                    </li>
                                                    <li class="text-body-default">
                                                        <a href="term-of-use.php" class="link footer-menu_item">Terms &amp; Conditions</a>
                                                    </li>
                                                    <li class="text-body-default">
                                                        <a href="License.php" class="link footer-menu_item">Certificate</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="footer-phone-number">
                                        <a href="tel:+917773099818">
                                            <h4 class="text_white number">+917773099818</h4></a><br>
                                            <a href="mailto:support@exoraoverseas.com">

                                        <h4 class="text_white mail">support@exoraoverseas.com</h4></a>
                                    </div>
                                </div>
                            </div>
                            <div class="footer-right footer-newsletter">
                                <h4 class="text_white">Give Your Feedback Here!</h4><br>
                                  <form action="" method="POST" class="feedback-form" style="width:100%;">
        <input type="hidden" name="feedback_form" value="1">

        <div class="form-group" style="margin-bottom:12px;">
            <input type="text"
                name="Name"
                required
                placeholder="Enter your name"
                style="
                    width:100%;
                    padding:10px 14px;
                    border:1px solid #e2e2e2;
                    border-radius:6px;
                    background:#fff;
                    font-size:14px;">
        </div>

        <div class="form-group" style="margin-bottom:12px;">
            <input type="email"
                name="Email"
                required
                placeholder="Enter your email"
                style="
                    width:100%;
                    padding:10px 14px;
                    border:1px solid #e2e2e2;
                    border-radius:6px;
                    background:#fff;
                    font-size:14px;">
        </div>

        <div class="form-group" style="margin-bottom:12px;">
            <textarea
                name="Feedback"
                rows="4"
                required
                placeholder="Write your feedback"
                style="
                    width:100%;
                    padding:10px 14px;
                    border:1px solid #e2e2e2;
                    border-radius:6px;
                    background:#fff;
                    font-size:14px;"></textarea>
        </div>

        <button type="submit"
            class="btn btn-primary"
            style="
                width:100%;
                background:#000;
                color:#fff;
                padding:10px;
                border-radius:6px;
                border:none;
                font-size:15px;
                cursor:pointer;"
            onmouseover="this.style.opacity='0.85'"
            onmouseout="this.style.opacity='1'">
            Send Feedback
        </button>

    </form>

                                               </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="footer-bottom-wrap">
                                <div class="left">
                                    <p class="text-body-default text_white">Copyright ©2025 Exora Overseas. All Rights Reserved. Powered by <a href="http://www.naman-amratiya.rf.gd/?i=1" style="color: wheat;">Naman Patidar.</a></p>
                                </div>
                               
                                <div class="tf-payment">
                                    <ul>
                                        <li>
                                            <img src="images/payment/1.jpg" alt="">
                                        </li>
                                        <li>
                                            <img src="images/payment/2.jpg" alt="">
                                        </li>
                                        <li>
                                            <img src="images/payment/3.jpg" alt="">
                                        </li>
                                        <li>
                                            <img src="images/payment/4.jpg" alt="">
                                        </li>
                                        <li>
                                            <img src="images/payment/5.jpg" alt="">
                                        </li>
                                        <li>
                                            <img src="images/payment/6.jpg" alt="">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- /.footer -->































        <!-- toolbar-bottom -->
        <div class="tf-toolbar-bottom">
            <div class="toolbar-item">
                <a href="checkout.php">
                    <div class="toolbar-icon">
                        <!-- Box Icon (SVG) -->
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.73z"/>
                            <path d="M3.27 6.96L12 12.01l8.73-5.05"/>
                            <path d="M12 22.08V12"/>
                        </svg>
                    </div>
                    <div class="toolbar-label">Sample</div>
                </a>
            </div>


            <div class="toolbar-item">
                <a href="prod.php" data-bs-toggle="offcanvas" aria-controls="shopCategories">
                    <div class="toolbar-icon">
                       <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                                    <path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z">
                                    </path>
                                </svg> 
                    </div>
                    <div class="toolbar-label">Categories</div>
                </a>
            </div>
            <div class="toolbar-item">
                <a href="contact.php">
                    <div class="toolbar-icon">
                        <span class="icon icon-cart"></span>
                    </div>
                    <div class="toolbar-label">Order Now</div>
                </a>
            </div>

            <div class="toolbar-item">
                <a href="license.php">
                    <div class="toolbar-icon">
                        <!-- Document Icon (SVG) -->
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/>
                            <path d="M16 13H8"/>
                            <path d="M16 17H8"/>
                            <path d="M10 9H8"/>
                        </svg>
                    </div>
                    <div class="toolbar-label">Certificate</div>
                </a>
            </div>


            <div class="toolbar-item language-dropdown" style="position:relative;">
    <div class="toolbar-icon">
        <img src="https://flagcdn.com/24x18/us.png" id="current-flag" class="flag-icon">
    </div>

    <select id="language-select" class="language-select">
        <option value="en" data-flag="us">English</option>
        <option value="ar" data-flag="sa">Arabic</option>
        <option value="zh-CN" data-flag="cn">Chinese</option>
        <option value="es" data-flag="es">Spanish</option>
        <option value="fr" data-flag="fr">French</option>
        <option value="de" data-flag="de">German</option>
        <option value="ru" data-flag="ru">Russian</option>
        <option value="pt" data-flag="pt">Portuguese</option>
        <option value="tr" data-flag="tr">Turkish</option>

        <!-- Medium Priority -->
        <option value="it" data-flag="it">Italian</option>
        <option value="ja" data-flag="jp">Japanese</option>
        <option value="ko" data-flag="kr">Korean</option>
        <option value="nl" data-flag="nl">Dutch</option>
        <option value="vi" data-flag="vn">Vietnamese</option>
        <option value="id" data-flag="id">Indonesian</option>
        <option value="th" data-flag="th">Thai</option>
    </select>
</div>



    <script>
document.getElementById("language-select").addEventListener("change", function () {
    var lang = this.value;
    var flag = this.options[this.selectedIndex].getAttribute("data-flag");

    document.getElementById("current-flag").src =
        "https://flagcdn.com/24x18/" + flag + ".png";

    var gt = document.querySelector("select.goog-te-combo");
    if (gt) {
        gt.value = lang;
        gt.dispatchEvent(new Event("change"));
    }
});
</script>


<div id="google_translate_element" style="display:none;"></div>

<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,ar,zh-CN,es,fr,de,ru,pt,tr,it,ja,ko,nl,vi,id,th',
        layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL
    }, 'google_translate_element');
}
</script>

<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>





        </div>
        <!-- /toolbar-bottom -->

    </div><!-- /wrapper -->

   <!-- MOBILE MENU -->
<div class="offcanvas offcanvas-start canvas-mb" id="mobileMenu">
    <span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></span>

    <div class="mb-canvas-content">
        <div class="mb-body">

            <ul class="nav-ul-mb" id="wrapper-menu-navigation">

                <!-- HOME -->
                <li class="nav-mb-item">
                    <a href="index.php" class="mb-menu-link">
                        <span>Home</span>
                    </a>
                </li>

                <!-- GET SAMPLE -->
                <li class="nav-mb-item">
                    <a href="checkout.php" class="mb-menu-link">
                        <span>Get Sample</span>
                    </a>
                </li>

                <!-- PRODUCTS (SUBMENU) -->
                <li class="nav-mb-item">
                    <a href="#dropdown-products"
                       class="mb-menu-link collapsed"
                       data-bs-toggle="collapse"
                       aria-expanded="false">
                        <span>Products</span>
                        <span class="btn-open-sub"></span>
                    </a>

                    <div id="dropdown-products" class="collapse">
                        <ul class="sub-nav-menu">
                            <li>
                                <a href="puff-fryums-snacks.php" class="sub-nav-link">
                                    Puff - Fryums - Snacks - Seasoning
                                </a>
                            </li>
        
                            <li>
                                <a href="namkeen-masala.php" class="sub-nav-link">
                                    Namkeen Masala
                                </a>
                            </li>
                            <li>
                                <a href="chips-masala.php" class="sub-nav-link">
                                    Chips Masala
                                </a>
                            </li>
                            <li>
                                <a href="bhel-masala.php" class="sub-nav-link">
                                    Bhel Masala & Falahari Masala
                                </a>
                            </li>
                            <li>
                                <a href="other-spices.php" class="sub-nav-link">
                                    Other Spices
                                </a>
                            </li>
                            <li>
                                <a href="dehydrated-powder.php" class="sub-nav-link">
                                    Dehydrated Powder
                                </a>
                            </li>
                             <li>
                                <a href="prod.php" class="sub-nav-link">
                                    All Spices
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- ABOUT -->
                <li class="nav-mb-item">
                    <a href="aboutus.php" class="mb-menu-link">
                        <span>About Us</span>
                    </a>
                </li>

                <!-- CONTACT -->
                <li class="nav-mb-item">
                    <a href="contact.php" class="mb-menu-link">
                        <span>Contact Us</span>
                    </a>
                </li>

            </ul>

            <!-- SOCIAL & CONTACT -->
            <div class="mb-other-content">
                <div class="group-icon">

                    <a href="tel:+917773099818" class="site-nav-icon">Call</a>
                    <a href="https://wa.me/917773099818" target="_blank" class="site-nav-icon">WhatsApp</a>
                    <a href="https://www.instagram.com/exoraoverseas/" target="_blank" class="site-nav-icon">Instagram</a>
                    <a href="https://www.facebook.com/profile.php?id=61584449934228" target="_blank" class="site-nav-icon">Facebook</a>
                    <a href="https://t.me/exoraoverseas/" target="_blank" class="site-nav-icon">Telegram</a>
                    <a href="https://www.linkedin.com/in/exoraoverseas" target="_blank" class="site-nav-icon">LinkedIn</a>

                </div>

                <div class="mb-notice">
                    <a href="tel:+917773099818" class="text-need">Need help?</a>
                </div>

                <ul class="mb-info">
                    <li>
                        Address: A-202/2, Dindayal Complex,<br>
                        Ved Nagar, Ujjain, MP 456010
                    </li>
                    <li>Email: <b>example@example.com</b></li>
                    <li>Phone: <b>+91 7773099818</b></li>
                </ul>
            </div>

        </div>
    </div>
</div>
<!-- /MOBILE MENU -->



    <!-- Categories -->
    <div class="offcanvas offcanvas-start canvas-filter canvas-categories" id="shopCategories">
        <div class="canvas-wrapper">
            <div class="canvas-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                                    <path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z">
                                    </path>
                                </svg>
                <h5>Categories</h5>
                <span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></span>
            </div>
            <div class="canvas-body">
                <div class="wd-facet-categories">
                    <div role="dialog" class="facet-title collapsed" data-bs-target="#forChair" data-bs-toggle="collapse" aria-expanded="true" aria-controls="forChair">
                        <img class="avt" src="images/shop/product-1.jpg" alt="avt">
                        <span class="title">Chair</span>
                        <span class="icon icon-down"></span>
                    </div>
                    <div id="forChair" class="collapse">
                        <ul class="facet-body">
                            <li>
                                <a href="shop-default.php" class="item link"><img class="avt" src="images/shop/product-1.jpg" alt="avt"><span class="title-sub text-caption-1 text-secondary">Saddle Chair</span></a>
                            </li>
                            <li>
                                <a href="shop-default.php" class="item link"><img class="avt" src="images/shop/product-1.jpg" alt="avt"><span class="title-sub text-caption-1 text-secondary">Ergonomic Chair</span></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="wd-facet-categories">
                    <div role="dialog" class="facet-title collapsed" data-bs-target="#forDesk" data-bs-toggle="collapse" aria-expanded="true" aria-controls="forDesk">
                        <img class="avt" src="images/shop/popup-slidebar-item-2.jpg" alt="avt">
                        <span class="title">Desk</span>
                        <span class="icon icon-down"></span>
                    </div>
                    <div id="forDesk" class="collapse">
                        <ul class="facet-body">
                            <li>
                                <a href="shop-default.php" class="item link"><img class="avt" src="images/shop/popup-slidebar-item-2.jpg" alt="avt"><span class="title-sub text-caption-1 text-secondary">Office Desk</span></a>
                            </li>
                            <li>
                                <a href="shop-default.php" class="item link"><img class="avt" src="images/shop/popup-slidebar-item-2.jpg" alt="avt"><span class="title-sub text-caption-1 text-secondary">Standing Desk</span></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="wd-facet-categories">
                    <div role="dialog" class="facet-title collapsed" data-bs-target="#forPhone" data-bs-toggle="collapse" aria-expanded="true" aria-controls="forPhone">
                        <img class="avt" src="images/shop/product-5.jpg" alt="avt">
                        <span class="title">Phone</span>
                        <span class="icon icon-down"></span>
                    </div>
                    <div id="forPhone" class="collapse">
                        <ul class="facet-body">
                            <li>
                                <a href="shop-default.php" class="item link"><img class="avt" src="images/shop/product-5.jpg" alt="avt"><span class="title-sub text-caption-1 text-secondary">Charging Pad</span></a>
                            </li>
                            <li>
                                <a href="shop-default.php" class="item link"><img class="avt" src="images/shop/product-5.jpg" alt="avt"><span class="title-sub text-caption-1 text-secondary">Charging Stand</span></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="wd-facet-categories">
                    <div role="dialog" class="facet-title collapsed" data-bs-target="#forLamp" data-bs-toggle="collapse" aria-expanded="true" aria-controls="forLamp">
                        <img class="avt" src="images/gallery/gallery-3.jpg" alt="avt">
                        <span class="title">Lamp</span>
                        <span class="icon icon-down"></span>
                    </div>
                    <div id="forLamp" class="collapse">
                        <ul class="facet-body">
                            <li>
                                <a href="shop-default.php" class="item link"><img class="avt" src="images/gallery/gallery-3.jpg" alt="avt"><span class="title-sub text-caption-1 text-secondary">Reflection Lamp</span></a>
                            </li>
                            <li>
                                <a href="shop-default.php" class="item link"><img class="avt" src="images/gallery/gallery-3.jpg" alt="avt"><span class="title-sub text-caption-1 text-secondary">Shore Lamp</span></a>
                            </li>
                        </ul>
                    </div>
                </div>     
            </div>
        </div>
    </div> 
    <!-- /Categories -->

 
 




    <!-- size-guide -->
    <div class="modal fade modal-size-guide" id="size-guide">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content widget-tabs style-2">
                <table class="tab-sizeguide-table">
                    <thead>
                        <tr>
                            <th>Size</th>
                            <th>US</th>
                            <th>Bust</th>
                            <th>Waist</th>
                            <th>Low Hip</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>XS</td>
                            <td>2</td>
                            <td>32</td>
                            <td>24 - 25</td>
                            <td>33 - 34</td>
                        </tr>
                        <tr>
                            <td>S</td>
                            <td>4</td>
                            <td>26 - 27</td>
                            <td>34 - 35</td>
                            <td>35 - 26</td>
                        </tr>
                        <tr>
                            <td>M</td>
                            <td>6</td>
                            <td>28 - 29</td>
                            <td>36 - 37</td>
                            <td>38 - 40</td>
                        </tr>
                        <tr>
                            <td>L</td>
                            <td>8</td>
                            <td>30 - 31</td>
                            <td>38 - 29</td>
                            <td>42 - 44</td>
                        </tr>
                        <tr>
                            <td>XL</td>
                            <td>10</td>
                            <td>32 - 33</td>
                            <td>40 - 41</td>
                            <td>45 - 47</td>
                        </tr>
                        <tr>
                            <td>XXL</td>
                            <td>12</td>
                            <td>34 - 35</td>
                            <td>42 - 43</td>
                            <td>48 - 50</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- /size-guide -->

    <!-- Javascript -->

    <script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    // 1. **REQUIRED:** Set the language of your *original* website content.
    pageLanguage: 'en', 
    
    // 2. **OMIT** the 'includedLanguages' parameter.
    // By omitting this, the widget defaults to displaying the full dropdown
    // of all languages supported by Google Translate.
    
    // 3. (Optional) Set the layout.
    layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL 
  }, 'google_translate_element'); // This is the ID of the div where the selector goes.
}
</script>






    <?php if ($sent): ?>
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="successToast"
         class="toast align-items-center text-bg-success border-0"
         role="alert"
         aria-live="assertive"
         aria-atomic="true"
         data-bs-delay="5000">

        <div class="d-flex">
            <div class="toast-body">
                ✔ Thank you! Your feedback has been sent successfully.
            </div>
            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                    aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>




<?php if ($sent): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var toastEl = document.getElementById('successToast');
    if (toastEl) {
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
});
</script>
<?php endif; ?>






    <!-- Javascript -->
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/swiper-bundle.min.js"></script>
    <script type="text/javascript" src="js/carousel.js"></script>
    <script type="text/javascript" src="js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="js/lazysize.min.js"></script>
    <script type="text/javascript" src="js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="js/wow.min.js"></script>
    <script type="text/javascript" src="js/multiple-modal.js"></script>
    <script type="text/javascript" src="js/parallax.min.js"></script>
    <script type="text/javascript" src="js/simpleParallaxVanilla.umd.js"></script>
    <script type="text/javascript" src="js/main.js"></script>
</body>

</html>