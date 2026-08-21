@extends('includes.app')
@section('content')
<main class="mc-register-wrapper sectionspacing">
    <div class="container-fluid p-0">
        <div class="row g-0">

            <!-- Left Image Section -->
            <div class="col-12 col-lg-6">
                <section class="mc-register-image-section">

                    <img
                        src="{{ asset('assets/img/create-login.png') }}"
                        alt="Create Account"
                        class="mc-register-main-image">

                    <div class="mc-register-image-overlay"></div>

                    <div class="mc-register-image-frame">
                        <h1 class="mc-register-brand">
                            Muscle Chow
                        </h1>

                        <p class="mc-register-image-caption">
                            Optimized Fuel for the<br>
                            High-Performer.
                        </p>
                    </div>

                </section>
            </div>

            <!-- Right Form Section -->
            <div class="col-12 col-lg-6">
                <section
                    class="mc-register-form-section d-flex align-items-center justify-content-center">
                    <div class="mc-register-form-container">

                        <h2 class="mc-register-title">
                            Create an Account
                        </h2>

                        <p class="mc-register-description">
                            Start your journey to professional nutrition
                            and peak performance.
                        </p>

                        <form
                            id="mcRegisterForm"
                            action="#"
                            method="post"
                            novalidate>

                            <!-- Username -->
                            <div class="mc-register-field-group">
                                <label
                                    for="mcRegisterUsername"
                                    class="mc-register-label">
                                    Username*
                                </label>

                                <input
                                    type="text"
                                    class="form-control mc-register-input"
                                    id="mcRegisterUsername"
                                    name="username"
                                    placeholder="EliteAthlete_99"
                                    autocomplete="username"
                                    required>
                            </div>

                            <!-- Email -->
                            <div class="mc-register-field-group">
                                <label
                                    for="mcRegisterEmail"
                                    class="mc-register-label">
                                    Email*
                                </label>

                                <input
                                    type="email"
                                    class="form-control mc-register-input"
                                    id="mcRegisterEmail"
                                    name="email"
                                    placeholder="performance@musclechow.com"
                                    autocomplete="email"
                                    required>
                            </div>

                            <!-- Password Row -->
                            <div class="row g-3">

                                <!-- Password -->
                                <div class="col-12 col-sm-6">
                                    <div class="mc-register-field-group">
                                        <label
                                            for="mcRegisterPassword"
                                            class="mc-register-label">
                                            Password*
                                        </label>

                                        <div class="mc-register-password-wrapper">
                                            <input
                                                type="password"
                                                class="form-control mc-register-input mc-register-password-input"
                                                id="mcRegisterPassword"
                                                name="password"
                                                placeholder="••••••••"
                                                autocomplete="new-password"
                                                required>

                                            <button
                                                type="button"
                                                class="btn mc-register-password-button"
                                                data-password-target="mcRegisterPassword"
                                                aria-label="Show password"
                                                title="Show password">
                                                <i
                                                    class="bi bi-eye mc-register-password-icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Repeat Password -->
                                <div class="col-12 col-sm-6">
                                    <div class="mc-register-field-group">
                                        <label
                                            for="mcRegisterRepeatPassword"
                                            class="mc-register-label">
                                            Repeat Password*
                                        </label>

                                        <div class="mc-register-password-wrapper">
                                            <input
                                                type="password"
                                                class="form-control mc-register-input mc-register-password-input"
                                                id="mcRegisterRepeatPassword"
                                                name="password_confirmation"
                                                placeholder="••••••••"
                                                autocomplete="new-password"
                                                required>

                                            <button
                                                type="button"
                                                class="btn mc-register-password-button"
                                                data-password-target="mcRegisterRepeatPassword"
                                                aria-label="Show repeat password"
                                                title="Show repeat password">
                                                <i
                                                    class="bi bi-eye mc-register-password-icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Register Button -->
                            <button
                                type="submit"
                                class="btn mc-register-submit-button">
                                Register
                            </button>

                            <!-- Login Link -->
                            <div class="mc-register-login-area">
                                <p class="mc-register-login-text">
                                    Already have an account?

                                    <a href="{{('login') }}" class="mc-register-login-link">
                                        Log In
                                    </a>
                                </p>
                            </div>

                        </form>

                    </div>
                </section>
            </div>

        </div>
    </div>
</main>


@endsection