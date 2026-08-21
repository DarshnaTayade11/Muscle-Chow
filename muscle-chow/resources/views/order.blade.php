@extends('includes.appuser')
@section('content')

<section class="gg-orders-page">
    <div class="gg-orders-shell">

        <div class="gg-orders-table-wrap">
            <table class="gg-orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>#48291</td>
                        <td>Oct 24, 2024</td>
                        <td>
                            <span class="gg-orders-status gg-orders-status-processing">
                                Processing
                            </span>
                        </td>
                        <td>$142.50</td>
                        <td>
                            <a href="order-detail" class="gg-orders-link">View Details</a>
                        </td>
                    </tr>

                    <tr>
                        <td>#48215</td>
                        <td>Oct 17, 2024</td>
                        <td>
                            <span class="gg-orders-status gg-orders-status-delivered">
                                Delivered
                            </span>
                        </td>
                        <td>$128.00</td>
                        <td>
                            <a href="#" class="gg-orders-link">View Details</a>
                        </td>
                    </tr>

                    <tr>
                        <td>#47982</td>
                        <td>Oct 10, 2024</td>
                        <td>
                            <span class="gg-orders-status gg-orders-status-shipped">
                                Shipped
                            </span>
                        </td>
                        <td>$156.20</td>
                        <td>
                            <a href="#" class="gg-orders-link">View Details</a>
                        </td>
                    </tr>

                    <tr>
                        <td>#47851</td>
                        <td>Oct 03, 2024</td>
                        <td>
                            <span class="gg-orders-status gg-orders-status-delivered">
                                Delivered
                            </span>
                        </td>
                        <td>$128.00</td>
                        <td>
                            <a href="#" class="gg-orders-link">View Details</a>
                        </td>
                    </tr>

                    <tr>
                        <td>#47712</td>
                        <td>Sep 26, 2024</td>
                        <td>
                            <span class="gg-orders-status gg-orders-status-delivered">
                                Delivered
                            </span>
                        </td>
                        <td>$135.50</td>
                        <td>
                            <a href="#" class="gg-orders-link">View Details</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="gg-orders-stats">

            <article class="gg-orders-stat-card">
                <i class="bi bi-fork-knife gg-orders-stat-icon"></i>
                <p class="gg-orders-stat-number">128</p>
                <p class="gg-orders-stat-label">
                    Meals Delivered This<br>Year
                </p>
            </article>

            <article class="gg-orders-stat-card gg-orders-stat-card-light">
                <i class="bi bi-piggy-bank gg-orders-stat-icon"></i>
                <p class="gg-orders-stat-number">$42.00</p>
                <p class="gg-orders-stat-label">
                    Saved With Subscription
                </p>
            </article>

            <article class="gg-orders-stat-card">
                <i class="bi bi-patch-check gg-orders-stat-icon"></i>
                <p class="gg-orders-stat-number">94%</p>
                <p class="gg-orders-stat-label">
                    Meal Completion Rate
                </p>
                <i class="bi bi-tools gg-orders-stat-bg-icon"></i>
            </article>

        </div>

    </div>
</section>

@endsection