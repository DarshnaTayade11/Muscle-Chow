@extends('includes.app')
@section('content')

<section class="faq-banner sectionspacing">
    <div class="container-fluid">

        <div class="faq-banner-box">

            <h2>Frequently Asked Questions</h2>

            <!-- Search -->
            <div class="faq-search">
                <input type="text" class="form-control"
                    placeholder="What can we help you with?">
            </div>

            <!-- Contact -->
            <div class="row justify-content-center faq-contact">

                <div class="col-md-4 col-sm-6">
                    <div class="contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <h6>Support Email</h6>
                            <p> <a href="mailto:hello@musclechow.co.nz">
                                hello@musclechow.co.nz
                            </a></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <h6>Support Phone</h6>
                            <p><a href="tel:+64212590824">
                                Contact: +64 21 259 0824
                            </a></p>
                        </div>
                    </div>
                </div>

            </div>

            <p class="faq-text">
                Check most frequently asked questions here, if you still need help then
                please contact us at <br>
                <span>info@activatefoods.com.au</span>.
            </p>

        </div>

    </div>
</section>
<section class="faq-tabs sectionspacing">
    <div class="container">

        <div class="faq-nav">

            <a href="#delivery" class="faq-tab active">Delivery</a>

            <a href="#how-it-works" class="faq-tab">How it works</a>

            <a href="#meals" class="faq-tab">Meals</a>

            <a href="#pickup" class="faq-tab">Pick Up Meals @ Erina Store</a>

            <a href="#returns" class="faq-tab">Returns</a>

            <a href="#order" class="faq-tab">What can I expect for my order?</a>

        </div>

    </div>
</section>


<section class="faq-section sectionspacing custom-faq">
    <div class="container ">

        <h2 class="faq-title mb-4 fortiltsize">Delivery</h2>

        <div class="faq-box forremoveborder">

            <div class="accordion" id="faqAccordion-delivery">

                <!-- FAQ 1 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#delivery-faq-1"
                            data-bs-parent="#faqAccordion-delivery"
                            aria-expanded="false">

                            <span class="icon">+</span>
                            How much is delivery?
                        </button>
                    </h2>

                    <div id="delivery-faq-1" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#delivery-faq-2"
                            data-bs-parent="#faqAccordion-delivery">

                            <span class="icon">+</span>
                            Do you deliver to my suburb?
                        </button>
                    </h2>

                    <div id="delivery-faq-2" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. All meals are freshly prepared and delivered chilled.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#delivery-faq-3"
                            data-bs-parent="#faqAccordion-delivery">

                            <span class="icon">+</span>
                            What should I expect for my delivery?
                        </button>
                    </h2>

                    <div id="delivery-faq-3" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>

                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#delivery-faq-4"
                            data-bs-parent="#faqAccordion-delivery">

                            <span class="icon">+</span>
                            I live in an apartment building - what do I need to know?
                        </button>
                    </h2>

                    <div id="delivery-faq-4" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>





<section class="faq-section sectionspacing custom-faq">
    <div class="container">

        <h2 class="faq-title mb-4 fortiltsize">How it works</h2>

        <div class="faq-box forremoveborder">

            <div class="accordion" id="faqAccordion-how-it-works">

                <!-- FAQ 1 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-1"
                            data-bs-parent="#faqAccordion-how-it-works"
                            aria-expanded="false">

                            <span class="icon">+</span>
                            When do I need to order by?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-1" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-2"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            Do I need to sign up to a contract or commit to a weekly order?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-2" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. All meals are freshly prepared and delivered chilled.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-3"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            Can I repeat my order automatically?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-3" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>

                <div class="accordion-item changweight ">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-4"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            What do I do with the delivery packaging?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-4" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-5"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            Can I use my NDIS Package?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-5" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-6"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            Can I use my Home Care Package to purchase meals?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-6" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>





<section class="faq-section sectionspacing custom-faq">
    <div class="container">

        <h2 class="faq-title mb-4 fortiltsize">Meals</h2>

        <div class="faq-box forremoveborder">

            <div class="accordion" id="faqAccordion-meals">

                <!-- FAQ 1 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#meals-faq-1"
                            data-bs-parent="#faqAccordion-meals"
                            aria-expanded="false">

                            <span class="icon">+</span>
                            Are meals fresh or frozen? </button>
                    </h2>

                    <div id="meals-faq-1" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#meals-faq-2"
                            data-bs-parent="#faqAccordion-meals">

                            <span class="icon">+</span>
                            How do I reheat my meals?
                        </button>
                    </h2>

                    <div id="meals-faq-2" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. All meals are freshly prepared and delivered chilled.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#meals-faq-3"
                            data-bs-parent="#faqAccordion-meals">

                            <span class="icon">+</span>
                            Are all meals gluten free?
                        </button>
                    </h2>

                    <div id="meals-faq-3" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>

                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#meals-faq-4"
                            data-bs-parent="#faqAccordion-meals">

                            <span class="icon">+</span>
                            I have an allergy, do you cater for it?
                        </button>
                    </h2>

                    <div id="meals-faq-4" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>

                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#meals-faq-5"
                            data-bs-parent="#faqAccordion-meals">

                            <span class="icon">+</span>
                            Is your meat Halal certified?
                        </button>
                    </h2>

                    <div id="meals-faq-5" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>






<section class="faq-section sectionspacing custom-faq">
    <div class="container">

        <h2 class="faq-title mb-4 fortiltsize">Pick Up Meals @ Erina Store</h2>

        <div class="faq-box forremoveborder">

            <div class="accordion" id="faqAccordion-pickup">

                <!-- FAQ 1 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#pickup-faq-1"
                            data-bs-parent="#faqAccordion-pickup"
                            aria-expanded="false">

                            <span class="icon">+</span>
                            Pick Up Meals @ Erina Store </button>
                    </h2>

                    <div id="pickup-faq-1" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#pickup-faq-2"
                            data-bs-parent="#faqAccordion-pickup">

                            <span class="icon">+</span>
                            Can I pick up meals instead of delivery?
                        </button>
                    </h2>

                    <div id="pickup-faq-2" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. All meals are freshly prepared and delivered chilled.
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>







<section class="faq-section sectionspacing custom-faq">
    <div class="container">

        <h2 class="faq-title mb-4 fortiltsize">Returns</h2>

        <div class="faq-box forremoveborder">

            <div class="accordion" id="faqAccordion-returns">

                <!-- FAQ 1 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#returns-faq-1"
                            data-bs-parent="#faqAccordion-returns"
                            aria-expanded="false">

                            <span class="icon">+</span>
                            What if there is a problem with my order? </button>
                    </h2>

                    <div id="returns-faq-1" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>





<section class="faq-section sectionspacing custom-faq">
    <div class="container">

        <h2 class="faq-title mb-4 fortiltsize">What can I expect for my order?</h2>

        <div class="faq-box forremoveborder">

            <div class="accordion" id="faqAccordion-order">

                <!-- FAQ 1 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#order-faq-1"
                            data-bs-parent="#faqAccordion-order"
                            aria-expanded="false">

                            <span class="icon">+</span>
                            When will my order arrive? Do I need to be home? </button>
                    </h2>

                    <div id="order-faq-1" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#order-faq-2"
                            data-bs-parent="#faqAccordion-order">

                            <span class="icon">+</span>
                            How will my order arrive?
                        </button>
                    </h2>

                    <div id="order-faq-2" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. All meals are freshly prepared and delivered chilled.
                        </div>
                    </div>
                </div>

                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#order-faq-3"
                            data-bs-parent="#faqAccordion-order">

                            <span class="icon">+</span>
                            I live in an apartment building - what do I need to know?
                        </button>
                    </h2>

                    <div id="order-faq-3" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. All meals are freshly prepared and delivered chilled.
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>



@endsection