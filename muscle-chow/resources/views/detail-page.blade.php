@extends('includes.app')
@section('content')


<section class="aa-seven-day-section">
    <div class="container-fluid aa-seven-day-container">
        <div class="row align-items-center aa-seven-day-row">

            <div class="col-lg-5">
                <div class="aa-seven-day-image-box">
                    <img
                        src="{{ asset('assets/img/product/meal per day(1).png') }}"
                        alt="Prepared Vegetables"
                        class="aa-seven-day-image">
                </div>
            </div>

            <div class="col-lg-7  ">
                <div class="aa-seven-day-content">

                    <h2 class="aa-seven-day-title">
                        1 Meal Per Day - Total 7 Meals
                    </h2>

                    <p class="aa-seven-day-price">
                        $84.99 - $124.99
                    </p>

                    <h3 class="aa-seven-day-meals-title">
                        Meals:
                    </h3>

                    <ul class="aa-seven-day-meals-list">
                        <li>Lemon Pepper Chicken &amp; Brown rice</li>
                        <li>Lemon Pepper Chicken &amp; Basmati Rice</li>
                        <li>Paprika Chicken &amp; Kumara</li>
                        <li>Chicken Mince &amp; Basmati Rice</li>
                        <li>Beef Rump Steak &amp; Potato</li>
                        <li>Beef Mince &amp; Pasta</li>
                        <li>Fish &amp; Brown Rice</li>
                    </ul>

                </div>
            </div>

        </div>
    </div>
</section>
<div class="container py-5">
    <div class="row align-items-center g-4">

        <div class="col-xl-7 col-lg-7 col-md-12">

            <div class="row align-items-center g-2 mb-3">
                <div class="col-sm-3">
                    <label for="mealSize" class="form-label mb-0">
                        Meal Sizes
                    </label>
                </div>

                <div class="col-sm-6">
                    <div class="col ms-xl-auto w-100 ">
                        <div class="aqf-bundle-select aq-select w-100">
                            <select class="w-100">
                                <option>Choose an option</option>

                            </select>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center g-2 mb-3">
                    <div class="col-sm-3">
                        <label for="deliveryOption" class="form-label mb-0">
                            Delivery
                            <small class="d-block">
                                (see above for details)
                            </small>
                        </label>
                    </div>

                    <div class="col-sm-6">
                        <div class="col ms-xl-auto w-100 ">
                            <div class="aqf-bundle-select aq-select w-100">
                                <select class="w-100">
                                    <option>Choose an option</option>

                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center g-2 mb-3">
                    <div class="col-sm-3">
                        <label for="proteinOption" class="form-label mb-0">
                            Change<br>Protein Option
                        </label>
                    </div>

                    <div class="col-sm-6">
                        <div class="col ms-xl-auto w-100 ">
                            <div class="aqf-bundle-select aq-select w-100">
                                <select class="w-100">
                                    <option>Choose an option</option>

                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center g-2 mb-3">
                    <div class="col-sm-3">
                        <label for="carbOption" class="form-label mb-0">
                            Change<br>Carb Source
                        </label>
                    </div>
                    <div class="col-sm-6">
                        <div class="col ms-xl-auto w-100 ">
                            <div class="aqf-bundle-select aq-select w-100">
                                <select class="w-100">
                                    <option>Choose an option</option>

                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center g-2 mb-3">
                    <div class="col-sm-3">
                        <label for="fishOption" class="form-label mb-0">
                            Fish
                        </label>
                    </div>

                    <div class="col-sm-6">
                        <div class="col ms-xl-auto w-100 ">
                            <div class="aqf-bundle-select aq-select w-100">
                                <select class="w-100">
                                    <option>Choose an option</option>

                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center g-2 mb-3">
                    <div class="col-sm-3">
                        <label for="holidayOption" class="form-label mb-0">
                            Public Holidays
                        </label>
                    </div>

                    <div class="col-sm-6">
                        <div class="col ms-xl-auto w-100 ">
                            <div class="aqf-bundle-select aq-select w-100">
                                <select class="w-100">
                                    <option>Choose an option</option>

                                </select>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
      
        </div>
            <div class="col-xl-5 col-lg-5 col-md-12">


                <section class="purchase-section">

                    <div class="price-summary">

                        <div class="summary-row">
                            <span>Product total</span>
                            <strong>$10.50</strong>
                        </div>

                        <div class="summary-row">
                            <span>Options total</span>
                            <strong>$0.00</strong>
                        </div>

                        <div class="summary-row">
                            <span>Grand total</span>
                            <strong>$10.50</strong>
                        </div>

                    </div>

                    <div class="purchase-bottom">

                        <div class="qty-box">
                            <button type="button" id="cartMinus">−</button>
                            <input type="text" id="cartQty" value="1" readonly>
                            <button type="button" id="cartPlus">+</button>
                        </div>
                        <button
                            type="button"
                            class="purchase-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#cartModal">
                            ADD TO CART
                        </button>

                    </div>

                </section>



            </div>

        </div>
    </div>


    <section class="meal-description sectionspacing">
        <div class="container">

            <!-- Heading -->
            <div class="text-center mb-5">
                <div class="description-title">Description
                </div>
                <div class="title-line"></div>
            </div>

            <!-- Description -->
            <div class="row justify-content-center">
                <div class="col-lg-11">

                    <p class="text-center desc-text">
                        Our Standard Meal plans cover all the basics.You get your essential proteins,
                        carbohydrates and vegetables. But these meals are low in sodium, low in oil
                        and have no added sugar or sweeteners. Perfect for the clean eater.
                    </p>

                    <p class="text-center fw-semibold mb-3">
                        You will get 1st Set of 4 meals from the picture above plus 1 white fish
                    </p>

                    <p class="text-center text-muted mb-4">
                        Two delivery options are not available:
                    </p>

                    <ul class="delivery-list1 text-center">
                        <li>
                            Complete 6 Meal Pack Delivered At Once. You may contact us if you wish to
                            schedule a different delivery date.
                        </li>

                        <li>
                            No Split Delivery for this plan
                        </li>
                    </ul>

                    <p class="text-center holiday-text">
                        *No deliveries on Public Holidays*
                    </p>

                    <p class="text-center fw-semibold mb-3">
                        All meals come with a small portion of vegetables
                    </p>

                    <p class="text-center text-muted">
                        Subscription should continue for a minimum 8 weeks, cancellation fees may
                        apply if subscription cancelled before 8 weeks or minimum 8 transactions.
                    </p>

                </div>
            </div>

        </div>
    </section>
    @endsection