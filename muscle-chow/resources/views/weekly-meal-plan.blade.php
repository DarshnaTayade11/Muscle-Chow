@extends('includes.app')
@section('content')

<section class="aq-meal-banner sectionspacing "
    style="background: url('{{ asset('assets/img/banners/weekly-meal-plan.png') }}') center center / cover no-repeat;">
    <div class="aq-meal-banner-overlay"></div>

    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-7">

                <span class="aq-meal-banner-subtitle">
                    WEEKLY DELIVERY • FRESH & FROZEN
                </span>

                <h2 class="aq-meal-banner-title">
                    Weekly Meal Plans
                    <span>Built for You</span>
                </h2>

                <p class="aq-meal-banner-text">
                    Chef-prepared meals delivered to your door.
                    Choose your schedule, portion size,
                    and dietary preferences.
                </p>

            </div>
        </div>
    </div>

</section>





 



<div class="container sectionspacing">
         <div class="meal-section-head">
    <h2 class="meal-section-title">1 Meal Per Day</h2>
    <div class="meal-head-line"></div>
    <div class="meal-day-options">
        5 · 6 · 7 Day Options
    </div>
</div>
    <div class="row g-4">

        <!-- Product -->
    

      
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                                <img src="{{ url('assets/img/product/meal per day(1).png') }}" alt="">




                    <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">5 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">5 MEALS</span>
                    </div>


                </div>

                <div class="product-content">



                    <h4>5 Day Plan</h4>

                    <p>
                        1 Meal Per Day · Total 5 Meals
                    </p>



                    <div class="price-row">

                        <h3>$64.99 – $94.99</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="aq-select-options-btn w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            SELECT OPTIONS
                        </button>
                    </div>


                </div>

            </div>

        </div>

        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                    <img src="{{ url('assets/img/product/wmeal2.png') }}" alt="">




                    <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">6 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">6 MEALS</span>
                    </div>


                </div>

                <div class="product-content">



                    <h4>6 Day Plan</h4>

                    <p>
                        1 Meal Per Day · Total 6 Meals
                    </p>



                    <div class="price-row">

                        <h3>$72.99 – $104.99</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="aq-select-options-btn w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            SELECT OPTIONS
                        </button>
                    </div>


                </div>

            </div>

        </div>


        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                    <img src="{{ url('assets/img/product/wmeal3.png') }}" alt="">




                    <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">7 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">7 MEALS</span>
                    </div>


                </div>

                <div class="product-content">



                    <h4>7 Day Plan</h4>

                    <p>
                        1 Meal Per Day · Total 7 Meals
                    </p>



                    <div class="price-row">

                        <h3>$84.99 – $124.99</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="aq-select-options-btn w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            SELECT OPTIONS
                        </button>
                    </div>


                </div>

            </div>

        </div>


        <div class="meal-section-head">
    <h2 class="meal-section-title">2 Meal Per Day</h2>
    <div class="meal-head-line"></div>
    <div class="meal-day-options">
        5 · 6 · 7 Day Options
    </div>
</div>

        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                    <img src="{{ url('assets/img/product/2 meals per day(1).png') }}" alt="">




                    <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">5 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">5 MEALS</span>
                    </div>


                </div>

                <div class="product-content">



                    <h4>5 Day Plan</h4>

                    <p>
                        1 Meal Per Day · Total 5 Meals
                    </p>



                    <div class="price-row">

                        <h3>$64.99 – $94.99</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="aq-select-options-btn w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            SELECT OPTIONS
                        </button>
                    </div>


                </div>

            </div>

        </div>

        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                    <img src="{{ url('assets/img/product/wmeal3.png') }}" alt="">




                    <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">6 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">6 MEALS</span>
                    </div>


                </div>

                <div class="product-content">



                    <h4>6 Day Plan</h4>

                    <p>
                        1 Meal Per Day · Total 6 Meals
                    </p>



                    <div class="price-row">

                        <h3>$72.99 – $104.99</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="aq-select-options-btn w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            SELECT OPTIONS
                        </button>
                    </div>


                </div>

            </div>

        </div>


        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                    <img src="{{ url('assets/img/product/wmeal5.png') }}" alt="">




                    <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">7 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">7 MEALS</span>
                    </div>


                </div>

                <div class="product-content">



                    <h4>7 Day Plan</h4>

                    <p>
                        1 Meal Per Day · Total 7 Meals
                    </p>



                    <div class="price-row">

                        <h3>$84.99 – $124.99</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="aq-select-options-btn w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            SELECT OPTIONS
                        </button>
                    </div>


                </div>

            </div>




        </div>
      



<div class="meal-section-head">
    <h2 class="meal-section-title">3 Meal Per Day</h2>
    <div class="meal-head-line"></div>
    <div class="meal-day-options">
        5 · 6 · 7 Day Options
    </div>
</div>

        
        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                    <img src="{{ url('assets/img/product/wmeal7.png') }}" alt="">


   <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">6 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">6 MEALS</span>
                    </div>

                </div>


                <div class="product-content">



                    <h4>Free Range Chicken Breast</h4>

                    <p>
                        With Brown Rice and Mixed Vegetables
                    </p>



                    <div class="price-row">

                        <h3>$67.00</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="cart-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            + Add to Cart
                        </button>
                    </div>


                </div>

            </div>

        </div>
        
        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                    <img src="{{ url('assets/img/product/free range chicken breast.png') }}" alt="">
   <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">6 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">6 MEALS</span>
                    </div>



                </div>


                <div class="product-content">



                    <h4>Free Range Chicken Breast</h4>

                    <p>
                        With Brown Rice and Mixed Vegetables
                    </p>



                    <div class="price-row">

                        <h3>$67.00</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="cart-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            + Add to Cart
                        </button>
                    </div>


                </div>

            </div>

        </div>
        
        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                    <img src="{{ url('assets/img/product/wmeal6.png') }}" alt="">
   <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">6 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">6 MEALS</span>
                    </div>



                </div>


                <div class="product-content">



                    <h4>Free Range Chicken Breast</h4>

                    <p>
                        With Brown Rice and Mixed Vegetables
                    </p>



                    <div class="price-row">

                        <h3>$67.00</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="cart-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            + Add to Cart
                        </button>
                    </div>


                </div>

            </div>

        </div>
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                                       <img src="{{ url('assets/img/product/new frozen 5 meal plan.png') }}" alt="">


                    <!-- Rating -->
                    <div class="badge1"
                        <div class="aq-plan-badges">
                        <span class="aq-plan-badge aq-plan-day">5 DAY</span>
                        <span class="aq-plan-badge aq-plan-meals">5 MEALS</span>
                    </div>
                    <span class="mc-heart-badge badegcolor">NEW</span>

                </div>

                <div class="product-content">



                    <h4>New Frozen 5 Meal Plan</h4>

                    <p>
                        5 Frozen Meals Ready to Heat & Eat
                    </p>



                    <div class="price-row">

                        <h3>$67.00</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="cart-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            + Add to Cart
                        </button>
                    </div>


                </div>

            </div>

        </div>

        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                                        <img src="{{ url('assets/img/product/free range chicken breast.png') }}" alt="">





                </div>


                <div class="product-content">



                    <h4>Free Range Chicken Breast</h4>

                    <p>
                        With Brown Rice and Mixed Vegetables
                    </p>



                    <div class="price-row">

                        <h3>$67.00</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="cart-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            + Add to Cart
                        </button>
                    </div>


                </div>

            </div>

        </div>


        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">

            <div class="product-card product-card1">
                <div class="product-image">

                                                        <img src="{{ url('assets/img/product/premium meals pack.png') }}" alt="">







                    <span class="mc-heart-badge badegcolor1">PREMIUM</span>
                </div>

                <div class="product-content">



                    <h4>Premium Meals Pack</h4>

                    <p>
                        5 Pack of Frozen Premium Meals
                    </p>



                    <div class="price-row">

                        <h3>$67.00</h3>



                    </div>

                    <div class="button-group">
                        <button
                            type="button"
                            class="aq-select-options-btn w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            SELECT OPTIONS
                        </button>
                    </div>


                </div>

            </div>

        </div>


    </div>
</div>

</div>

@endsection