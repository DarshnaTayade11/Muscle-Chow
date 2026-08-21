@extends('includes.app')
@section('content')

<div>
    <video autoplay muted loop playsinline class="hero-video">
        <source src="{{ asset('assets/img/indexpage/index-page-hero-video.mp4') }}" type="video/mp4">
    </video>
</div>


<!-- collection area start -->
<div class="aqf-collection-area fix  sectionspacing">
    <div class="container">
        <div class="aqf-collection-top mb-40">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <div class="aqf-collection-title-box text-center text-md-start mb-15">
                        <h4 class="aq-section-title ff-satoshi-med fs-38 mb-0">Our Menu</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="aqf-collection-btn text-center text-md-end mb-15">
                        <a class="aq-btn-text aq-btn-underline" href="{{ url('/our-menu') }}">View all products</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="our-menu-section">

            <div class="aqf-collection-slider-wrap">
                <div class="swiper aqf-collection-active">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="aqf-collection-item p-relative">
                                <a href="{{ url('/our-menu') }}">
                                    <div class="aqf-categories-main-div">
                                        <div class="aqf-categories-main-div-img">
                                            <img src="{{ asset('assets/img/slider/slider1.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <p>Fresh Meals </p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="aqf-collection-item p-relative">
                                <a href="{{ url('/our-menu') }}">
                                    <div class="aqf-categories-main-div">
                                        <div class="aqf-categories-main-div-img">
                                            <img src="{{ asset('assets/img/slider/slider1.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <p>Frozen Meals</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="aqf-collection-item p-relative">
                                <a href="{{ url('/weekly-meal-plan') }}">
                                    <div class="aqf-categories-main-div">
                                        <div class="aqf-categories-main-div-img">
                                            <img src="{{ asset('assets/img/slider/slider1.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <p>Weekly Meal Plan</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="aqf-collection-item p-relative">
                                <a href="{{ url('/our-menu') }}">
                                    <div class="aqf-categories-main-div">
                                        <div class="aqf-categories-main-div-img">
                                            <img src="{{ asset('assets/img/slider/slider1.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <p>Chia puddings</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="aqf-collection-item p-relative">
                                <a href="{{ url('/our-menu') }}">
                                    <div class="aqf-categories-main-div">
                                        <div class="aqf-categories-main-div-img">
                                            <img src="{{ asset('assets/img/slider/slider1.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <p>Bites & boosters</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="aqf-collection-item p-relative">
                                <a href="{{ url('/our-menu') }}">
                                    <div class="aqf-categories-main-div">
                                        <div class="aqf-categories-main-div-img">
                                            <img src="{{ asset('assets/img/slider/slider1.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <p>Protein packs and breakfast</p>
                                    </div>
                                </a>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- collection area end -->



<section class="healthy-meal-section sectionspacing">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left Content -->
            <div class="col-lg-5 mb-4 mb-lg-0 p-3">
                <h2 class="meal-title">
                    MUSCLE CHOW <br>
                    FRESH & HEALTHY MEALS <br>
                    DELIVERED TO YOUR <br>
                    DOOR OR WORKPLACE.
                </h2>

                <p class="meal-desc ">
                    We’re passionate about food and believe healthy eating should
                    be simple and stress-free. That’s why we take care of the meal
                    planning, cooking and macro counting for you. We prepare fresh,
                    high-quality meals and deliver them right to your doorstep.
                    Whether your goal is weight loss, muscle gain, improved fitness,
                    or maintaining a healthy lifestyle, our nutritious meals are
                    designed to support your journey and help you achieve your goals.
                </p>

                <a href="{{ url('/our-menu') }}" class="btn meal-btn">
                    FIND OUT MORE
                </a>
            </div>

            <!-- Right Image -->
            <div class="col-lg-7">
                <div class="meal-img">
                    <img src="{{ asset('assets/img/indexpage/image 16.png') }}" class="img-fluid" alt="Healthy Meal">
                </div>
            </div>

        </div>
    </div>
</section>

<section class="offer-section sectionspacing">
    <div class="container">
        <div class="offer-banner"
            style="background: url('{{ asset('assets/img/indexpage/bg.png') }}') center center / cover no-repeat;">

            <div class="row align-items-center">

                <!-- Left Image -->
                <div class="col-lg-3 text-center mb-4 mb-lg-0">
                    <img src="{{ asset('assets/img/indexpage/dish.png') }}"
                        class="img-fluid offer-food"
                        alt="Healthy Meal">
                </div>

                <!-- Center Content -->
                <div class="col-lg-5 text-center text-lg-start mb-4 mb-lg-0">
                    <h2 class="offer-title">
                        Simple Your Life With <br>
                        Healthy Meals Delivered
                    </h2>
                </div>

                <!-- Discount -->
                <div class="col-lg-2 text-center mb-4 mb-lg-0">
                    <div class="offer-circle">
                        <span class="small-text">Flat</span>
                        <h3>10%</h3>
                        <span class="off-text">OFF</span>
                        <p>On Your <br> Next Order</p>
                    </div>
                </div>

                <!-- Coupon -->
                <div class="col-lg-2 text-center">
                    <p class="coupon-text">Use Coupon Code :</p>

                    <h6 class="coupon-code">TRDA_HXSDCDHJ07</h6>

                    <a href="{{ url('/our-menu') }}" class="btn btn-success px-4 py-2 rounded-pill">
                        Order Now
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>
<section class="healthy-meal-section sectionspacing">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="meal-img">
                    <img src="{{ asset('assets/img/indexpage/gujn 1.png') }}"
                        class="img-fluid"
                        alt="Food is Life">
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-lg-6 text-center p-5">

                <h2 class="meal-title">
                    Food is Life!
                </h2>

                <p class="meal-desc">
                    Freshly cooked. High in protein. Packed with nutrition.
                    Every Muscle Chow meal is crafted to keep you energized
                    and performing at your best.
                </p>

                <a href="{{ url('about-us') }}" class="btn meal-btn forradius">
                    About us
                </a>

            </div>

        </div>
    </div>
</section>




<!-- testimonial area start -->

<div class="aqf-testimonial-area  fix sectionspacing">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-8 col-lg-10">
                <div class="aqf-testimonial-slider p-relative">
                    <div class="aqf-testimonial-arrow">
                        <button class="aqf-testimonial-prev">
                            <i>
                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
                                    <path d="M5.75 10.75L0.75 5.75L5.75 0.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </i>
                        </button>
                        <button class="aqf-testimonial-next">
                            <i>
                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
                                    <path d="M0.75 10.75L5.75 5.75L0.75 0.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </i>
                        </button>
                    </div>
                    <div class="swiper aqf-testimonial-active">
                        <h2 class="work-title text-center mb-40">
                            Testimonials
                        </h2>
                        <div class="swiper-wrapper">
                            <div class="swiper-slide forborder">
                                <div class="aqf-testimonial-item text-center">
                                    <!-- <span class="aqf-testimonial-quote">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="41" viewBox="0 0 56 41" fill="none">
                                                    <path d="M25.4502 0.75V24.127L13.3496 38.54V23.6504H0.75V0.75H25.4502ZM54.8496 0.75V24.127L42.75 38.54V23.6504H30.1504V0.75H54.8496Z" stroke="#000709" stroke-width="1.5" />
                                                </svg>
                                            </span> -->
                                    <div class="aqf-testimonial-text">
                                        <p>
                                            "I have been top Muscle Chow fan for almost 3 years now. Having someone
                                            so knowledgeable and experienced like Muscle Chow team is amazing and I am so thankful fo
                                            r the support! I find it much easier to stick to healthy wholesome foods when I have my meals in my
                                            fridge ready to eat, super easy and convenient. Whether you are a weekend gym goer, full time athlete,
                                            or a busy parent juggling kids and work and life, MuscleChow has got you covered, large variety, customised
                                            and top quality delicious meals all freshly made for you to the highest standard!!"
                                        </p>
                                    </div>
                                    <div class="aqf-testimonial-ratting">
                                        <p>-Katya Nosova-</p>
                                    </div>
                                    <div class="aqf-testimonial-info">
                                        <img src="{{ asset('assets/img/indexpage/testimonial1.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide forborder">
                                <div class="aqf-testimonial-item text-center">

                                    <div class="aqf-testimonial-text">
                                        <p>
                                            “I have been using Muscle Chow for many years now, it helps me stay on my diet and meet the requirements that I need for my specific goals. Everything is always measured perfect and my food is always delivered on time. I highly recommend Muscle Chow to anyone trying to get in the best shape of their life.
                                            Consistency is key and Muscle Chow make consistency so easy because everything is prepared for you.”
                                        </p>
                                    </div>
                                    <div class="aqf-testimonial-ratting">
                                        <p>-Joseph Rakich-</p>
                                    </div>
                                    <div class="aqf-testimonial-info">
                                        <img src="{{ asset('assets/img/indexpage/testimonial2.png') }}" alt="">
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <!-- <div class="aqf-testimonial-dot text-center mt-30"></div> -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- testimonial area end -->






<div class="aqf-seller-area  fix sectionspacing">
    <div class="container">
        <div class="aqf-collection-top mb-40">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <div class="aqf-collection-title-box text-center text-md-start mb-15">
                        <h4 class="aq-section-title ff-satoshi-med fs-38 mb-0">Shop Gluten Free</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="aqf-collection-btn text-center text-md-end mb-15">
                        <a class="aq-btn-text aq-btn-underline" href="{{ url('/our-menu') }}">View all products</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="aq-product-slide-wrap p-relative">

            <div class="swiper aq-product-active">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <!-- <div class="aq-product-badge">
                                    <span class="clr-sale">.</span>
                                </div> -->
                                <div class="aq-product-badge">
                                    <span class="clr-sale"></span>
                                </div>
                                <a href="{{ url('/product-detail') }}">
                                    <img src="{{ asset('assets/img/product/Curried Sausages.jpg') }}"
                                        class="img-fluid"
                                        alt="Curried Sausages">
                                </a>
                            </div>
                            <div class="aq-product-content ">
                                <div class="aq-product-ratting forspacing">
                                    <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="Star">
                                </div>
                                <div class="forspacing">

                                    <div class="meal-nutrition">
                                        Cals: 621 |
                                        P: 22.5g |
                                        C: 48.6g |<br>
                                        F: 36g
                                    </div>

                                    <!-- Price -->
                                    <div class="meal-price">
                                        $13.50
                                    </div>

                                    <!-- Product Name -->
                                    <h4 class="aq-product-title text-start">
                                        <a href="{{ url('/product-detail') }}">Curried Sausages</a>
                                    </h4>
                                    <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                                        Buy now
                                    </a>



                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">

                                <div class="aq-product-badge">
                                    <span class="clr-hot"></span>
                                </div>
                                <!--   <div class="aq-product-badge">
                                    <span class="clr-hot">Frozen</span>
                                </div> -->

                                <a href="{{ url('/product-detail') }}">
                                    <img src="{{ asset('assets/img/product/Asian Stir Fried Rice.jpg') }}"
                                        class="img-fluid"
                                        alt="Asian Stir Fried Rice">
                                </a>
                            </div>

                            <div class="aq-product-content ">
                                <div class="aq-product-ratting forspacing">
                                    <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="Star">
                                </div>
                                <div class="forspacing">
                                    <div class="meal-nutrition">
                                        Cals: 432 | P: 26.8g | C: 41.0g |<br>
                                        F: 16.7g
                                    </div>

                                    <!-- Price -->
                                    <div class="meal-price">
                                        $13.00
                                    </div>

                                    <!-- Product Name -->
                                    <h4 class="aq-product-title text-start">
                                        <a href="{{ url('/product-detail') }}">Asian Stir Fried Rice</a>
                                    </h4>
                                    <a href="{{ url('/product-detail') }}" class="btn sliderbtn  w-100">
                                        Buy now
                                    </a>


                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <!-- <div class="aq-product-badge">
                                    <span class="clr-new">Fresh</span>
                                </div> -->
                                <div class="aq-product-badge">
                                    <span class="clr-hot"></span>
                                </div>
                                <a href="{{ url('/product-detail') }}">
                                    <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}"
                                        class="img-fluid"
                                        alt="Roast Pork">
                                </a>
                            </div>
                            <div class="aq-product-content ">
                                <div class="aq-product-ratting forspacing">
                                    <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="Star">
                                </div>
                                <div class="forspacing">
                                    <div class="meal-nutrition">
                                        Cals: 418 | P: 40.9g | C: 24.6g |<br>
                                        F: 15.2g
                                    </div>

                                    <!-- Price -->
                                    <div class="meal-price">
                                        $14.00
                                    </div>

                                    <!-- Product Name -->
                                    <h4 class="aq-product-title text-start">
                                        <a href="{{ url('/product-detail') }}">Honey Mustard Roast Pork</a>
                                    </h4>
                                    <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                                        Buy now
                                    </a>


                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <div class="aq-product-badge">
                                    <span class="clr-hot"></span>
                                </div>

                                <a href="{{ url('/product-detail') }}">
                                    <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}"
                                        class="img-fluid"
                                        alt="Barramundi">
                                </a>
                            </div>
                            <div class="aq-product-content">
                                <div class="aq-product-ratting forspacing">
                                    <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="Star">
                                </div>
                                <div class="forspacing">
                                    <div class="meal-nutrition">
                                        Cals: 485 | P: 30.4g | C: 39.6g |<br>
                                        F:22.2g
                                    </div>

                                    <!-- Price -->
                                    <div class="meal-price">
                                        $14.50
                                    </div>

                                    <!-- Product Name -->
                                    <h4 class="aq-product-title text-start">
                                        <a href="{{ url('/product-detail') }}">Yellow Fish Curry - Barramundi</a>
                                    </h4>
                                    <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                                        Buy now
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- saller area end -->


<section class="healthy-meal-section forbgcolor ">
    <div class="container p-3">
        <div class="row align-items-center">

            <!-- Left Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="meal-img videocolor">
                    <video class="img-fluid w-100" autoplay muted loop playsinline>
                        <source src="{{ asset('assets/img/indexpage/index2nd.mp4') }}" type="video/mp4">
                    </video>
                </div>
            </div>
            <!-- Right Content -->
            <div class="col-lg-6 text-center p-5">

                <h2 class="meal-title">
                    Eat Well, Live Well
                </h2>

                <p class="meal-desc">
                    Meet Nicole Saliba, Accredited Practicing Dietitian, owner of Eatsense
                    and the fabulous Activate Foods dietitian.
                </p>

                <a href="{{ url('/about-us') }}" class="btn meal-btn forradius">
                    Learn more
                </a>

            </div>

        </div>
    </div>
</section>


<section class="how-work-section sectionspacing">

    <div class="container">

        <!-- Heading -->
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">

                <h2 class="work-title">
                    How It Works
                </h2>

                <p class="work-subtitle">
                    Hit your goals effortlessly with 3 simple steps
                </p>

                <a href="{{ url('/our-menu') }}" class="btn work-btn mb-20">
                    Order Now
                </a>

            </div>
        </div>

        <!-- Image -->
        <div class="row mt-5">

            <div class="col-12">

                <img src="{{ asset('assets/img/indexpage/work.png') }}"
                    class="img-fluid w-100 work-image"
                    alt="How It Works">

            </div>
            <!-- Bottom Features -->
            <div class="work-features sectionspacing">

                <div class="row justify-content-center gx-5 gy-4 text-center">

                    <div class="col-auto">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <img src="{{ asset('assets/img/indexpage/chef.svg') }}" alt="">
                            </div>
                            <h6>Chef Prepared</h6>
                        </div>
                    </div>

                    <div class="col-auto">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <img src="{{ asset('assets/img/indexpage/nationa.svg') }}" alt="">
                            </div>
                            <h6>National Delivery</h6>
                        </div>
                    </div>

                    <div class="col-auto">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <img src="{{ asset('assets/img/indexpage/Meal.svg') }}" alt="">
                            </div>
                            <h6>Meal Plans</h6>
                        </div>
                    </div>

                    <div class="col-auto">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <img src="{{ asset('assets/img/indexpage/easy.svg') }}" alt="">
                            </div>
                            <h6>Easy Macros</h6>
                        </div>
                    </div>

                    <div class="col-auto">
                        <div class="feature-box">

                            <div class="feature-icon">
                                <img src="{{ asset('assets/img/indexpage/high-protein.svg') }}" alt="">
                            </div>
                            <h6>High Protein</h6>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    </div>

    </div>

</section>


<section class="favourite-section sectionspacing">
    <div class="container">
        <div class="aqf-collection-top mb-40">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <div class="aqf-collection-title-box text-center text-md-start mb-15">
                        <h4 class="aq-section-title ff-satoshi-med fs-38 mb-0">Favourites</h4>
                    </div>
                </div>
                <div class="col-md-6">

                </div>
            </div>
        </div>


        <div class="row g-4">

            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="fav-card bg-cream">

                    <div class="fav-img">
                        <img src="{{ asset('assets/img/indexpage/Dukkah Chicken Salad.png') }}"
                            class="img-fluid"
                            alt="">
                    </div>

                    <div class="fav-content">
                        <span class="fav-tag">Favourites</span>

                        <h3>Dukkah Chicken Salad</h3>

                        <a href="{{ url('/product-detail') }}" class="btn fav-btn">
                            Show more
                        </a>
                    </div>

                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="fav-card bg-pink">

                    <div class="fav-img">
                        <img src="{{ asset('assets/img/indexpage/Chicken Laksa.png') }}"
                            class="img-fluid"
                            alt="">
                    </div>

                    <div class="fav-content">
                        <span class="fav-tag">Favourites</span>

                        <h3>Chicken Laksa</h3>

                        <a href="{{ url('/product-detail') }}" class="btn fav-btn">
                            Show more
                        </a>
                    </div>

                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="fav-card bg-blue">

                    <div class="fav-img">
                        <img src="{{ asset('assets/img/indexpage/Mexican Beef Burrito Bowl.png') }}"
                            class="img-fluid"
                            alt="">
                    </div>

                    <div class="fav-content">
                        <span class="fav-tag">Favourites</span>

                        <h3>Mexican Beef Burrito Bowl</h3>

                        <a href="{{ url('/product-detail') }}" class="btn fav-btn">
                            Show more
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>



<div class="aqf-seller-area fix sectionspacing">
    <div class="container">
        <div class="aqf-collection-top mb-40">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <div class="aqf-collection-title-box text-center text-md-start mb-15">
                        <h4 class="aq-section-title ff-satoshi-med fs-38 mb-0">Plant Based Meals</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="aqf-collection-btn text-center text-md-end mb-15">
                        <a class="aq-btn-text aq-btn-underline" href="{{ url('/our-menu') }}">View all products</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="aq-product-slide-wrap p-relative">

            <div class="swiper aq-product-active">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <div class="aq-product-badge">
                                    <span class="clr-sale"></span>
                                </div>

                                <a href="#">
                                    <img src="{{ asset('assets/img/product/Vegetarian Lasagna.jpg') }}"
                                        class="img-fluid"
                                        alt="">
                                </a>
                            </div>
                            <div class="aq-product-content forspacing">



                                <!-- Price -->
                                <div class="meal-price">
                                    $13.50
                                </div>

                                <!-- Product Name -->
                                <h4 class="aq-product-title text-start">
                                    <a href="">Vegetarian Lasagna</a>
                                </h4>




                            </div>
                        </div>
                    </div>



                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <div class="aq-product-badge">
                                    <span class="clr-sale"></span>
                                </div>

                                <a href="">
                                    <img src="{{ asset('assets/img/product/Roast Pumpkin & Feta Breakfast Frittata.jpg') }}"
                                        class="img-fluid"
                                        alt="Roast Pumpkin & Feta Breakfast Frittata">
                                </a>
                            </div>

                            <div class="aq-product-content forspacing">

                                <div class="meal-price">
                                    $9.00
                                </div>

                                <!-- Product Name -->
                                <h4 class="aq-product-title text-start">
                                    <a href="">Roast Pumpkin & Feta Breakfast Frittata</a>
                                </h4>




                            </div>
                        </div>
                    </div>



                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <div class="aq-product-badge">
                                    <span class="clr-sale"></span>
                                </div>

                                <a href="">
                                    <img src="{{ asset('assets/img/product/Vegan Wild Mushroom Shepherds Pie.jpg') }}"
                                        class="img-fluid"
                                        alt="Vegan Wild Mushroom Shepherds Pie">
                                </a>
                            </div>
                            <div class="aq-product-content forspacing">

                                <div class="meal-price">
                                    $13.50
                                </div>

                                <!-- Product Name -->
                                <h4 class="aq-product-title text-start">
                                    <a href="">Vegan Wild Mushroom Shepherds Pie</a>
                                </h4>
                                <!-- <a href="#" class="sliderbtn">
                                            Buy now
                                        </a> -->



                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <div class="aq-product-badge">
                                    <span class="clr-hot"></span>
                                </div>

                                <a href="">
                                    <img src="{{ asset('assets/img/product/Vegan West Cauliflower & Potato Indian Curry.jpg') }}"
                                        class="img-fluid"
                                        alt="Vegan West Cauliflower & Potato Indian Curry">
                                </a>
                            </div>
                            <div class="aq-product-content forspacing">

                                <div class="meal-price">
                                    $13.50
                                </div>

                                <!-- Product Name -->
                                <h4 class="aq-product-title text-start">
                                    <a href="">Vegan West Cauliflower &Potato Indian Curry</a>
                                </h4>
                                <!-- <a href="#" class="sliderbtn">
                                            Buy now
                                        </a> -->



                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- saller area end -->



<section class="meal-category-section  sectionspacing">
    <div class="container">

        <div class="row g-4">

            <!-- Card -->
            <div class="col-lg-6">
                <div class="meal-category-card">

                    <div class="meal-category-img">
                        <img src="{{ asset('assets/img/indexpage/gallary1.png') }}"
                            class="img-fluid"
                            alt="">
                    </div>

                    <div class="meal-category-content">
                        <h2>Breakfast & Snacks</h2>
                        <p>Think, feel & perform better</p>
                    </div>

                </div>
            </div>

            <!-- Card -->
            <div class="col-lg-6">
                <div class="meal-category-card">

                    <div class="meal-category-img">
                        <img src="{{ asset('assets/img/indexpage/gallary2.png') }}"
                            class="img-fluid"
                            alt="">
                    </div>

                    <div class="meal-category-content">
                        <h2>Family Meals</h2>
                        <p>Make life easier</p>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>


<div class="col-12 text-center sectionspacing">
    <a href="{{ url('/our-menu') }}" rel="noopener noreferrer">
        <img src="{{ asset('assets/img/indexpage/achive.png') }}"
            alt="How It Works">
    </a>
</div>
<!-- ==============================slider========================= -->

<div class="container sectionspacing">
    <div class="aqf-collection-top mb-40">
        <div class="row align-items-end">
            <div class="col-md-6">
                <div class="aqf-collection-title-box text-center text-md-start mb-15">
                    <h4 class="aq-section-title ff-satoshi-med fs-38 mb-0">Seeing New</h4>
                </div>
            </div>
            <div class="col-md-6">
                <div class="aqf-collection-btn text-center text-md-end mb-15">
                    <a class="aq-btn-text aq-btn-underline" href="{{ url('/our-menu') }}">View all products</a>
                </div>
            </div>
        </div>
    </div>

    <div class="aqf-categories-area pt-30 pb-30">
        <div class="container ">
            <div class="row">
                <div class="col-xl-12">

                    <!-- <div class="swiper aqf-categories-desktop d-xxl-block d-none">
                                <div class="swiper-wrapper">

                                    <div class="swiper-slide">
                                        <div class="aqf-categories-item text-center">
                                            <a href="#">
                                                <div class="aqf-categories-img">
                                                    <img src="assets/img/slider/slider1.png" alt="">
                                                </div>
                                                <span>Inferno Chilli Pepper Prawns </span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="aqf-categories-item text-center">
                                            <a href="#">
                                                <div class="aqf-categories-img">
                                                    <img src="assets/img/slider/slier2.png" alt="">
                                                </div>
                                                <span>Southwest Taco Chicken Harvest Bowl
                                                </span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="aqf-categories-item text-center">
                                            <a href="product-all-categories.html">
                                                <div class="aqf-categories-img">
                                                    <img src="assets/img/slider/slider3.png" alt="">
                                                </div>
                                                <span>Smoky Steak & Cauliflower with Roasted Capsicum Sauce
                                                </span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="aqf-categories-item text-center">
                                            <a href="#">
                                                <div class="aqf-categories-img">
                                                    <img src="assets/img/slider/Figure → Breakfast & Snacks.png" alt="">
                                                </div>
                                                <span>Italian Pesto Basil Chicken Spaghetti


                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="aqf-categories-item text-center">
                                            <a href="#">
                                                <div class="aqf-categories-img">
                                                    <img src="assets/img/slider/Figure → Breakfast & Snacks.png" alt="">
                                                </div>
                                                <span>Fiesta Chicken Fajita with Crispy Potatoes

                                                </span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="aqf-categories-item text-center">
                                            <a href="#">
                                                <div class="aqf-categories-img">
                                                    <img src="assets/img/slider/Figure → Gluten Free Meal Delivery.png" alt="">
                                                </div>
                                                <span>Teriyaki Prime Beef Bowl
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="aqf-categories-item text-center">
                                            <a href="#">

                                                <div class="aqf-categories-img">

                                                    <img src="assets/img/slider/Figure → High Protein Meals.png" alt="">
                                                </div>
                                                <span>Black Pepper Beef & Garlic Bok Choy

                                                </span>
                                            </a>
                                        </div>
                                    </div>



                                </div>
                            </div> -->


                    <div class="swiper aqf-categories-active">
                        <div class="swiper-wrapper">

                            <div class="swiper-slide">
                                <div class="aqf-categories-item text-center">
                                    <a href="{{ url('/product-detail') }}">
                                        <div class="aqf-categories-img">
                                            <img src="{{ asset('assets/img/product/meal1.jpg') }}" alt="">
                                        </div>
                                        <span>Inferno Chilli Pepper Prawns </span>
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="aqf-categories-item text-center">
                                    <a href="{{ url('/product-detail') }}">
                                        <div class="aqf-categories-img">
                                            <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                                        </div>
                                        <span>Southwest Taco Chicken Harvest Bowl
                                        </span>
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="aqf-categories-item text-center">
                                    <a href="{{ url('/product-detail') }}">
                                        <div class="aqf-categories-img">
                                            <img src="{{ asset('assets/img/product/meal3.jpg') }}" alt="">
                                        </div>
                                        <span>Smoky Steak & Cauliflower with Roasted Capsicum Sauce
                                        </span>
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="aqf-categories-item text-center">
                                    <a href="{{ url('/product-detail') }}">
                                        <div class="aqf-categories-img">
                                            <img src="{{ asset('assets/img/product/meal4.jpg') }}" alt="">
                                        </div>
                                        <span>Italian Pesto Basil Chicken Spaghetti


                                        </span>
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="aqf-categories-item text-center">
                                    <a href="{{ url('/product-detail') }}">
                                        <div class="aqf-categories-img">
                                            <img src="{{ asset('assets/img/product/meal1.jpg') }}" alt="">
                                        </div>
                                        <span>Fiesta Chicken Fajita with Crispy Potatoes

                                        </span>
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="aqf-categories-item text-center">
                                    <a href="{{ url('/product-detail') }}">
                                        <div class="aqf-categories-img">
                                            <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                                        </div>
                                        <span>Teriyaki Prime Beef Bowl
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="aqf-categories-item text-center">
                                    <a href="{{ url('/product-detail') }}">

                                        <div class="aqf-categories-img">
                                            <img src="{{ asset('assets/img/product/meal3.jpg') }}" alt="">
                                        </div>
                                        <span>Black Pepper Beef & Garlic Bok Choy

                                        </span>
                                    </a>
                                </div>
                            </div>



                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="subscribe-popup d-flex justify-content-center align-items-center">
    <div class="aq-card-modal-style-overlay">
        <div class="aq-card-modal-style-box">
            <button class="aq-card-modal-style-close close">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M1 1L13 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <div class="aq-card-modal-style-wrapper">
                <div class="aq-card-modal-style-content">
                    <!-- <span class="aq-card-modal-style-subtitle">SUBSCRIBE TO OUR NEWSLETTER!</span> -->
                    <h2 class="aq-card-modal-style-title">
                        Not sure which meal plan </br>
                        suits you best?
                    </h2>
                    <p>Request a call back from
                        our expert nutritionist and get all
                        your doubts clarified for FREE!</p>



                    <form class="aq-card-modal-style-form">
                        <input type="email" placeholder="Email Address" required>
                        <button class="aq-btn-black w-100 radius-8" type="submit">SUBSCRIBE</button>
                    </form>


                </div>
                <div class="aq-card-modal-style-image  d-lg-block">
                    <img src="{{ asset('assets/img/banners/model1.png') }}" alt="Join our newsletter">
                </div>
            </div>
        </div>
    </div>
</div>


<div class="toast-container position-fixed  end-0 p-3" style="bottom: 50px; z-index:9999;">

    <div id="mealToast" class="toast border-0 shadow" role="alert" data-bs-autohide="false">

        <div class="toast-body p-4">



            <div class="popup-wrapper">

                <div class="popup-icon mb-3">
                    <img src="{{ asset('assets/img/product/Asian Stir Fried Rice.jpg') }}"
                        alt=""
                        width="90">
                </div>

                <div class="popup-content">

                    <div class="d-flex justify-content-between align-items-start mb-3">

                        <h6 class="mb-0">
                            Freshly Prepared Meals,<br>
                            Delivered Daily
                        </h6>

                        <a href="#">Manage preferences</a>

                    </div>

                    <p>
                        Fuel your day with chef-crafted meals made from fresh,
                        high-quality ingredients. Every dish is prepared daily to
                        deliver the perfect balance of nutrition, taste and
                        convenience.
                    </p>

                    <p class="mb-4">
                        Choose your goals, enjoy healthy eating, and let Muscle
                        Chow take care of the rest.
                    </p>

                    <div class="d-flex gap-3">

                        <button class="btn allow-btn flex-fill">
                            Allow all
                        </button>

                        <button class="btn deny-btn flex-fill"
                            data-bs-dismiss="toast">
                            Deny
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- <div class="modal fade" id="mealPopup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered popup-dialog">
        <div class="modal-content meal-popup">

            <button type="button"
                class="btn-close popup-close"
                data-bs-dismiss="modal"></button>

            <div class="modal-body">

                <div class="popup-wrapper">

                    <div class="popup-icon">
                        <img src="{{ asset('assets/img/product/Asian Stir Fried Rice.jpg') }}" alt="">
                    </div>

                    <div class="popup-content mt-3">

                        <div class="popup-header">
                            <h5>
                                Freshly Prepared Meals,<br>
                                Delivered Daily
                            </h5>

                            <a href="#">Manage preferences</a>
                        </div>

                        <p>
                            Fuel your day with chef-crafted meals made from fresh,
                            high-quality ingredients.
                            Every dish is prepared daily to deliver the perfect
                            balance of nutrition, taste and convenience.
                        </p>

                        <p class="popup-note">
                            Choose your goals, enjoy healthy eating,
                            and let Muscle Chow take care of the rest.
                        </p>

                        <div class="popup-btns">
                            <button class="btn allow-btn">
                                Allow all
                            </button>


                            <button class="btn deny-btn"
                                data-bs-dismiss="modal">
                                Deny
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div> -->



<script>
    document.addEventListener("DOMContentLoaded", function() {

        const toastEl = document.getElementById('mealToast');

        const toast = new bootstrap.Toast(toastEl, {
            autohide: false
        });

        toast.show();

    });
</script>



@endsection