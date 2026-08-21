@extends('includes.app')
@section('content')
<section class="meal-builder">
    <div class="container">

        <div class="meal-wrapper">

            <div class="meal-content">

                <h2>
                    Build Your Own
                    <span>Healthy Meal</span>
                </h2>

                <p>
                    Create your perfect combination of protein, carbs,
                    and vegetables prepared fresh every day by our expert chefs.
                </p>

                <div class="meal-btns">
                    <a href="{{ url('/build-meal#build-your-own-meal') }}" class="btn btn-success px-4 py-2 rounded-pill btn-start work-btn">
                        Start Building
                        <i class="bi bi-arrow-right"></i>

                    </a>


                    <a href="{{ url('/how-it-work') }}" class="work-link">
                        How It Works
                    </a>

                </div>

            </div>

            <div class="meal-image">
                <img src="{{ url('assets/img/banners/build-meal.png') }}" alt="Healthy Meal">
            </div>

        </div>

    </div>

    <!-- Bottom Wave -->
    <div class="meal-wave">

        <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
            <path fill="#ffffff"
                d="M0,110
                C180,155 380,160 600,120
                C820,80 980,55 1180,70
                C1310,82 1385,105 1440,120
                L1440,160
                L0,160
                Z">
            </path>
        </svg>

    </div>

</section>







<section class="build-meal  sectionspacing" id="build-your-own-meal">
    <div class="container">

        <!-- Heading -->
        <div class="row mb-5">
            <div class="col-12">
                <span class="section-subtitle">OUR MENU</span>
                <h2 class="section-title1">Build Your Own Meal</h2>
                <p class="section-text">Showing 8 of 8 products</p>
            </div>
        </div>

        <div class="row">

            <!-- ================= Sidebar ================= -->
            <div class="col-xl-3 col-lg-4 mb-4">

                <div class="sticky-sidebar">

                    <div class="filter-sidebar">

                        <div class="filter-header">
                            <h5>
                                <img src="{{ url('assets/img/icons/filter.svg') }}" alt="Filter">
                                &nbsp;Filters
                            </h5> <a href="#">Reset All</a>
                        </div>

                        <!-- Sort -->
                        <div class="filter-item">
                            <div class="col">
                                <div class="aq-product-filter-select-wrap p-relative mb-30">
                                    <label>Sort By</label>
                                    <div class="py-3 aq-product-filter-select">


                                    </div>
                                    <div class="aq-product-filter-select-content">
                                        <!-- <h4 class="aq-product-filter-select-title">Sizes</h4> -->
                                        <div class="aq-product-sidebar-widget-checkbox">
                                            <ul class="filter-items filter-checkbox">
                                                <li class="filter-item checkbox">
                                                    <input id="s" type="checkbox">
                                                    <label for="s">Veg</label>
                                                </li>
                                                <li class="filter-item checkbox">
                                                    <input id="m" type="checkbox">
                                                    <label for="m">Non Veg</label>
                                                </li>


                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="mc-price-filter">

                            <div class="mc-price-header d-flex justify-content-between align-items-center">
                                <p class="mc-price-title">Price Range</p>

                                <span class="mc-price-value" id="mcPriceValue">
                                    $15 - $300
                                </span>
                            </div>

                            <div class="mc-range-box">

                                <div class="mc-range-track"></div>

                                <div
                                    class="mc-range-progress"
                                    id="mcRangeProgress"></div>

                                <input
                                    type="range"
                                    class="mc-range-input mc-range-min"
                                    id="mcMinRange"
                                    min="15"
                                    max="300"
                                    value="30"
                                    step="1">

                                <input
                                    type="range"
                                    class="mc-range-input mc-range-max"
                                    id="mcMaxRange"
                                    min="15"
                                    max="300"
                                    value="200"
                                    step="1">

                            </div>

                            <div class="mc-price-limits d-flex justify-content-between">
                                <span>$15</span>
                                <span>$300</span>
                            </div>

                        </div>



                        <div class="filter-item">
                            <label>Min Protein</label>

                            <div class="chips">
                                <input type="radio" name="protein" id="p30" checked>
                                <label for="p30">30g+</label>

                                <input type="radio" name="protein" id="p35">
                                <label for="p35">35g+</label>

                                <input type="radio" name="protein" id="p40">
                                <label for="p40">40g+</label>

                                <input type="radio" name="protein" id="p45">
                                <label for="p45">45g+</label>
                            </div>
                        </div>

                        <!-- Calories -->
                        <div class="filter-item">
                            <label>Calories</label>

                            <div class="chips">
                                <input type="radio" name="calories" id="cal-any" checked>
                                <label for="cal-any">Any</label>

                                <input type="radio" name="calories" id="cal-400">
                                <label for="cal-400">&lt;400</label>

                                <input type="radio" name="calories" id="cal-500">
                                <label for="cal-500">400-500</label>

                                <input type="radio" name="calories" id="cal-500plus">
                                <label for="cal-500plus">500+</label>
                            </div>
                        </div>

                        <!-- Meal Type -->
                        <div class="filter-item">
                            <label>Meal Type</label>

                            <ul class="meal-type">

                                <li>
                                    <input type="radio" name="meal_type" id="high" checked>
                                    <label for="high">
                                        High Protein
                                        <span></span>
                                    </label>
                                </li>

                                <li>
                                    <input type="radio" name="meal_type" id="low">
                                    <label for="low">
                                        Low Carb
                                        <span></span>
                                    </label>
                                </li>

                                <li>
                                    <input type="radio" name="meal_type" id="keto">
                                    <label for="keto">
                                        Keto
                                        <span></span>
                                    </label>
                                </li>

                                <li>
                                    <input type="radio" name="meal_type" id="veg">
                                    <label for="veg">
                                        Vegetarian
                                        <span></span>
                                    </label>
                                </li>

                                <li>
                                    <input type="radio" name="meal_type" id="gluten">
                                    <label for="gluten">
                                        Gluten Free
                                        <span></span>
                                    </label>
                                </li>

                                <li>
                                    <input type="radio" name="meal_type" id="dairy">
                                    <label for="dairy">
                                        Dairy Free
                                        <span></span>
                                    </label>
                                </li>

                            </ul>
                        </div>

                        <button type="button" class="btn btn w-100 apply-btn">
                            Apply Filters
                        </button>
                    </div>
                </div>

            </div>

            <!-- ================= Products ================= -->
            <div class="col-xl-9 col-lg-8">

                <div class="row g-4">

                    <!-- Product -->
                    <div class="col-xl-6 col-md-6">

                        <div class="product-card">
                            <div class="product-image">
                                <a href="{{ url('/customize-meal-details') }}">

                                    <img src="{{ url('assets/img/product/build-meal1.jpg') }}" alt="">
                                </a>
                                <span class="badge-tag">High Protein</span>

                                <!-- Rating -->
                                <div class="rating">
                                    <span class="stars">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </span>
                                    <span class="rating-text">4.8 <span>(215)</span></span>
                                </div>

                            </div>

                            <div class="product-content">


                                <a href="{{ url('/customize-meal-details') }}">
                                    <h4>Free Range Chicken Breast</h4>
                                </a>
                                <p>
                                    Gluten Free · Dairy Free · Customisable
                                </p>

                                <div class="nutrition">
                                    <span>🔥 420 cal</span>
                                    <span>💪 42g prot</span>
                                    <span>🌾 28g carbs</span>
                                    <span>🫒 12g fat</span>
                                </div>

                                <div class="price-row">

                                    <h3>$19.95</h3>

                                    <span class="food-tag">
                                        Gluten Free
                                    </span>

                                </div>



                                <a href="{{ url('customize-meal-details') }}" class="btn custom-btn">
                                    + Customized
                                </a>

                            </div>

                        </div>

                    </div>

                    <div class="col-xl-6 col-md-6">

                        <div class="product-card">
                            <div class="product-image">
                                <a href="{{ url('/customize-meal-details') }}">

                                    <img src="{{ url('assets/img/product/build-meal1.jpg') }}" alt="">
                                </a>
                                <span class="badge-tag">High Protein</span>


                                <!-- Rating -->
                                <div class="rating">
                                    <span class="stars">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </span>
                                    <span class="rating-text">4.8 <span>(215)</span></span>
                                </div>

                            </div>

                            <div class="product-content">


                                <a href="{{ url('/customize-meal-details') }}">

                                    <h4>Free Range Chicken Breast</h4>
                                </a>
                                <p>
                                    Gluten Free · Dairy Free · Customisable
                                </p>

                                <div class="nutrition">
                                    <span>🔥 420 cal</span>
                                    <span>💪 42g prot</span>
                                    <span>🌾 28g carbs</span>
                                    <span>🫒 12g fat</span>
                                </div>

                                <div class="price-row">

                                    <h3>$19.95</h3>

                                    <span class="food-tag">
                                        Gluten Free
                                    </span>

                                </div>

                                <div class="button-group">

                                    <a href="{{ url('customize-meal-details') }}" class="btn custom-btn">
                                        + Customized
                                    </a>
                                </div>



                            </div>

                        </div>

                    </div>

                    <div class="col-xl-6 col-md-6">

                        <div class="product-card">
                            <div class="product-image">
                                <a href="{{ url('/customize-meal-details') }}">

                                    <img src="{{ url('assets/img/product/build-meal1.jpg') }}" alt="">
                                </a>
                                <span class="badge-tag">High Protein</span>



                                <!-- Rating -->
                                <div class="rating">
                                    <span class="stars">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </span>
                                    <span class="rating-text">4.8 <span>(215)</span></span>
                                </div>

                            </div>

                            <div class="product-content">


                                <a href="{{ url('/customize-meal-details') }}">

                                    <h4>Free Range Chicken Breast</h4>
                                </a>
                                <p>
                                    Gluten Free · Dairy Free · Customisable
                                </p>

                                <div class="nutrition">
                                    <span>🔥 420 cal</span>
                                    <span>💪 42g prot</span>
                                    <span>🌾 28g carbs</span>
                                    <span>🫒 12g fat</span>
                                </div>

                                <div class="price-row">

                                    <h3>$19.95</h3>

                                    <span class="food-tag">
                                        Gluten Free
                                    </span>

                                </div>

                                <div class="button-group">

                                    <a href="{{ url('customize-meal-details') }}" class="btn custom-btn">
                                        + Customized
                                    </a>



                                </div>



                            </div>

                        </div>
                    </div>

                    <div class="col-xl-6 col-md-6">

                        <div class="product-card">
                            <div class="product-image">
                                <a href="{{ url('/customize-meal-details') }}">
                                    <img src="{{ url('assets/img/product/build-meal1.jpg') }}" alt="">

                                    <span class="badge-tag">High Protein</span>


                                    <!-- Rating -->
                                    <div class="rating">
                                        <span class="stars">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </span>
                                        <span class="rating-text">4.8 <span>(215)</span></span>
                                    </div>

                            </div>

                            <div class="product-content">


                                <a href="{{ url('/customize-meal-details') }}">

                                    <h4>Free Range Chicken Breast</h4>
                                </a>
                                <p>
                                    Gluten Free · Dairy Free · Customisable
                                </p>

                                <div class="nutrition">
                                    <span>🔥 420 cal</span>
                                    <span>💪 42g prot</span>
                                    <span>🌾 28g carbs</span>
                                    <span>🫒 12g fat</span>
                                </div>

                                <div class="price-row">

                                    <h3>$19.95</h3>

                                    <span class="food-tag">
                                        Gluten Free
                                    </span>

                                </div>

                                <div class="button-group">
                                    <a href="{{ url('customize-meal-details') }}" class="btn custom-btn">
                                        + Customized
                                    </a>



                                </div>


                            </div>

                        </div>
                    </div>








                    <div class="col-xl-6 col-md-6">

                        <div class="product-card">
                            <div class="product-image">
                                <a href="{{ url('/select-12-meal-plan') }}">

                                    <img src="{{ url('assets/img/12meal-plan.png') }}" alt="">
                                </a>





                            </div>

                            <div class="product-content">

                                <a href="{{ url('/select-12-meal-plan') }}">


                                    <h4> Build Your Own – 12 Meal Plan</h4>


                                </a>



                                <div class="button-group">
                                    <a href="{{ url('select-12-meal-plan') }}" class="btn cart-btn">
                                        Select Option
                                    </a>



                                </div>



                            </div>

                        </div>
                    </div>




                    <div class="col-xl-6 col-md-6">

                        <div class="product-card">
                            <div class="product-image">
                                <a href="{{ url('/select-12-meal-plan') }}">
                                    <img src="{{ url('assets/img/12meal-plan.png') }}" alt="">



                            </div>

                            <div class="product-content">


                                <a href="{{ url('/select-12-meal-plan') }}">
                                    <h4> Build Your Own – 12 Meal Plan</h4>

                                </a>




                                <div class="button-group">
                                    <a href="{{ url('select-12-meal-plan') }}" class="btn cart-btn">
                                        Select Option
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
</section>


@endsection