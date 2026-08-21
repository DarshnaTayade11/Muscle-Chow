@extends('includes.app')
@section('content')
<div class="cartsection sectionspacing">
    <h3 class="ms-3 ps-5">Your Cart</h3>
    <div class="bg">
        <div class="container">

            <div class="cart-box">

                <div class="cart-img">
                    <img src="{{ asset('assets/img/order/order1.png') }}" alt="img">
                </div>

                <div class="cart-content">

                    <h4>FREE RANGE CHICKEN BREAST</h4>

                    <div class="cart-tags">
                        <span><strong>45G PROTEIN</strong></span>
                        <span>BROWN RICE</span>
                        <span>MIXED VEG</span>
                    </div>

                </div>

                <div class="cart-right">

                    <button class="remove-btn">&times;</button>

                    <div class="qty-box1">

                        <button>-</button>

                        <span>1</span>

                        <button>+</button>

                    </div>

                    <small>SUBTOTAL</small>

                </div>

            </div>

            <div class="cart-box">

                <div class="cart-img">
                    <img src="{{ asset('assets/img/order/order2.png') }}" alt="img">
                </div>

                <div class="cart-content">

                    <h4>1 MEAL / DAY · 5 MEAL PACK</h4>

                    <div class="cart-tags">
                        <span>SMALL · 100G PROTEIN</span>
                        <span>100G CARBS</span>
                        <span>SKIP PUBLIC HOLIDAYS</span>
                    </div>

                    <div class="plan-box">
                        <button class="plan-btn">ONE TIME</button>

                        <button class="plan-btn active">
                            EVERY WEEK · -10%
                        </button>
                    </div>

                    <div class="cart-extra">

                        <div class="extra-row">
                            <span>+ Swap all to Beef Steak</span>
                            <strong>$8.00</strong>
                        </div>

                        <div class="extra-row">
                            <span>+ All carbs → Brown Rice</span>
                            <strong>$5.00</strong>
                        </div>

                    </div>

                </div>

                <div class="cart-right">

                    <button class="remove-btn">&times;</button>

                    <div class="qty-box1">

                        <button>-</button>

                        <span>4</span>

                        <button>+</button>

                    </div>

                    <small>SUBTOTAL</small>

                    <h3 class="subtotal-price">$327.56</h3>

                </div>

            </div>
            <div class="cart-box">

                <div class="cart-img">
                    <img src="{{ asset('assets/img/order/order2.png') }}" alt="img">
                </div>

                <div class="cart-content">

                    <h4>1 MEAL / DAY · 5 MEAL PACK</h4>

                    <div class="cart-tags">
                        <span>SMALL · 100G PROTEIN</span>
                        <span>100G CARBS</span>
                        <span>SKIP PUBLIC HOLIDAYS</span>
                    </div>

                    <div class="plan-box">
                        <button class="plan-btn active">ONE TIME</button>

                        <button class="plan-btn ">
                            EVERY WEEK · -10%
                        </button>
                    </div>

                    <div class="cart-extra">

                        <div class="extra-row">
                            <span>+ Swap all to Beef Steak</span>
                            <strong>$8.00</strong>
                        </div>

                        <div class="extra-row">
                            <span>+ All carbs → Brown Rice</span>
                            <strong>$5.00</strong>
                        </div>

                    </div>

                </div>

                <div class="cart-right">

                    <button class="remove-btn">&times;</button>

                    <div class="qty-box1">

                        <button>-</button>

                        <span>4</span>

                        <button>+</button>

                    </div>

                    <small>SUBTOTAL</small>

                    <h3 class="subtotal-price">$327.56</h3>

                </div>

            </div>
        </div>
    </div>
    <section class="container">
        <div class="forsecure">
            '<div class="order-summary">

                <h3>ORDER SUMMARY</h3>

                <div class="promo-title">
                    <i class="fa-solid fa-tag"></i>
                    <span>PROMO CODE</span>
                </div>

                <div class="promo-box">

                    <input type="text" placeholder="Try GAINS15">

                    <button>APPLY</button>

                </div>

                <hr>

                <div class="summary-row2">
                    <span>Subtotal</span>
                    <span>$344.05</span>
                </div>

                <div class="summary-row2 summary-row1">
                    <div>
                        Shipping
                        <small>CHILLED</small>
                    </div>

                    <span>Free</span>
                </div>

                <hr>

                <div class="total-box">

                    <span>TOTAL</span>

                    <h2>$344.05</h2>

                </div>

                <a href="{{ route('checkout') }}" class="checkout-btn1">
                    CHECKOUT
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <p class="secure-text">
                    Secure checkout • Apple Pay • Visa • Mastercard
                </p>

            </div>
            <a href="{{ url('/our-menu') }}" class="continue-shopping">
                ← CONTINUE SHOPPING
            </a>
        </div>
</div>
</section>

@endsection