@extends('includes.app')
@section('content')

<main class="loginx-page">

    <section class="loginx-left">
        <img
    src="{{ asset('assets/img/sign-up.png') }}"
    alt="Healthy meal preparation"
    class="position-absolute top-0 start-0"
    style="object-fit: cover; z-index: 0;"
>

       

        <div class="loginx-brand">
            <h1 class="loginx-brand-title">MUSCLE CHOW</h1>
            <div class="loginx-brand-tagline">STAY FIT · EAT RIGHT</div>
        </div>

        <div class="loginx-left-copy">
            <h2 class="loginx-left-title">
                Fuel your body.<br>
                Fresh every week.
            </h2>

            <p class="loginx-left-text">
                High-protein, chef-prepared meals delivered straight to your
                door or workplace. No meal prep. No compromise.
            </p>
        </div>
    </section>

    <section class="loginx-right">
        <div class="loginx-card">


            <form>
                <div class="loginx-field">
                    <div class="loginx-label-row">
                        <label for="loginxEmail" class="loginx-label">
                            Email address
                        </label>
                    </div>

                    <input
                        type="email"
                        id="loginxEmail"
                        class="loginx-input"
                        placeholder="you@example.com"
                    >
                </div>
                <div class="loginx-field">

    <div class="loginx-label-row">
        <label class="loginx-label">
            OTP
        </label>
    </div>

    <div class="loginx-otp-wrapper">

        <input type="text" maxlength="1" class="loginx-otp-box">
        <input type="text" maxlength="1" class="loginx-otp-box">
        <input type="text" maxlength="1" class="loginx-otp-box">
        <input type="text" maxlength="1" class="loginx-otp-box">
        <input type="text" maxlength="1" class="loginx-otp-box">
        <input type="text" maxlength="1" class="loginx-otp-box">

        <button type="button" class="loginx-verify-btn">
            Verify
        </button>

    </div>

</div>

                <div class="loginx-field">
                    <div class="loginx-label-row">
                        <label for="loginxPassword" class="loginx-label">
                            Password
                        </label>

                        <button
                            type="button"
                            class="loginx-forgot"
                            id="loginxForgotOpen"
                        >
                            Forgot password?
                        </button>
                    </div>

                    <div class="loginx-input-wrap">
                        <input
                            type="password"
                            id="loginxPassword"
                            class="loginx-input"
                            placeholder="Enter your password"
                        >

                        <button
                            type="button"
                            class="loginx-eye"
                            id="loginxPasswordToggle"
                            aria-label="Show password"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                
                 

                <label class="loginx-remember">
                    <input type="checkbox">
                    <span>Remember me for 30 days</span>
                </label>

                <button type="submit" class="loginx-signin">
                    Sign up
                </button>
            </form>

            <div class="loginx-divider">
                <span>or continue with</span>
            </div>

            <div class="loginx-social-row row">

    <div class="">

        <a href="#" class="loginx-social w-100 d-flex justify-content-center align-items-center ">

            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16.92 9.1875C16.92 8.6025 16.8675 8.04 16.77 7.5H9V10.695H13.44C13.245 11.7225 12.66 12.5925 11.7825 13.1775V15.255H14.46C16.02 13.815 16.92 11.7 16.92 9.1875Z" fill="#4285F4"/>
                <path d="M9.00001 17.25C11.2275 17.25 13.095 16.515 14.46 15.255L11.7825 13.1775C11.0475 13.6725 10.11 13.9725 9.00001 13.9725C6.85501 13.9725 5.03251 12.525 4.38001 10.575H1.63501V12.705C2.99251 15.3975 5.77501 17.25 9.00001 17.25Z" fill="#34A853"/>
                <path d="M4.38 10.5675C4.215 10.0725 4.1175 9.54749 4.1175 8.99999C4.1175 8.45249 4.215 7.92749 4.38 7.43249V5.30249H1.635C1.0725 6.41249 0.75 7.66499 0.75 8.99999C0.75 10.335 1.0725 11.5875 1.635 12.6975L3.7725 11.0325L4.38 10.5675Z" fill="#FBBC05"/>
                <path d="M9.00001 4.035C10.215 4.035 11.295 4.455 12.1575 5.265L14.52 2.9025C13.0875 1.5675 11.2275 0.75 9.00001 0.75C5.77501 0.75 2.99251 2.6025 1.63501 5.3025L4.38001 7.4325C5.03251 5.4825 6.85501 4.035 9.00001 4.035Z" fill="#EA4335"/>
            </svg>

            <span>Google</span>

        </a>

    </div>

</div>

           
        </div>
    </section>

</main>


<div class="loginx-reset-overlay" id="loginxResetOverlay">
    <div
        class="loginx-reset-card"
        role="dialog"
        aria-modal="true"
        aria-labelledby="loginxResetTitle"
    >
        <div class="loginx-reset-icon">
           <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M20.5833 11.9167H5.41667C4.22005 11.9167 3.25 12.8867 3.25 14.0834V21.6667C3.25 22.8633 4.22005 23.8334 5.41667 23.8334H20.5833C21.78 23.8334 22.75 22.8633 22.75 21.6667V14.0834C22.75 12.8867 21.78 11.9167 20.5833 11.9167Z" stroke="#316828" stroke-width="2.16667"/>
<path d="M7.58325 11.9167V7.58335C7.58325 6.14676 8.15393 4.76901 9.16976 3.75319C10.1856 2.73737 11.5633 2.16669 12.9999 2.16669C14.4365 2.16669 15.8143 2.73737 16.8301 3.75319C17.8459 4.76901 18.4166 6.14676 18.4166 7.58335V11.9167" stroke="#316828" stroke-width="2.16667"/>
</svg>

        </div>

        <h2 class="loginx-reset-title" id="loginxResetTitle">
            Forgot your password?
        </h2>

        <p class="loginx-reset-text">
            No worries! Enter your registered email and we'll send you a
            6-digit reset code.
        </p>

        <label for="loginxResetEmail" class="loginx-reset-label">
            Email address
        </label>

        <div class="loginx-reset-input-wrap">
            <i class="bi bi-envelope loginx-reset-mail"></i>

            <input
                type="email"
                id="loginxResetEmail"
                class="loginx-reset-input"
                placeholder="you@example.com"
            >
        </div>

        <button type="button" class="loginx-reset-button">
            Send reset code
            <i class="bi bi-send ms-2"></i>
        </button>

        <button type="button" class="loginx-back" id="loginxResetClose">
            <i class="bi bi-arrow-left me-1"></i>
            Back to sign in
        </button>
    </div>
</div>


@endsection