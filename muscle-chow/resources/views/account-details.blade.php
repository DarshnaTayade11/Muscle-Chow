@extends('includes.appuser')
@section('content')


<section class="pp-account-page">
    <div class="pp-account-shell">

        <form>

            <div class="pp-account-card">

                <section>
                    <h2 class="pp-account-section-title">
                        <i class="bi bi-person-badge"></i>
                        <span>Personal Information</span>
                    </h2>

                    <div class="pp-account-grid">

                        <div class="pp-account-field">
                            <label for="ppFirstName" class="pp-account-label">
                                First name*
                            </label>

                            <input
                                type="text"
                                id="ppFirstName"
                                name="first_name"
                                class="pp-account-input"
                                value=""
                                required
                            >
                        </div>

                        <div class="pp-account-field">
                            <label for="ppLastName" class="pp-account-label">
                                Last name*
                            </label>

                            <input
                                type="text"
                                id="ppLastName"
                                name="last_name"
                                class="pp-account-input"
                                value=""
                                required
                            >
                        </div>

                        <div class="pp-account-field pp-account-field-full">
                            <label for="ppDisplayName" class="pp-account-label">
                                Display name*
                            </label>

                            <input
                                type="text"
                                id="ppDisplayName"
                                name="display_name"
                                class="pp-account-input"
                                value=""
                                required
                            >

                            <small class="pp-account-help">
                                This will be how your name will be displayed in the account section and in reviews.
                            </small>
                        </div>

                        <div class="pp-account-field pp-account-field-full">
                            <label for="ppEmail" class="pp-account-label">
                                Email address*
                            </label>

                            <input
                                type="email"
                                id="ppEmail"
                                name="email"
                                class="pp-account-input"
                                value=""
                                required
                            >
                        </div>

                    </div>
                </section>

                <div class="pp-account-divider"></div>

                <section>
                    <h2 class="pp-account-section-title">
                        <i class="bi bi-arrow-repeat"></i>
                        <span>Password Change</span>
                    </h2>

                    <div class="pp-account-password-grid">

                        <div class="pp-account-field">
                            <label for="ppCurrentPassword" class="pp-account-label">
                                Current password
                            </label>

                            <input
                                type="password"
                                id="ppCurrentPassword"
                                name="current_password"
                                class="pp-account-input"
                                placeholder="leave blank to leave unchanged"
                            >
                        </div>

                        <div class="pp-account-field">
                            <label for="ppNewPassword" class="pp-account-label">
                                New password
                            </label>

                            <input
                                type="password"
                                id="ppNewPassword"
                                name="new_password"
                                class="pp-account-input"
                                placeholder="leave blank to leave unchanged"
                            >
                        </div>

                        <div class="pp-account-field">
                            <label for="ppConfirmPassword" class="pp-account-label">
                                Confirm new password
                            </label>

                            <input
                                type="password"
                                id="ppConfirmPassword"
                                name="new_password_confirmation"
                                class="pp-account-input"
                            >
                        </div>

                    </div>
                </section>

            </div>

            <div class="pp-account-actions">
                <button type="submit" class="pp-account-save">
                    Save Changes
                </button>
            </div>

        </form>

    </div>
</section>


    


@endsection