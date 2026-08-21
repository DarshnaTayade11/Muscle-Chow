@extends('includes.app')
@section('content')


<!-- =====================================
     FOOD HERO SECTION
===================================== -->


<section class="fdhero-section">


    <div class="fdhero-wrapper">


        <img
            src="{{ asset('assets/img/image copy 13.png') }}"
            class="fdhero-main-img"
            alt="Fresh Food Banner">


    </div>


</section>

<section class="goal-section">

    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT TEXT -->
            <div class="col-lg-6  gx-5">
                <small class="text-success ">Muscle Chow</small>

                <h1 class="mt-2">
                    FOCUSED ON HELPING <br>
                    YOU ACHIEVE <br>
                    YOUR GOALS
                </h1>

                <p class="mt-3">
                    At Muscle Chow, we believe that proper nutrition is the foundation of every great achievement.
                    Whether your goal is weight loss, muscle gain, or simply maintaining a healthier lifestyle,
                    we're here to make it effortless.
                </p>

                <p>
                    Our team of passionate chefs and nutrition experts craft every meal with one purpose in mind:
                    to fuel your body with the best whole foods available, prepared fresh and delivered straight to you.
                </p>
            </div>

            <!-- RIGHT IMAGES -->
            <div class="col-lg-6">
                <div class="img-box">
                    <img src="{{ asset('assets/img/dish1.png') }}" class="img-top" alt="Dish 1">
                    <img src="{{ asset('assets/img/dish2.png') }}" class="img-bottom" alt="Dish 2">
                </div>
            </div>

        </div>
    </div>

    <!-- FLOWER -->
    <img src="{{ asset('assets/img/flower.png') }}" class="flower" alt="Flower">

</section>

<section class="meal-section">

    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT IMAGE GRID (FIXED) -->
           <div class="col-lg-6">
    <div class="muscle-image-grid">

        <div class="muscle-img-box muscle-img-one">
            <img src="{{ asset('assets/img/image copy 2.png') }}" alt="">
        </div>

        <div class="muscle-img-box muscle-img-two">
            <img src="{{ asset('assets/img/image copy 3.png') }}" alt="">
        </div>

        <div class="muscle-img-box muscle-img-three">
            <img src="{{ asset('assets/img/about4.png') }}" alt="">
        </div>

        <div class="muscle-img-box muscle-img-four">
            <img src="{{ asset('assets/img/about3.png') }}" alt="">
        </div>

    </div>
</div>


            <!-- RIGHT TEXT -->
            <div class="col-lg-6">

                <div class="section-tag">MUSCLE CHOW</div>

                <h2 class="meal-title">
                    FRESH & HEALTHY MEALS <br>
                    DELIVERED TO YOUR DOOR <br>
                    OR WORKPLACE
                </h2>

                <p class="meal-text">
                    We’re passionate about food and believe healthy eating should be simple and stress-free. That’s why we take care of the meal planning, cooking, and macro counting for you. We prepare fresh, high-quality meals and deliver them right to your doorstep. Whether your goal is weight loss, muscle gain, improved fitness, or maintaining a healthy lifestyle, our nutritious meals are designed to support your journey and help you achieve your goals. </p>

                <div class="btn-leaf-wrap">
                    <a href="#" class="muscle-apply-btn">Apply Now</a>
                   <img src="{{ asset('assets/img/image copy 6.png') }}" class="bottom-leaf" alt="leaf">
                </div>

            </div>

        </div>
    </div>

</section>


<!-- ===== SECTION ===== -->
<div class="gf-section">

    <!-- HEADER -->
    <div class="gf-header">
        <div class="gf-title-main">Shop Gluten Free</div>

        <div class="gf-toggle">
            <span>Frozen</span>
            <label class="gf-switch">
                <input type="checkbox" checked>
                <span class="gf-slider"></span>
            </label>
            <span>Fresh</span>
        </div>
    </div>

    <!-- GRID -->
    <div class="gf-grid">

        <!-- ITEM 1 -->
        <div class="gf-card">
            <div class="gf-img-wrap">
               <img src="{{ asset('assets/img/image copy 10.png') }}" alt="">
            </div>
            <div class="gf-text">
                <div class="gf-icons">
                    <svg width="74" height="32" viewBox="0 0 74 32" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect width="32" height="32" fill="url(#pattern0_103_436)" />
                        <rect width="32" height="32" transform="translate(42)" fill="url(#pattern1_103_436)" />
                        <defs>
                            <pattern id="pattern0_103_436" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image0_103_436" transform="scale(0.03125)" />
                            </pattern>
                            <pattern id="pattern1_103_436" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image1_103_436" transform="scale(0.03125)" />
                            </pattern>
                            <image id="image0_103_436" width="32" height="32" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                            <image id="image1_103_436" width="32" height="32" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                        </defs>
                    </svg>
                </div>
                <div class="gf-title">Curried Sausages</div>
                <div class="gf-meta">Cals: 621 | P: 22.5g | C: 48.6g | F: 36g</div>
                <div class="gf-price">$13.50</div>
            </div>
        </div>

        <!-- ITEM 2 -->
        <div class="gf-card">
            <div class="gf-img-wrap">
               <img src="{{ asset('assets/img/image copy 10.png') }}" alt="">
            </div>
            <div class="gf-text">
                <div class="gf-icons">
                    <svg width="74" height="32" viewBox="0 0 74 32" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect width="32" height="32" fill="url(#pattern0_103_436)" />
                        <rect width="32" height="32" transform="translate(42)" fill="url(#pattern1_103_436)" />
                        <defs>
                            <pattern id="pattern0_103_436" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image0_103_436" transform="scale(0.03125)" />
                            </pattern>
                            <pattern id="pattern1_103_436" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image1_103_436" transform="scale(0.03125)" />
                            </pattern>
                            <image id="image0_103_436" width="32" height="32" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                            <image id="image1_103_436" width="32" height="32" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                        </defs>
                    </svg>
                </div>
                <div class="gf-title">Curried Sausages</div>
                <div class="gf-meta">Cals: 500 | P: 20g | C: 40g | F: 25g</div>
                <div class="gf-price">$11.00</div>
            </div>
        </div>

        <!-- ITEM 3 -->
        <div class="gf-card">
            <div class="gf-img-wrap">
             <img src="{{ asset('assets/img/image copy 10.png') }}" alt="">
            </div>
            <div class="gf-text">
                <div class="gf-icons">
                    <svg width="74" height="32" viewBox="0 0 74 32" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect width="32" height="32" fill="url(#pattern0_103_436)" />
                        <rect width="32" height="32" transform="translate(42)" fill="url(#pattern1_103_436)" />
                        <defs>
                            <pattern id="pattern0_103_436" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image0_103_436" transform="scale(0.03125)" />
                            </pattern>
                            <pattern id="pattern1_103_436" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image1_103_436" transform="scale(0.03125)" />
                            </pattern>
                            <image id="image0_103_436" width="32" height="32" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                            <image id="image1_103_436" width="32" height="32" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                        </defs>
                    </svg>
                </div>
                <div class="gf-title">Curried Sausages</div>
                <div class="gf-meta">Cals: 300 | P: 10g | C: 20g | F: 15g</div>
                <div class="gf-price">$9.50</div>
            </div>
        </div>

        <!-- ITEM 4 -->
        <div class="gf-card">
            <div class="gf-img-wrap">
              <img src="{{ asset('assets/img/image copy 10.png') }}" alt="">
            </div>
            <div class="gf-text">
                <div class="gf-icons">
                    <svg width="74" height="32" viewBox="0 0 74 32" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect width="32" height="32" fill="url(#pattern0_103_436)" />
                        <rect width="32" height="32" transform="translate(42)" fill="url(#pattern1_103_436)" />
                        <defs>
                            <pattern id="pattern0_103_436" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image0_103_436" transform="scale(0.03125)" />
                            </pattern>
                            <pattern id="pattern1_103_436" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image1_103_436" transform="scale(0.03125)" />
                            </pattern>
                            <image id="image0_103_436" width="32" height="32" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAALh0lEQVR4AXSXCZRUVXrHf2+r6gUa7EaaRTalQXYEiQZGgRFHUUEdHBDlCChOACUwYmDEYTkqEWhhgBZFR5EBVNwHEwkGEQQ1ZgQJCSCyjArI0tDQ3dBVXfW2/G8xnjick3fqe/e+d+/7vv+337Lji64gjuKfUqwr8APd4zg0ox/FsR/G9WEQp6O/vg/DOIqiOJPJxHX16TgbBHGod2Z/kM3GURDm1nNMLrrZXHTZMfyUoijCcR30HbbGkIjQtYhtm5rz56iuO0d96FNTX0eYcPGSediOQxCF+GFwEfcLj5GGH+n/AMR6K7Iuoti2CNFLLQcaj6eqeerZ35MRkI2bN/Hme+/ii8vsxeXMmP8kr657i1Pnq7Fdj0Qyqa/+9mcEG26hXhvSp5r9P7/YAiN007ZPqDxbJZEWXkE+3x87yvHqUyQbFFJ19gx5TpKbbx/CwSPfk85mcprvPXKIQ5U/EIrHj+x/FG5G884AsaUUOTIbRZEeDBnhvuY+Fjv372XV228IABS4eRQ1aMj5VB0t2rTiXHWN3sdUnjhBt85dGP2rUbjJBAuWP8u0uXPYsHUzsWOTDXyCOMdZXOMcofvfWMCYOpLJDW3cuoXfPTmHQycPc98DD7Bz726q6qo5lz5HqxYteX7Zc6x5ZSVlV7QnaUB+8SXdOnU2ilGxbBnV1WeZ+PBD4Ln4gmh7CYxSUW4H2BovkLGDHszPTCMx2/TZVt7/cD19Bw3khVWvsPvb/fTuey3jp0yivLycW2+6mZF3DGPYLUO47557MfoMuqYfA6/tx4effcw3Bw8wcsgv+e/Pv2TgdQP4fMef+ePaNTnXGDlGsKWJI4FmrqmMEccSDaHQbvnsUwYPu4M2ncr0HFNRUUHnjh25d/gIHnt0Glc0b03/Pn0Z2Pf6XMaEWZ/bbvgFJflFtG7egqYlJWRTacaNHsOat1+nfNkSNny6hdBxxT0nDiuSvBh9H+mFBZaiJc6EMqdN//4DeHn1aqpqquneozs/6301/Xv04u4bb6VpQREEGYiyBH49lhWTSCTQE5kgzVWXd+TpWXNo2bIZi5dXcKTyBFf06MqIX4/lnS3r2ffdQUACgVBpaluyQTYbgAt20qVe2lwvcw696RZeXbGSI9/s5+6hd1JAAj9TT1ZCXWmCNHBtO6dRyk/LDWJh8j/M0jCRT/9rrmfIrbfR/+cDqaw8ybYtn7Br+1c0Ky2VVRWMijUk3FaFkQYuB344TJUCzE14eEI3cvBtLH9iAXMnPUbzhiXUqdA4ySR4AmJpcBOYyxcES+8saRBbDpaTIONnEFp6tOrAri/+zPd79nNdWTeWPDqLpnKTE8mAskLo2gpGMcuK09zlS/jlxPtZ8cFbHK2ulIV9vCCWrwJiVbpkXiGHa05R8drLPPbMU6x45zXOS5eTdTWsem8tr6x7nZfeWM36TRsEwsaTlWKtDxs8hBcWV2BGU1XDMMSS5QIBFw7sjOWz78S3bDzwFZ9VHmDi/JkMe2gsR2tPEcstcjGO41FFijkVC3l86QKWv/8G45+eyeJ3VnO49jQLnlvK7EXzmfHUHF5Y8RK27eBbUc7H7Upb0q1tmSpnzFmyfH3sO/YePiT9LWzQXsvj0LHDHKupIm5cgCVqWFrCpU2aahkVj1BY4XjVKbbv3kWnrl2YO38eDUub8MmXX5A21lF17NWrF6sVuLNnzhJzcC2HhIDbwIGDB5j5xGz+ceojlC9dzLxnFlB15jSOdtrGFId/OIqJbFuVypGJupZ1IIGrFAFH2oTEucaTqqmlY9PLuOnqflCbouZ4JSaXYwVxm+Km3NCzH9dc2QMnjMTcRt1R4qFBYWEuJbuVdeTGG2/k8rIy9u/bp7UYxaLN6dNVkuTgWQ52NqRt85bYWo7U0ULpb+kpEgjfDwiUJcVeI6ZPfoQHx9yPyQhfe2qyaeRdqrN1Mqu6pxRJqCGhq7lqQ5s27fjVPSPp0OlKhg8fTvv2ZdihAPj6rD6T0raIpOAURFBSUCgNYgK1Yi1ItIlaMF0vyvfYV/kX2rVrR+cOHQlMLhfm89GeHXS983r+eekiYstSckVYlmU+52zqHPNfXMq/bP2I/XJHuq6OVk2byehZJNKiID8f5Q5xFOAHGdKplAA4khpjzgERsWAaihSYDn9Y8TJjxz3A0+Xzc2eBIA5xkx4lTUpooA6Zk2pu4m6+T+Tn0eWqHrz7/jo2f7qNhYsWsXP3/6iz5mG7ElVa2hzBxRcjP+GwJ1etIGG5mGBysDU35CCEOROWXNYCP8/FVt3I1qUZ0KUXG/6wlkfGTdBuC/khlwXoOvKX79j84Ubatm5N157dKW1zGY2LL9GKtnkaWjVrQbKgIKelVZTPjm/2UBemsQTPVhAmtCehuad5KGuUXd4ZS65IqfebA4uDhZsOSJp+EkQC6at2hMLgkFVgHz11gnHjxjF31pPs+WoXZa3b5Tpq6PvYlvzcvX1HLru0FD9dj5/vslPdz7TfwM8SZ0UKsmIVosZFRXxz5Fve2Lwu54pCuc6LLR1IPGyBSCilvTxVS0tPCmZTQ3Z9t5/nX/sjL65ayX/I/M/Nns9DI+7LudfEmG02lTZows969kFRl2Psq9Es10fkJzAa2rJAaaNienXqyv5du1m+eCltS0rJnqnF9SNqKk8T1mcEwVIoZcF1yFox9VbI+o/+nSF33Ymrd2tWrWbhgnlk6lKqsDFeMomdjvwc+rsHD+VSt4BIVrCKG/HBf25j9b+9J2YJsio2jbwCHp84hXmTf8uauYuZMWYC08aMz9WFBbOeYPQ9oxRNNp6XxzmyZAo83vxoPT37XE23KztzRcs2jBoxEnO0Q03PBK6NYiDpJcnI33079GZQ735QncKxXVBFfLziGbbs3U7kuNTW1dK2aQseHTuBgV2v1t6/5+a+/bnEy+eeIXdxg/lW8YEokFtf/9NbfPzpVt5+9x1qa2u5f8RoqlVvHnzw15KfUDON5VgBQKHnyo9FeEybMIXmjVvgRDbn8xyOk2bsY79h3baNFBQ2QidUIj8kzgQ4vkTp/GAqYep8LXXqpLYslSd7eorD4rwGPDBqtICfZ+myZzmoWBg7YhSdLm8PAuhaNnGgQDXVznFd5XOGDiXtmDnhEZyabE6QXZTHGdvn4bkzmfHcPPadPYrvOaBDJxodjY6bJE+H1Lz8hqr9SbkriwnMu26+nWPffp8DUVrchG0fb8GRySOV6VhnCUtnB1wb27E9XBzxS8p4WcYMGMpT4yeTX5vGCQLCQpfTXj0L31/FDQ+PYvzvf8eKT9ax6eBOdp48wI6jX7N133Ze3LCW3zwzixqdlj3LJsykGfGLoSSUDc0blTD+/gfxVdpNUMcSHNu2XGCZfhPJsiG+XCE8EGX4h9tHUf5PM7gk8kgrwlGptYoLOZmpZvX695g6fw73TZ/EvVMfYvT0yYyZPoWpOiMsW7uKz/9rO5bjyMoxscr033XtybRJk6UkKvUOlsDFWFKWHNl2jEGR22CiMlIxiQRi3KBhvPrkIgZ07k1RWsxqUtiuR54yJC7K56ztcyh1hq+rj/MDKaKmRViXFvGnTR+SVvolVSNCASgubEgBsrHkhDmRFwRbIBhgRxa5ywwmoMw5r8BOKL8DBnW5llcXLWfelN/St313ClIx9SeqqDtdQ1CXxdZB1omlVTYmW12Hfy7DV9t3cEJ/UhB7x/OwJPhH4q+XkWWUdfRsax0DwkwMeaGDHds4Ss9YAdPMbsiYgXfwwZKV/OviFcybOJ3xg4dzy5V96F/akZ+37MKQDn2YcN3tLNH5ceXCCkobl4g1mFzPTXRToul+4WdrcCTYVrYY0uOFn0Fqq2Jh6rkWLVtblSqJABoGLtfKCuNHjKV86mzWLHqB159/iTeff5m3lrzEwukzmTRiDFd17ELCdQniANNHfirYSBFH2UYzATAe+V8AAAD//1P8YzQAAAAGSURBVAMAF5dnBzcowv4AAAAASUVORK5CYII=" />
                            <image id="image1_103_436" width="32" height="32" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                        </defs>
                    </svg>

                </div>
                <div class="gf-title">Curried Sausages</div>
                <div class="gf-meta">Cals: 280 | P: 9g | C: 18g | F: 12g</div>
                <div class="gf-price">$8.00</div>
            </div>
        </div>

    </div>

    <!-- FLOATING -->
    <img src="{{ asset('assets/img/image copy 6.png') }}" class="gf-leaf">
<img src="{{ asset('assets/img/image copy 9.png') }}" class="gf-onion">

</div>

<section class="ds-process-section">

    <div class="container">

        <div class="ds-process-tag">THE PROCESS</div>
        <div class="ds-process-title">WHAT MAKES IT SIMPLE</div>
        <div class="ds-process-subtitle">
            From Our Kitchen To Your Door — Fresh, Healthy Meals In Three Easy Steps.
        </div>

        <div class="row g-4">

            <!-- CARD 1 -->
            <div class="col-md-4">
                <div class="ds-process-card">
                    <div class="ds-process-img">
                        <img src="{{ asset('assets/img/procress1.png') }}" alt="">
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="ds-process-number">01</div>
                        <div class="ds-process-heading">CHOOSE YOUR MEALS</div>
                    </div>

                    <div class="ds-process-text">
                        Browse Our Rotating Weekly Menu And Select Meals That Match Your Goals And Taste Preferences.
                    </div>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="col-md-4">
                <div class="ds-process-card">
                    <div class="ds-process-img">
                       <img src="{{ asset('assets/img/procress2.png') }}" alt="">
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="ds-process-number">02</div>
                        <div class="ds-process-heading">WE COOK FRESH</div>
                    </div>

                    <div class="ds-process-text">
                        Our Chefs Prepare Your Meals Each Morning Using Premium Whole Food Ingredients — Never Frozen.
                    </div>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="col-md-4">
                <div class="ds-process-card">
                    <div class="ds-process-img">
                    <img src="{{ asset('assets/img/procress3.png') }}" alt="">
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="ds-process-number">03</div>
                        <div class="ds-process-heading">DELIVERED TO YOU</div>
                    </div>

                    <div class="ds-process-text">
                        Your Meals Arrive Chilled In Eco-Friendly Packaging, Ready To Eat Or Refrigerate.
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

</body>

</html>




<section class="ds-timeline-section">
    <div class="container">

        <div class="ds-timeline-tag">TIMELINE</div>
        <h2 class="ds-timeline-title">A DAY IN THE LIFE OF YOUR MEAL</h2>

        <div class="ds-timeline">

            <div class="ds-timeline-item">
                <div class="ds-timeline-dot"></div>
                <div class="ds-timeline-content">
                    <h5>Fresh Sourcing</h5>
                    <p>Our Team Sources The Freshest Produce From Local Suppliers Before Dawn.</p>
                </div>
            </div>

            <div class="ds-timeline-item">
                <div class="ds-timeline-dot"></div>
                <div class="ds-timeline-content">
                    <h5>Chef Preparation</h5>
                    <p>Chefs Begin Cooking Using Whole Foods — No Shortcuts, No Preservatives.</p>
                </div>
            </div>

            <div class="ds-timeline-item">
                <div class="ds-timeline-dot"></div>
                <div class="ds-timeline-content">
                    <h5>Quality Check</h5>
                    <p>Every Meal Is Checked For Nutritional Accuracy, Taste, And Presentation.</p>
                </div>
            </div>

            <div class="ds-timeline-item">
                <div class="ds-timeline-dot"></div>
                <div class="ds-timeline-content">
                    <h5>Packed & Chilled</h5>
                    <p>Meals Are Packed In Eco-Friendly Containers And Chilled To Maintain Freshness.</p>
                </div>
            </div>

            <div class="ds-timeline-item">
                <div class="ds-timeline-dot"></div>
                <div class="ds-timeline-content">
                    <h5>Out For Delivery</h5>
                    <p>Our Drivers Pick Up And Head To Your Door Or Workplace On Schedule.</p>
                </div>
            </div>

        </div>

    </div>
</section>


@endsection