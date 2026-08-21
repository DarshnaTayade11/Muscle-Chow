@extends('includes.app')

@section('content')


<section class="meal-plan-banner d-flex align-items-center justify-content-center">
    <div class="container text-center">
        <h1 class="banner-title">BUILD YOUR OWN - 12 MEAL PLAN</h1>

        <p class="banner-category">
            CATEGORIES:
            <span>BUILD YOUR OWN MEAL</span>,
            <span>MEAL PLANS</span>,
            <span>PRODUCTS</span>
        </p>
    </div>

    <div class="banner-wave">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path fill="#ffffff"
                d="M0,64L80,74.7C160,85,320,107,480,101.3C640,96,800,64,960,58.7C1120,53,1280,75,1360,85.3L1440,96L1440,120L0,120Z">
            </path>
        </svg>
    </div>
</section>



<section class="bb-meal-section sectionspacing">
    <div class="container">
        <div class="row g-4">

            <!-- Left Sidebar -->
            <div class="col-lg-4 col-md-4">
                <div class="bb-plan-box">

                    <div class="bb-plan-heading-row">
                        <h2 class="bb-plan-heading">Your Plan</h2>
                        <span class="bb-plan-count">5/12</span>
                    </div>

                    <div class="bb-plan-slots">

                        @for ($i = 1; $i <= 12; $i++)
                            <div class="bb-plan-slot">

                            <svg
                                width="35"
                                height="28"
                                viewBox="0 0 35 28"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M1 14L5.125 9.66667L13.375 18.3333L29.875 1L34 5.33333L13.375 27L1 14Z"
                                    stroke="#316828"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                    </div>
                    @endfor

                </div>

                <div class="bb-plan-divider"></div>

                <div class="bb-selected-list">

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">1.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">2.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">3.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">4.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">5.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">6.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">7.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">8.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">9.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">10.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                    <div class="bb-selected-item">
                        <p class="bb-selected-name">11.CH</p>
                        <span class="bb-selected-price">$13.00</span>
                    </div>

                </div>

                <div class="bb-plan-divider bb-total-divider"></div>

                <div class="bb-total-row">
                    <h3 class="bb-total-label">Total</h3>
                    <span class="bb-total-price">$13.00</span>
                </div>

                <!-- <button type="button" class="bb-review-btn">
                    Review and purchase &gt;
                </button> -->
                <a href="{{ route('review-12-meal-plan') }}" class="bb-review-btn">
                    Review and Purchase &gt;
                </a>


            </div>
        </div>



        <!-- RIGHT SIDE COMPLETE CONTENT -->
        <div class="col-lg-8  col-md-8 ">
            <!-- <div class="bb-products-grid"> -->
            <div class="bb-meal-main-content">
                <div class="row">

                    <!-- Top Section -->
                    <div class="col-lg-6">
                        <div class="bb-meal-detail-image-box">

                            <img
                                src="{{ asset('assets/img/frame-img/1.jpg') }}"
                                alt="Falafel meal"
                                class="bb-meal-detail-image">

                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="bb-meal-detail-selection">

                            <h1 class="bb-meal-detail-title">
                                1 MEAL 1
                            </h1>

                            <p class="bb-meal-detail-selection-label">
                                Your Selection:
                            </p>

                            <p class="bb-meal-detail-selection-name">
                                Falafel
                            </p>

                            <button
                                type="button"
                                class="bb-meal-detail-clear">
                                <i class="bi bi-arrow-counterclockwise"></i>

                                <span>
                                    Clear Selection
                                </span>
                            </button>

                        </div>
                    </div>

                    <!-- Full Width Paragraph -->
                    <div class="col-12 mt-4">
                        <div class="bb-meal-detail-description">
                            <p>
                                150G FALAFEL, 150G ROASTED POTATO AND 80G SEASONAL
                                SALADS
                                <br>

                                EXPERIENCE A VIBRANT AND SATISFYING MEAL WITH OUR
                                DELICIOUS FALAFEL SERVED ALONGSIDE CRISPY ROASTED
                                POTATOES AND A REFRESHING GREEN SALAD. THIS DISH IS
                                A CELEBRATION OF FLAVORS AND TEXTURES, PERFECT FOR
                                A WHOLESOME LUNCH OR DINNER.
                                <br>

                                THE FALAFEL IS MADE FROM GROUND CHICKPEAS, HERBS,
                                AND SPICES, EXPERTLY BLENDED AND FRIED TO GOLDEN
                                PERFECTION. EACH BITE OFFERS A DELIGHTFUL CRUNCH
                                ON THE OUTSIDE WHILE REMAINING TENDER AND FLAVORFUL
                                ON THE INSIDE. THESE PLANT-BASED PATTIES ARE NOT
                                ONLY RICH IN PROTEIN BUT ALSO PACKED WITH NUTRIENTS,
                                MAKING THEM A FANTASTIC CHOICE FOR VEGETARIANS AND
                                ANYONE LOOKING TO ENJOY A HEALTHY MEAL.
                                <br>

                                ACCOMPANYING THE FALAFEL ARE ROASTED POTATOES,
                                SEASONED WITH AROMATIC HERBS AND SPICES, AND BAKED
                                UNTIL CRISPY. THEIR GOLDEN EXTERIOR AND FLUFFY
                                INTERIOR PROVIDE A COMFORTING CONTRAST TO THE
                                FALAFEL, CREATING A SATISFYING BALANCE ON YOUR
                                PLATE.
                                <br>

                                COMPLETING THE DISH IS A SEASONAL SALAD, FEATURING
                                A MIX OF FRESH, CRISP GREENS SUCH AS LETTUCE,
                                SPINACH, AND CABBAGE, TOSSED WITH VIBRANT
                                VEGETABLES LIKE CUCUMBERS, TOMATOES, AND BELL
                                PEPPERS. DRIZZLED WITH A LIGHT HUMMUS, THIS SALAD
                                ADDS A REFRESHING CRUNCH AND A BURST OF COLOR,
                                ENHANCING THE OVERALL DINING EXPERIENCE.
                                <br>

                                TOGETHER, THIS MEAL IS NOT ONLY VISUALLY APPEALING
                                BUT ALSO NOURISHING AND FULL OF FLAVOR. PERFECT FOR
                                SHARING OR ENJOYING SOLO, THIS FALAFEL PLATTER WITH
                                ROASTED POTATOES AND GREEN SALAD IS A DELIGHTFUL
                                WAY TO INDULGE IN WHOLESOME, PLANT-BASED GOODNESS.
                                ENJOY EVERY BITE OF THIS COLORFUL AND NUTRITIOUS
                                FEAST!
                            </p>
                        </div>
                    </div>


                    <!-- PRODUCT CARDS -->
                    <div class="row g-4">
                        <div class="col-lg-6 col-md-6">
                            <article class="bb-product-card">

                                <div class="bb-product-image-box">

                                    <img
                                        src="{{ asset('assets/img/frame-img/1.jpg') }}"
                                        alt="Falafel meal"
                                        class="bb-product-image">

                                </div>

                                <div class="bb-product-content">

                                    <h3 class="bb-product-title">
                                        Falafel Meal
                                    </h3>

                                    <p class="bb-product-price">
                                        $13.00
                                    </p>

                                    <button
                                        type="button"
                                        class="bb-select-btn">
                                        Select
                                    </button>

                                </div>

                            </article>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <article class="bb-product-card">

                                <div class="bb-product-image-box">

                                    <img src="{{ asset('assets/img/frame-img/2.jpg') }}" class="bb-product-image">

                                </div>

                                <div class="bb-product-content">

                                    <h3 class="bb-product-title">
                                        Fresh Vegetable Bowl
                                    </h3>

                                    <p class="bb-product-price">
                                        $13.00
                                    </p>

                                    <button
                                        type="button"
                                        class="bb-select-btn">
                                        Select
                                    </button>

                                </div>

                            </article>
                        </div>
                        <div class="col-lg-6 col-md-6">


                            <article class="bb-product-card">

                                <div class="bb-product-image-box">

                                    <img
                                        src="{{ asset('assets/img/frame-img/2.jpg') }}"
                                        class="bb-product-image">

                                </div>

                                <div class="bb-product-content">

                                    <h3 class="bb-product-title">
                                        Healthy Grain Bowl
                                    </h3>

                                    <p class="bb-product-price">
                                        $13.00
                                    </p>

                                    <button
                                        type="button"
                                        class="bb-select-btn">
                                        Select
                                    </button>

                                </div>

                            </article>

                        </div>
                        <div class="col-lg-6 col-md-6">

                            <article class="bb-product-card">

                                <div class="bb-product-image-box">

                                    <img
                                        src="{{ asset('assets/img/frame-img/2.jpg') }}"
                                        class="bb-product-image">
                                </div>

                                <div class="bb-product-content">

                                    <h3 class="bb-product-title">
                                        Green Salad Bowl
                                    </h3>

                                    <p class="bb-product-price">
                                        $13.00
                                    </p>

                                    <button
                                        type="button"
                                        class="bb-select-btn">
                                        Select
                                    </button>

                                </div>

                            </article>
                        </div>
                        <div class="col-lg-6 col-md-6">

                            <article class="bb-product-card">

                                <div class="bb-product-image-box">

                                    <img
                                        src="{{ asset('assets/img/frame-img/1.jpg') }}"
                                        alt="Falafel meal"
                                        class="bb-product-image">

                                </div>

                                <div class="bb-product-content">

                                    <h3 class="bb-product-title">
                                        Falafel Meal
                                    </h3>

                                    <p class="bb-product-price">
                                        $13.00
                                    </p>

                                    <button
                                        type="button"
                                        class="bb-select-btn">
                                        Select
                                    </button>

                                </div>

                            </article>
                        </div>
                        <div class="col-lg-6 col-md-6">


                            <article class="bb-product-card">

                                <div class="bb-product-image-box">

                                    <img
                                        src="{{ asset('assets/img/frame-img/2.jpg') }}"
                                        alt="Chicken Rice Bowl"
                                        class="bb-product-image">

                                </div>

                                <div class="bb-product-content">

                                    <h3 class="bb-product-title">
                                        Fresh Vegetable Bowl
                                    </h3>

                                    <p class="bb-product-price">
                                        $13.00
                                    </p>

                                    <button
                                        type="button"
                                        class="bb-select-btn">
                                        Select
                                    </button>

                                </div>

                            </article>

                        </div>
                        <div class="col-lg-6 col-md-6">

                            <article class="bb-product-card">

                                <div class="bb-product-image-box">

                                    <img
                                        src="{{ asset('assets/img/frame-img/2.jpg') }}"
                                        alt="Healthy Grain Bowl"
                                        class="bb-product-image">

                                </div>

                                <div class="bb-product-content">

                                    <h3 class="bb-product-title">
                                        Healthy Grain Bowl
                                    </h3>

                                    <p class="bb-product-price">
                                        $13.00
                                    </p>

                                    <button
                                        type="button"
                                        class="bb-select-btn">
                                        Select
                                    </button>

                                </div>

                            </article>

                        </div>
                        <div class="col-lg-6 col-md-6">

                            <article class="bb-product-card">

                                <div class="bb-product-image-box">
                                    <img
                                        src="{{ asset('assets/img/frame-img/2.jpg') }}"
                                        alt="Chicken Rice Bowl"
                                        class="bb-product-image">

                                </div>

                                <div class="bb-product-content">

                                    <h3 class="bb-product-title">
                                        Green Salad Bowl
                                    </h3>

                                    <p class="bb-product-price">
                                        $13.00
                                    </p>

                                    <button
                                        type="button"
                                        class="bb-select-btn">
                                        Select
                                    </button>

                                </div>

                            </article>
                        </div>

                    </div>

                </div>

            </div>

        </div>

</section>

@endsection