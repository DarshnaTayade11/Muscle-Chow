@extends('includes.appuser')
@section('content')

<section class="ff-address-page">
    <div class="ff-address-shell">

        <div class="ff-address-top">
            <div>
                <h1 class="ff-address-heading">Manage Addresses</h1>
                <p class="ff-address-subtitle">
                    Keep your delivery points up to date to ensure your high-performance meals reach you exactly where you need them.
                </p>
            </div>

            <button type="button"
                    class="ff-address-add-button"
                    data-bs-toggle="modal"
                    data-bs-target="#add-address">
                <i class="bi bi-plus-lg me-1"></i>
                Add New Address
            </button>
        </div>

        <section class="ff-address-section">
            <h2 class="ff-address-section-title">
                <i class="bi bi-truck"></i>
                <span>Shipping Addresses</span>
            </h2>

            <div class="ff-address-grid">

                <article class="ff-address-card">
                    <span class="ff-address-card-badge">Default: Home</span>
                    <i class="bi bi-house-door ff-address-card-icon"></i>

                    <h3 class="ff-address-card-name">Shital Sirsonite</h3>

                    <p class="ff-address-card-copy">
                        124 Performance Way<br>
                        Suite 405, Athletics Park<br>
                        San Francisco, CA 94103<br>
                        +1 (555) 892-4012
                    </p>

                    <div class="ff-address-card-actions">
                        <button type="button"
                                class="ff-address-action-button"
                                data-bs-toggle="modal"
                                data-bs-target="#edit-address">
                            <i class="bi bi-pencil"></i>
                            Edit
                        </button>

                        <button type="button"
                                class="ff-address-action-button ff-address-action-button-delete">
                            <i class="bi bi-trash3"></i>
                            Remove
                        </button>
                    </div>
                </article>

                <article class="ff-address-card">
                    <span class="ff-address-card-badge ff-address-card-badge-office">
                        Office / Gym
                    </span>

                    <i class="bi bi-arrows-angle-contract ff-address-card-icon"></i>

                    <h3 class="ff-address-card-name">Shital Sirsonite</h3>

                    <p class="ff-address-card-copy">
                        Alpha Performance Center<br>
                        89 Iron Avenue<br>
                        San Francisco, CA 94107<br>
                        +1 (555) 892-4012
                    </p>

                    <div class="ff-address-card-actions">
                        <button type="button"
                                class="ff-address-action-button"
                                data-bs-toggle="modal"
                                data-bs-target="#edit-address">
                            <i class="bi bi-pencil"></i>
                            Edit
                        </button>

                        <button type="button"
                                class="ff-address-action-button ff-address-action-button-delete">
                            <i class="bi bi-trash3"></i>
                            Remove
                        </button>
                    </div>
                </article>

            </div>
        </section>

        <section class="ff-address-billing-card">
            <h2 class="ff-address-billing-title">
                <i class="bi bi-credit-card"></i>
                <span>Billing Address</span>
            </h2>

            <div class="ff-address-same-row">
                <input type="checkbox"
                       class="ff-address-same-checkbox"
                       id="ffSameAddress"
                       checked>

                <label for="ffSameAddress">
                    Same as shipping address
                </label>
            </div>

            <p class="ff-address-profile-label">Current Billing Profile</p>

            <p class="ff-address-profile-copy">
                Shital Sirsonite<br>
                124 Performance Way, Suite 405<br>
                San Francisco, CA 94103
            </p>
        </section>

    </div>
</section>



@endsection