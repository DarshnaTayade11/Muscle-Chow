@extends('includes.app')
@section('content')
<section class="cm-section sectionspacing">
    <div class="container">
        <div class="row align-items-start gy-5">

            <!-- Left -->
            <div class="col-lg-6">

                <div class="cm-left">

                    <h2 class="cm-title">
                        Custom Meals
                    </h2>

                    <p class="cm-desc">
                        Build your ideal meal by combining ingredients
                        to perfectly suit your macros.
                    </p>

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

                        <h3 class="cm-heading">
                            Nutrition Information
                        </h3>

                        <ul>

                            <li>
                                <span>Calories</span>
                                <small>0.00</small>
                            </li>

                            <li>
                                <span>Fats</span>
                                <small>0.00</small>
                            </li>

                            <li>
                                <span>Carbs</span>
                                <small>0.00</small>
                            </li>

                            <li>
                                <span>Protein</span>
                                <small>0.00</small>
                            </li>

                        </ul>

                    </div>

                    <div class="cm-form-block">

                        <h3 class="cm-heading">
                            Protein Source
                        </h3>

                        <div class="row mb-3 align-items-center">

                            <div class="col-md-4">
                                <label>Choose Protein :*</label>
                            </div>

                            <div class="col-md-8">
                                <select class="form-select">
                                    <option>None</option>
                                </select>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-4">
                                <label>Protein Portion :*</label>
                            </div>

                            <div class="col-md-8">
                                <select class="form-select">
                                    <option>Select an option</option>
                                </select>
                            </div>

                        </div>

                    </div>


                    <div class="cm-form-block">

                        <h3 class="cm-heading">
                            Carb Source
                        </h3>

                        <div class="row mb-3 align-items-center">

                            <div class="col-md-4">
                                <label>Choose Carbs:*</label>
                            </div>

                            <div class="col-md-8">
                                <select class="form-select">
                                    <option>None</option>
                                </select>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-4">
                                <label>Carb Portion:*</label>
                            </div>

                            <div class="col-md-8">
                                <select class="form-select">
                                    <option>Select an option</option>
                                </select>
                            </div>

                        </div>



                        <div class="cm-form-block">

                            <h3 class="cm-heading">
                                Vegetable Source
                            </h3>

                            <div class="row mb-3 align-items-center">

                                <div class="col-md-4">
                                    <label>Choose Vegetables:*</label>
                                </div>

                                <div class="col-md-8">
                                    <select class="form-select">
                                        <option>None</option>
                                    </select>
                                </div>

                            </div>

                            <div class="row align-items-center">

                                <div class="col-md-4">
                                    <label>Vegetable Portion:*</label>
                                </div>

                                <div class="col-md-8">
                                    <select class="form-select">
                                        <option>Select an option</option>
                                    </select>
                                </div>

                            </div>





                            <div class="cm-form-block">

                                <h3 class="cm-heading">
                                    Extras
                                </h3>

                                <div class="row mb-3 align-items-center">

                                    <div class="col-md-4">
                                        <label>Add Sauce (30ml):</label>
                                    </div>

                                    <div class="col-md-8">
                                        <select class="form-select">
                                            <option>None</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="row align-items-center">
                                    <div class="col-10">
                                        <label class="mb-0">
                                            Fat Source: <span>$1.00</br> 20g Almonds</span>
                                        </label>
                                    </div>

                                    <div class="col-2 text-end">
                                        <input type="checkbox" class="extra-check">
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
                                <div class="purchase-plan">

                                    <h4>Choose a purchase plan:</h4>

                                    <label class="radio-box">
                                        <input type="radio" name="plan" checked>
                                        <span>one time</span>
                                    </label>

                                    <label class="radio-box">
                                        <input type="radio" name="plan">
                                        <span>every week</span>
                                    </label>

                                </div>

                                <div class="purchase-bottom">

                                    <div class="qty-box">
                                        <button type="button" id="cartMinus">−</button>
                                        <input type="text" id="cartQty" value="1" readonly>
                                        <button type="button" id="cartPlus">+</button>
                                    </div>
                                    <!-- <button class="purchase-btn">
                                        PURCHASE
                                    </button> -->
                                      <button
                                type="button"
                                class="purchase-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#cartModal">
                                ADD TO CART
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




@endsection