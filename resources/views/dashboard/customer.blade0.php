<!DOCTYPE html>
<html lang="en">

<head>
    <title>Plant Shop - E-Commerce</title>
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/32/2909/2909767.png">

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css" href="{{ asset('ecom/landing/css/normalize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('ecom/landing/icomoon/icomoon.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('ecom/landing/css/vendor.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('ecom/landing/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

</head>

<body data-bs-spy="scroll" data-bs-target="#header" tabindex="0">

    <div id="header-wrap">

        <div class="top-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <div class="social-links">
                            <ul>
                                <li>
                                    <a href="#"><i class="icon icon-facebook"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="icon icon-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="icon icon-youtube-play"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="icon icon-behance-square"></i></a>
                                </li>
                            </ul>
                        </div><!--social-links-->
                    </div>
                    <div class="col-md-6 primarynav">
                        <div class="right-element">

                            <!--<a href="#" class="user-account for-buy"><i
         class="icon icon-user"></i><span>
                                        @auth('customer')
    {{ Auth::guard('customer')->user()->name }}
@else
    Login
@endauth

                                    </a>-->



                            <div class="action-menu">

                                <div class="search-bar">
                                    <a href="#" class="search-button search-toggle" data-selector="#header-wrap">
                                        <i class="icon icon-search"></i>
                                    </a>
                                    <form role="search" method="get" class="search-box">
                                        <input class="search-field text search-input" placeholder="Search"
                                            type="search">
                                    </form>
                                </div>

                            </div>

                            <a href="#" class="cart for-buy"><i class="icon icon-clipboard"></i><span>Cart:(0
                                    $)</span></a>

                            <div class="dropdown">
                                <button class="dropbtn">
                                    <img class="accuntimg" src="{{ asset('/images/1249474012') }}"
                                        alt="profile" />
                                    @auth('customer')
                                        {{ Auth::guard('customer')->user()->name }} ≣
                                    @else
                                        Login
                                    @endauth
                                </button>
                                <div class="dropdown-content">
                                    <a href="#home">Profile</a>
                                    <a href="{{ route('customer.wallet') }}">Wallet</a>
                                    <a href="{{ route('logout') }}">Logout</a>
                                </div>
                            </div>


                            <!--<div class="dropdown">
                                <button class="dropbtn">

                                    <img class="accuntimg" src="{{ asset('template/images/faces/face28.jpg') }}" alt="profile"/>

                                    @auth
                                                {{ Auth::user()->name }} ≣
@else
    Login
                                    @endauth

                                  <i class="fa fa-caret-down"></i>
                                </button>
                                <div class="dropdown-content">
                                  <a href="#">Profile</a>
                                  <a href="#">Wallet</a>
                                  <a href="{{ route('logout') }}">Logout</a>
                                </div>-->


                        </div><!--top-right-->
                    </div>

                </div>
            </div>
        </div><!--top-content-->

        <body>
            <header id="header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="main-logo">
                                <a href="index.html"><img src="https://via.placeholder.com/150x50?text=Plant+Shop+Logo"
                                        alt="logo"></a>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <nav id="navbar">
                                <div class="main-menu stellarnav">
                                    <ul class="menu-list">
                                        <li class="menu-item active"><a href="#home">Home</a></li>
                                        <li class="menu-item has-sub">
                                            <a href="#pages" class="nav-link">Pages</a>
                                            <ul>
                                                <li class="active"><a href="index.html">Home</a></li>
                                                <li><a href="index.html">About</a></li>
                                                <li><a href="index.html">Care Guides</a></li>
                                                <li><a href="index.html">Blog</a></li>
                                                <li><a href="index.html">Post Single</a></li>
                                                <li><a href="index.html">Our Store</a></li>
                                                <li><a href="index.html">Product Single</a></li>
                                                <li><a href="index.html">Contact</a></li>
                                                <li><a href="index.html">Thank You</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item"><a href="#featured-plants"
                                                class="nav-link">Featured</a></li>
                                        <li class="menu-item"><a href="#popular-plants" class="nav-link">Popular</a>
                                        </li>
                                        <li class="menu-item"><a href="#special-offer" class="nav-link">Offer</a>
                                        </li>
                                        <li class="menu-item"><a href="#latest-blog" class="nav-link">Articles</a>
                                        </li>
                                    </ul>
                                    <div class="hamburger">
                                        <span class="bar"></span>
                                        <span class="bar"></span>
                                        <span class="bar"></span>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </header>

            <section id="billboard">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <button class="prev slick-arrow">
                                <i class="icon icon-arrow-left"></i>
                            </button>
                            <div class="main-slider pattern-overlay">
                                <div class="slider-item">
                                    <div class="banner-content">
                                        <h2 class="banner-title">Bring Nature Home</h2>
                                        <p>Explore our vibrant collection of plants to brighten your space. From lush
                                            greenery to colorful blooms, find your perfect plant companion.</p>
                                        <div class="btn-wrap">
                                            <a href="#" class="btn btn-outline-accent btn-accent-arrow">Shop
                                                Now<i class="icon icon-ns-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <img src="https://via.placeholder.com/1200x400?text=Plant+Banner+1" alt="banner"
                                        class="banner-image">
                                </div>
                                <div class="slider-item">
                                    <div class="banner-content">
                                        <h2 class="banner-title">Grow with Ease</h2>
                                        <p>Discover pots and fertilizers to nurture your plants. Create a thriving
                                            garden with our curated essentials.</p>
                                        <div class="btn-wrap">
                                            <a href="#" class="btn btn-outline-accent btn-accent-arrow">Shop
                                                Now<i class="icon icon-ns-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <img src="https://via.placeholder.com/1200x400?text=Plant+Banner+2" alt="banner"
                                        class="banner-image">
                                </div>
                            </div>
                            <button class="next slick-arrow">
                                <i class="icon icon-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section id="latest-blog" class="py-5 my-5">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="section-header align-center">
                                <div class="title">
                                    <span>Explore our guides</span>
                                </div>
                                <h2 class="section-title">Latest categories</h2>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <article class="column" data-aos="fade-up">
                                        <figure>
                                            <a href="#" class="image-hvr-effect">
                                                <img src="{{ asset('images/item/1-3.jpg') }}"
                                                    alt="post" class="post-image">
                                            </a>
                                        </figure>
                                        <div class="post-item">
                                            <div class="meta-date">Mar 30, 2025</div>
                                            <h3><a href="#">How to Care for Your Indoor Plants</a></h3>
                                            <div class="links-element">
                                                <div class="categories">Plant</div>
                                                <div class="social-links">
                                                    <ul>
                                                        <li><a href="#"><i class="icon icon-facebook"></i></a>
                                                        </li>
                                                        <li><a href="#"><i class="icon icon-twitter"></i></a>
                                                        </li>
                                                        <li><a href="#"><i
                                                                    class="icon icon-behance-square"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                                <div class="col-md-4">
                                    <article class="column" data-aos="fade-up" data-aos-delay="200">
                                        <figure>
                                            <a href="#" class="image-hvr-effect">
                                                <img src="https://via.placeholder.com/400x300?text=Pot+Design"
                                                    alt="post" class="post-image">
                                            </a>
                                        </figure>
                                        <div class="post-item">
                                            <div class="meta-date">Mar 29, 2025</div>
                                            <h3><a href="#">Choosing the Perfect Pot for Your Plant</a></h3>
                                            <div class="links-element">
                                                <div class="categories">Pot</div>
                                                <div class="social-links">
                                                    <ul>
                                                        <li><a href="#"><i class="icon icon-facebook"></i></a>
                                                        </li>
                                                        <li><a href="#"><i class="icon icon-twitter"></i></a>
                                                        </li>
                                                        <li><a href="#"><i
                                                                    class="icon icon-behance-square"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                                <div class="col-md-4">
                                    <article class="column" data-aos="fade-up" data-aos-delay="400">
                                        <figure>
                                            <a href="#" class="image-hvr-effect">
                                                <img src="https://via.placeholder.com/400x300?text=Fertilizer+Tips"
                                                    alt="post" class="post-image">
                                            </a>
                                        </figure>
                                        <div class="post-item">
                                            <div class="meta-date">Feb 27, 2025</div>
                                            <h3><a href="#">Best Fertilizers for Healthy Growth</a></h3>
                                            <div class="links-element">
                                                <div class="categories">Fertilizer</div>
                                                <div class="social-links">
                                                    <ul>
                                                        <li><a href="#"><i class="icon icon-facebook"></i></a>
                                                        </li>
                                                        <li><a href="#"><i class="icon icon-twitter"></i></a>
                                                        </li>
                                                        <li><a href="#"><i
                                                                    class="icon icon-behance-square"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            </div>
                            <div class="row">
                                <div class="btn-wrap align-center">
                                    <a href="#" class="btn btn-outline-accent btn-accent-arrow"
                                        tabindex="0">Read All Articles<i class="icon icon-ns-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="featured-plants" class="py-5 my-5">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="section-header align-center">
                                <div class="title">
                                    <span>Some quality items</span>
                                </div>
                                <h2 class="section-title">Featured Plants</h2>
                            </div>
                            <div class="product-list" data-aos="fade-up">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="product-item">
                                            <figure class="product-style">
                                                <img src="https://via.placeholder.com/300x400?text=Monstera"
                                                    alt="Plant" class="product-item">
                                                <button type="button" class="add-to-cart"
                                                    data-product-tile="add-to-cart">Add to Cart</button>
                                            </figure>
                                            <figcaption>
                                                <h3>Monstera Deliciosa</h3>
                                                <span>Green Haven</span>
                                                <div class="item-price">$ 25.00</div>
                                            </figcaption>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="btn-wrap align-right">
                                    <a href="#" class="btn-accent-arrow">View all products <i
                                            class="icon icon-ns-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="best-selling" class="leaf-pattern-overlay">
                <div class="corner-pattern-overlay"></div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <figure class="products-thumb">
                                        <img src="https://via.placeholder.com/400x500?text=Fiddle+Leaf+Fig"
                                            alt="plant" class="single-image">
                                    </figure>
                                </div>
                                <div class="col-md-6">
                                    <div class="product-entry">
                                        <h2 class="section-title divider">Best Selling Plant</h2>
                                        <div class="products-content">
                                            <div class="author-name">By Green Haven</div>
                                            <h3 class="item-title">Fiddle Leaf Fig</h3>
                                            <p>Bring elegance to your home with this stunning Fiddle Leaf Fig, perfect
                                                for any indoor space.</p>
                                            <div class="item-price">$ 45.00</div>
                                            <div class="btn-wrap">
                                                <a href="#" class="btn-accent-arrow">Shop Now <i
                                                        class="icon icon-ns-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="popular-plants" class="py-5 my-5 bookshelf">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="section-header align-center">
                                <div class="title">
                                    <span>Some quality items</span>
                                </div>
                                <h2 class="section-title">Popular Plants</h2>
                            </div>
                            <ul class="tabs">
                                <li data-tab-target="#all-genre" class="active tab">All Categories</li>
                                <li data-tab-target="#indoor" class="tab">Indoor</li>
                                <li data-tab-target="#outdoor" class="tab">Outdoor</li>
                                <li data-tab-target="#succulents" class="tab">Succulents</li>
                                <li data-tab-target="#pots" class="tab">Pots</li>
                                <li data-tab-target="#fertilizers" class="tab">Fertilizers</li>
                            </ul>
                            <div class="tab-content">
                                <div id="all-genre" data-tab-content class="active">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Snake+Plant"
                                                        alt="Plant" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Snake Plant</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 20.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Pothos"
                                                        alt="Plant" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Pothos</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 15.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Ceramic+Pot"
                                                        alt="Pot" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Ceramic Pot</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 30.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Organic+Fertilizer"
                                                        alt="Fertilizer" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Organic Fertilizer</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 10.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="indoor" data-tab-content>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Peace+Lily"
                                                        alt="Plant" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Peace Lily</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 22.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="outdoor" data-tab-content>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Lavender"
                                                        alt="Plant" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Lavender</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 18.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="succulents" data-tab-content>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Aloe+Vera"
                                                        alt="Plant" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Aloe Vera</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 15.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="pots" data-tab-content>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Clay+Pot"
                                                        alt="Pot" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Clay Pot</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 25.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="fertilizers" data-tab-content>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="product-item">
                                                <figure class="product-style">
                                                    <img src="https://via.placeholder.com/300x400?text=Liquid+Fertilizer"
                                                        alt="Fertilizer" class="product-item">
                                                    <button type="button" class="add-to-cart"
                                                        data-product-tile="add-to-cart">Add to Cart</button>
                                                </figure>
                                                <figcaption>
                                                    <h3>Liquid Fertilizer</h3>
                                                    <span>Green Haven</span>
                                                    <div class="item-price">$ 12.00</div>
                                                </figcaption>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="quotation" class="pb-5 mb-5 align-center">
                <div class="inner-content">
                    <h2 class="section-title divider">Quote of the Day</h2>
                    <blockquote data-aos="fade-up">
                        <q>"The love of gardening is a seed once sown that never dies."</q>
                        <div class="author-name">Gertrude Jekyll</div>
                    </blockquote>
                </div>
            </section>

            <section id="special-offer" class="pb-5 mb-5 bookshelf">
                <div class="section-header align-center">
                    <div class="title">
                        <span>Grab your opportunity</span>
                    </div>
                    <h2 class="section-title">Plants with Offer</h2>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="inner-content">
                            <div class="product-list" data-aos="fade-up">
                                <div class="grid product-grid">
                                    <div class="product-item">
                                        <figure class="product-style">
                                            <img src="https://via.placeholder.com/300x400?text=Spider+Plant"
                                                alt="Plant" class="product-item">
                                            <button type="button" class="add-to-cart"
                                                data-product-tile="add-to-cart">Add to Cart</button>
                                        </figure>
                                        <figcaption>
                                            <h3>Spider Plant</h3>
                                            <span>Green Haven</span>
                                            <div class="item-price">
                                                <span class="prev-price">$ 30.00</span>$ 20.00
                                            </div>
                                        </figcaption>
                                    </div>
                                    <div class="product-item">
                                        <figure class="product-style">
                                            <img src="https://via.placeholder.com/300x400?text=Terracotta+Pot"
                                                alt="Pot" class="product-item">
                                            <button type="button" class="add-to-cart"
                                                data-product-tile="add-to-cart">Add to Cart</button>
                                        </figure>
                                        <figcaption>
                                            <h3>Terracotta Pot</h3>
                                            <span>Green Haven</span>
                                            <div class="item-price">
                                                <span class="prev-price">$ 35.00</span>$ 25.00
                                            </div>
                                        </figcaption>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="subscribe">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="title-element">
                                        <h2 class="section-title divider">Subscribe to our newsletter</h2>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="subscribe-content" data-aos="fade-up">
                                        <p>Stay updated with the latest plant care tips and exclusive offers.</p>
                                        <div id="form">
                                            <input type="text" name="email"
                                                placeholder="Enter your email address here">
                                            <button class="btn-subscribe">
                                                <span>Send</span>
                                                <i class="icon icon-send"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="download-app" class="leaf-pattern-overlay">
                <div class="corner-pattern-overlay"></div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-5">
                                    <figure>
                                        <img src="https://via.placeholder.com/300x500?text=Plant+App" alt="phone"
                                            class="single-image">
                                    </figure>
                                </div>
                                <div class="col-md-7">
                                    <div class="app-info">
                                        <h2 class="section-title divider">Download our app now!</h2>
                                        <p>Manage your plant care and shop our collection on the go with our mobile app.
                                        </p>
                                        <div class="google-app">
                                            <img src="https://via.placeholder.com/150x50?text=Google+Play"
                                                alt="google play">
                                            <img src="https://via.placeholder.com/150x50?text=App+Store"
                                                alt="app store">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <footer id="footer">
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="footer-item">
                                <div class="company-brand">
                                    <img src="https://via.placeholder.com/150x50?text=Plant+Shop+Logo" alt="logo"
                                        class="footer-logo">
                                    <p>Discover a wide range of plants, pots, and fertilizers to create your perfect
                                        green space. Shop with us for quality and care.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="footer-menu">
                                <h5>About Us</h5>
                                <ul class="menu-list">
                                    <li class="menu-item"><a href="#">Vision</a></li>
                                    <li class="menu-item"><a href="#">Articles</a></li>
                                    <li class="menu-item"><a href="#">Careers</a></li>
                                    <li class="menu-item"><a href="#">Service Terms</a></li>
                                    <li class="menu-item"><a href="#">Donate</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="footer-menu">
                                <h5>Discover</h5>
                                <ul class="menu-list">
                                    <li class="menu-item"><a href="#">Home</a></li>
                                    <li class="menu-item"><a href="#">Plants</a></li>
                                    <li class="menu-item"><a href="#">Pots</a></li>
                                    <li class="menu-item"><a href="#">Fertilizers</a></li>
                                    <li class="menu-item"><a href="#">Advanced Search</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="footer-menu">
                                <h5>My Account</h5>
                                <ul class="menu-list">
                                    <li class="menu-item"><a href="#">Sign In</a></li>
                                    <li class="menu-item"><a href="#">View Cart</a></li>
                                    <li class="menu-item"><a href="#">My Wishlist</a></li>
                                    <li class="menu-item"><a href="#">Track My Order</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="footer-menu">
                                <h5>Help</h5>
                                <ul class="menu-list">
                                    <li class="menu-item"><a href="#">Help Center</a></li>
                                    <li class="menu-item"><a href="#">Report a Problem</a></li>
                                    <li class="menu-item"><a href="#">Suggesting Edits</a></li>
                                    <li class="menu-item"><a href="#">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>

            <div id="footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="copyright">
                                <div class="row">

                                    <div class="col-md-6">
                                        <p>© 2022 All rights reserved. Free HTML Template by <a
                                                href="https://www.templatesjungle.com/"
                                                target="_blank">TemplatesJungle</a></p>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="social-links align-right">
                                            <ul>
                                                <li>
                                                    <a href="#"><i class="icon icon-facebook"></i></a>
                                                </li>
                                                <li>
                                                    <a href="#"><i class="icon icon-twitter"></i></a>
                                                </li>
                                                <li>
                                                    <a href="#"><i class="icon icon-youtube-play"></i></a>
                                                </li>
                                                <li>
                                                    <a href="#"><i class="icon icon-behance-square"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            </div><!--grid-->

                        </div><!--footer-bottom-content-->
                    </div>
                </div>
            </div>

             <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>


            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous">
            </script>
            <script src="{{ asset('ecom/landing/js/jquery-1.11.0.min.js') }}"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous">
            </script>
            <script src="{{ asset('ecom/landing/js/plugins.js') }}"></script>
            <script src="{{ asset('ecom/landing/js/script.js') }}"></script>

        </body>

</html>
