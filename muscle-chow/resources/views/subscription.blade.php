@extends('includes.appuser')
@section('content')




<section class="dd-subscription-page">
    <div class="dd-subscription-container">

        <div class="dd-subscription-list">

            <!-- Active plan -->
            <article class="dd-subscription-card">

                <div class="dd-subscription-card-top">
                    <div>
                        <span class="dd-subscription-status dd-subscription-status-active">
                            Active
                        </span>

                        <h2 class="dd-subscription-name">
                         Yellow Fish Curry - Barramundi
                        </h2>

                        <p class="dd-subscription-frequency">
                            week
                        </p>
                    </div>

                    <div class="dd-subscription-price">
                        $89.00
                    </div>
                </div>

                <div class="dd-subscription-info-grid">

                    <div class="dd-subscription-info-box">
                        <div class="dd-subscription-info-icon">
                            <i class="bi bi-calendar3"></i>
                        </div>

                        <div class="dd-subscription-info-copy">
                            <span class="dd-subscription-info-label">
                                Next delivery
                            </span>

                            <strong class="dd-subscription-info-value">
                                9 Aug 2026
                            </strong>
                        </div>
                    </div>

                    <div class="dd-subscription-info-box">
                        <div class="dd-subscription-info-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>

                        <div class="dd-subscription-info-copy">
                            <span class="dd-subscription-info-label">
                                Payment method
                            </span>

                            <strong class="dd-subscription-info-value">
                                UPI • aarav@okhdfc
                            </strong>
                        </div>
                    </div>

                    <div class="dd-subscription-info-box">
                        <div class="dd-subscription-info-icon">
                            <i class="bi bi-truck"></i>
                        </div>

                        <div class="dd-subscription-info-copy">
                            <span class="dd-subscription-info-label">
                                Delivery slot
                            </span>

                            <strong class="dd-subscription-info-value">
                                Mon &amp; Thu, 7–9 AM
                            </strong>
                        </div>
                    </div>

                    <div class="dd-subscription-info-box">
                        <div class="dd-subscription-info-icon">
                            <i class="bi bi-check-lg"></i>
                        </div>

                        <div class="dd-subscription-info-copy">
                            <span class="dd-subscription-info-label">
                                Renews on
                            </span>

                            <strong class="dd-subscription-info-value">
                                1 Sep 2026
                            </strong>
                        </div>
                    </div>

                </div>

                <div class="dd-subscription-actions">
 <button
                        type="button"
                        class="dd-subscription-primary-button"
                      
                    >
                        <i class="bi bi-pen"></i>
                        Manage Subscription
                    </button>

                    <button
                        type="button"
                        class="dd-subscription-primary-button"
                        data-bs-toggle="modal"
                        data-bs-target="#ddPauseSubscriptionModal"
                    >
                        <i class="bi bi-pause"></i>
                        Pause Subscription
                    </button>

                    <button
                        type="button"
                        class="dd-subscription-cancel-button"
                        data-bs-toggle="modal"
                        data-bs-target="#ddCancelSubscriptionModal"
                    >
                        <i class="bi bi-trash3"></i>
                        Cancel
                    </button>

                </div>

            </article>

            <!-- Paused plan -->
            <article class="dd-subscription-card">

                <div class="dd-subscription-card-top">
                    <div>
                        <span class="dd-subscription-status dd-subscription-status-paused">
                            Paused
                        </span>

                        <h2 class="dd-subscription-name">
                           Yellow Fish Curry - Barramundi
                        </h2>

                        <p class="dd-subscription-frequency">
                            week
                        </p>
                    </div>

                    <div class="dd-subscription-price">
                        $89.00
                    </div>
                </div>

                <div class="dd-subscription-info-grid">

                    <div class="dd-subscription-info-box">
                        <div class="dd-subscription-info-icon">
                            <i class="bi bi-calendar3"></i>
                        </div>

                        <div class="dd-subscription-info-copy">
                            <span class="dd-subscription-info-label">
                                Next delivery
                            </span>

                            <strong class="dd-subscription-info-value">
                                9 Aug 2026
                            </strong>
                        </div>
                    </div>

                    <div class="dd-subscription-info-box">
                        <div class="dd-subscription-info-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>

                        <div class="dd-subscription-info-copy">
                            <span class="dd-subscription-info-label">
                                Payment method
                            </span>

                            <strong class="dd-subscription-info-value">
                                UPI • aarav@okhdfc
                            </strong>
                        </div>
                    </div>

                    <div class="dd-subscription-info-box">
                        <div class="dd-subscription-info-icon">
                            <i class="bi bi-truck"></i>
                        </div>

                        <div class="dd-subscription-info-copy">
                            <span class="dd-subscription-info-label">
                                Delivery slot
                            </span>

                            <strong class="dd-subscription-info-value">
                                Mon &amp; Thu, 7–9 AM
                            </strong>
                        </div>
                    </div>

                    <div class="dd-subscription-info-box">
                        <div class="dd-subscription-info-icon">
                            <i class="bi bi-check-lg"></i>
                        </div>

                        <div class="dd-subscription-info-copy">
                            <span class="dd-subscription-info-label">
                                Renews on
                            </span>

                            <strong class="dd-subscription-info-value">
                                1 Sep 2026
                            </strong>
                        </div>
                    </div>

                </div>

                <div class="dd-subscription-actions">

                    <button
                        type="button"
                        class="dd-subscription-primary-button dd-subscription-resume-button"
                    >
                        <i class="bi bi-play-fill"></i>
                        Resume Now
                    </button>

                    <button
                        type="button"
                        class="dd-subscription-cancel-button"
                        data-bs-toggle="modal"
                        data-bs-target="#ddCancelSubscriptionModal"
                    >
                        <i class="bi bi-trash3"></i>
                        Cancel
                    </button>

                </div>

            </article>

        </div>

    </div>
</section>

<!-- Pause modal -->
<div
    class="modal fade dd-subscription-modal"
    id="ddPauseSubscriptionModal"
    tabindex="-1"
    aria-labelledby="ddPauseSubscriptionTitle"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <button
                type="button"
                class="dd-subscription-modal-close"
                data-bs-dismiss="modal"
                aria-label="Close"
            >
                <i class="bi bi-x"></i>
            </button>

            <div class="dd-subscription-modal-icon dd-subscription-modal-icon-pause">
                <i class="bi bi-pause-fill"></i>
            </div>

            <h2
                class="dd-subscription-modal-title"
                id="ddPauseSubscriptionTitle"
            >
                Pause subscription
            </h2>

            <p class="dd-subscription-modal-description">
                Skip deliveries for a while. You won't be billed while paused.
            </p>

            <div class="dd-subscription-week-options">

                <label class="dd-subscription-week-label">
                    <input
                        type="radio"
                        name="dd_pause_period"
                        class="dd-subscription-week-radio"
                        value="1"
                    >

                    <span class="dd-subscription-week-box">
                        1 week
                    </span>
                </label>

                <label class="dd-subscription-week-label">
                    <input
                        type="radio"
                        name="dd_pause_period"
                        class="dd-subscription-week-radio"
                        value="2"
                    >

                    <span class="dd-subscription-week-box">
                        2 weeks
                    </span>
                </label>

                <label class="dd-subscription-week-label">
                    <input
                        type="radio"
                        name="dd_pause_period"
                        class="dd-subscription-week-radio"
                        value="4"
                        checked
                    >

                    <span class="dd-subscription-week-box">
                        4 weeks
                    </span>
                </label>

            </div>

            <button
                type="button"
                class="dd-subscription-modal-main-button"
            >
                Pause for 4 weeks
            </button>

            <button
                type="button"
                class="dd-subscription-modal-secondary-button"
                data-bs-dismiss="modal"
            >
                Keep it active
            </button>

        </div>
    </div>
</div>

<!-- Cancel modal -->
<div
    class="modal fade dd-subscription-modal"
    id="ddCancelSubscriptionModal"
    tabindex="-1"
    aria-labelledby="ddCancelSubscriptionTitle"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <button
                type="button"
                class="dd-subscription-modal-close"
                data-bs-dismiss="modal"
                aria-label="Close"
            >
                <i class="bi bi-x"></i>
            </button>

            <div class="dd-subscription-modal-icon dd-subscription-modal-icon-cancel">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>

            <h2
                class="dd-subscription-modal-title"
                id="ddCancelSubscriptionTitle"
            >
                Cancel subscription?
            </h2>

            <p class="dd-subscription-modal-description">
                You'll keep access until 1 Sep 2026. You can reactivate anytime—
                pausing keeps your plan price locked.
            </p>

            <button
                type="button"
                class="dd-subscription-modal-main-button dd-subscription-modal-danger-button"
            >
                Yes cancel plan
            </button>

            <button
                type="button"
                class="dd-subscription-modal-secondary-button"
                data-bs-dismiss="modal"
            >
                Never remind
            </button>

        </div>
    </div>
</div>


@endsection