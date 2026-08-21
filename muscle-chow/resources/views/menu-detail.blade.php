@extends('includes.app')
@section('content')

<section class="cm-section sectionspacing">
    <div class="container">
        <div class="row align-items-start gy-5">

            <!-- Left -->
            <div class="col-lg-6">

                <div class="cm-left">

                    <!-- <h2 class="cm-title">
                        Custom Meals
                    </h2>

                    <p class="cm-desc">
                        Build your ideal meal by combining ingredients
                        to perfectly suit your macros.
                    </p> -->

                    <div class="cm-image">
                        <img src="{{ asset('assets/img/banners/custmoize.png') }}"
                            class="img-fluid"
                            alt="">
                    </div>

                </div>

            </div>

            <!-- Right -->

            <div class="col-lg-6">

                <div class="cm-right">

                    <div class="cm-nutrition">

                        <h3 class="cm-heading text-center">
                            1 Meal Per Day <br><span>$72.99 – $104.99</span>
                        </h3>

                        <!-- Meal Sizes -->
                        <div class="row mb-3 align-items-center">

                            <div class="col-md-4">
                                <label>Meal Sizes</label>
                            </div>

                            <div class="col-md-8">

                                <div class="cm-select-wrap">
                                    <select class="form-select">
                                        <option>Choose an option</option>
                                    </select>
                                    <span class="cm-select-count">3</span>
                                </div>

                            </div>

                        </div>

                        <!-- Delivery -->
                        <div class="row mb-3 align-items-center">

                            <div class="col-md-4">
                                <label>Delivery (see above for details)</label>
                            </div>

                            <div class="col-md-8">

                                <div class="cm-select-wrap">
                                    <select class="form-select">
                                        <option>Choose an option</option>
                                    </select>
                                    <span class="cm-select-count">3</span>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <div class="cm-form-block">

                    <h3 class="cm-heading text-center">
                        Change Protein Source
                    </h3>

                    <div class="row mb-3 align-items-center">

                        <div class="col-md-12 text-center">
                            <label>Protein option*</label>
                        </div>

                        <div class="col-md-12">
                            <select class="form-select">
                                <option>None</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="cm-form-block">

                    <h3 class="cm-heading text-center">
                        Change Carb Source
                    </h3>

                    <div class="row mb-3 align-items-center">

                        <div class="col-md-12 text-center">
                            <label>Carb option*</label>
                        </div>

                        <div class="col-md-12">
                            <select class="form-select">
                                <option>None</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="cm-form-block">

                    <h3 class="cm-heading text-center">
                        Fish*
                    </h3>

                    <div class="row mb-3 align-items-center">

                        <div class="col-md-12 text-center">
                            <label>Fish meal</label>
                        </div>

                        <div class="col-md-12">
                            <select class="form-select">
                                <option>Select an option</option>
                            </select>
                        </div>

                    </div>
                </div>
                <div class="cm-form-block">

                    <h3 class="cm-heading text-center">
                        Change Protein SourcePublic Holidays</h3>

                    <div class="row mb-3 align-items-center">

                        <div class="col-md-12 text-center">
                            <label>Public Holidays*</label>
                        </div>

                        <div class="col-md-12">
                            <select class="form-select">
                                <option>Select an option</option>
                            </select>
                        </div>

                    </div>
                </div>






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
                        <button class="purchase-btn">
                            PURCHASE
                        </button>

                    </div>

                </section>
                <section class="meal-plan-section py-5">

                    <div class="meal-plan-box">

                        <h3 class="meal-plan-title">
                            My Meal Plan:
                        </h3>

                        <div class="meal-plan-info">
                            Your Meal Plan:
                            <strong>0 Meal Total</strong>
                        </div>

                        <a href="#" class="btn btn-success w-100 checkout-btn">
                            Go To Secure Checkout
                        </a>

                    </div>

                </section>


            </div>

        </div>

    </div>

    </div>
    </div>
</section>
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