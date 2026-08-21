@extends('includes.app')

@section('content')

<section class="aa-seven-day-section">
    <div class="container-fluid aa-seven-day-container">
        <div class="row align-items-start aa-seven-day-row">

            <div class="col-lg-5">
                <div class="aa-seven-day-image-box">
                    <img
                        src="{{ asset('assets/img/product/veg and carbs.png') }}"
                        alt="Prepared Vegetables"
                        class="aa-seven-day-image"
                    >
                </div>
            </div>

            <div class="col-lg-7 ">
                <div class="aa-seven-day-content">

                    <h2 class="aa-seven-day-title">
                        Build Your Vegetables Size Prepped and Cooked.
                    </h2>

                    <p class="aa-seven-day-price">
                        $0.00
                    </p>

                    <div class="aa-seven-day-description">
                        <p>
                            Prepped Broccoli, Carrots and Green Round Beans
                            steam cooked and you can also order Prepped Raw
                            Veges as well.
                        </p>

                        <p>Create a meal that fits your needs.</p>

                        <p>
                            Select PROTEIN ⇒ Select CARBS ⇒ Select VEGGIES
                            ⇒ Select ADD-ON.
                        </p>

                        <p>
                            *Chicken breast seasoning may vary between lemon
                            pepper, basil or paprika.
                        </p>

                        <p>If you have a preference please let us know.</p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row">

        <div class="col-xl-7 col-lg-8 col-md-12">

            <div class="row align-items-center g-2 mb-3">
                <div class="col-sm-5">
                    <label for="broccoliCooked" class="form-label mb-0">
                        Broccoli Cooked Portion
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
                <div class="col-sm-5">
                    <label for="broccoliRaw" class="form-label mb-0">
                        Broccoli Raw Prepped Portion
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
                <div class="col-sm-5">
                    <label for="carrotsCooked" class="form-label mb-0">
                        Carrots Cooked Portion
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
                <div class="col-sm-5">
                    <label for="carrotsRaw" class="form-label mb-0">
                        Carrots Raw Prepped Portion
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
                <div class="col-sm-5">
                    <label for="greenBeansCooked" class="form-label mb-0">
                        Green Beans Cooked Portion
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
                <div class="col-sm-5">
                    <label for="greenBeansRaw" class="form-label mb-0">
                        Green Beans Raw Prepped Portion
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
                <div class="col-sm-5">
                    <label for="fatSource" class="form-label mb-0">
                        Add Fat Source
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
                <div class="col-sm-5">
                    <label for="addSauce" class="form-label mb-0">
                        Add Sauce (30ml)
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

            <div class="row g-2 mt-4">
                <!-- <div class="col-sm-3"></div> -->

                <div class="col-sm-6">

                   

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