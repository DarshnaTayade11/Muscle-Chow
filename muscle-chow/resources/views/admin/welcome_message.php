<?php include('includes/header.php'); ?>


<?php include('includes/sidebar.php'); ?>



<!-- Content wrapper -->
<div class="content-wrapper">
  <!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
      <div class="col-lg-8 mb-4 order-0">
        <div class="card home-card">
          <div class="d-flex align-items-end row">
            <div class="col-sm-7">
              <div class="card-body">
                <h5 class="card-title text-primary">Congratulations Sirsonite! 🎉</h5>
                <p class="mb-4">
                  You have done <span class="fw-bold"><?= $clientCount ?></span> projects today. Check your new badge in
                  your profile.
                </p>

                <a href="<?= base_url(); ?>List" class="btn btn-sm btn-outline-primary">View Badges</a>
              </div>
            </div>
            <div class="col-sm-5 text-center text-sm-left">
              <div class="card-body pb-0 px-0 px-md-4">
                <img
                  src="<?= base_url(); ?>/sneatassets/assets/img/illustrations/man-with-laptop-light.png"
                  height="140"
                  alt="View Badge User"
                  data-app-dark-img="illustrations/man-with-laptop-dark.png"
                  data-app-light-img="illustrations/man-with-laptop-light.png" />
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--</div>-->
      <!--<div class="row">-->
      <div class="col-lg-4 col-md-4 order-1">
        <div class="row">
          <div class="col-lg-6 col-md-12 col-6 mb-4">
            <div class="card home-card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <img
                      src="<?= base_url(); ?>/sneatassets/assets/img/icons/unicons/chart-success.png"
                      alt="chart success"
                      class="rounded" />
                  </div>

                </div>
                <span class="fw-semibold d-block mb-1"><a href="<?= base_url(); ?>List">List of Clients</a></span>

                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> --</small>
              </div>
            </div>
          </div>
          <div class="col-lg-6 col-md-12 col-6 mb-4">
            <div class="card home-card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <img
                      src="<?= base_url(); ?>/sneatassets/assets/img/icons/unicons/wallet-info.png"
                      alt="Credit Card"
                      class="rounded" />
                  </div>

                </div>
                <span class="fw-semibold d-block mb-1"><a href="<?= base_url(); ?>Add-client">Add Clients</a></span>

                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> ---</small>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

  </div>

<div class="container-xxl flex-grow-1 container-p-y">
    <!--<h6 class="pb-1 mb-4 text-muted">Which Domain you want to have a look</h6>-->
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
      <?php

      // Get the current date
      $currentDate = new \DateTime();

      // Prepare an array for sorting
      $pendingDomains = [];
      $expiredDomains = [];

      // Loop through the domains and categorize them
      foreach ($domains as $domain) {
          $renewDate = new \DateTime($domain['renewdate']);
          $interval = $currentDate->diff($renewDate);

          if ($renewDate > $currentDate) {
              // If renewal is within 30 days, mark as "pending"
              if ($interval->days <= 30) {
                  $pendingDomains[] = $domain;
              }
          } else {
              // If the renewal date has passed, mark as "expired"
              $expiredDomains[] = $domain;
          }
      }

      // Sort pending domains by renewal date (earliest first)
      usort($pendingDomains, function ($a, $b) {
          return strtotime($a['renewdate']) - strtotime($b['renewdate']);
      });

      // Display pending domains first
      foreach ($pendingDomains as $domain) { ?>
          <div class="col">
            <div class="card h-100">
              <div class="card-header z"><?= $domain['company'] ?> is going to expire soon</div>
              <img class="card-img-top" src="<?= base_url(); ?>/sneatassets/assets/img/elements/1.jpg" alt="Card image cap" />
              <div class="card-body">
                <h5 class="card-title"><?= $domain['company'] ?></h5>
                <p class="card-text">Domain is about to expire in less than a month.</p>
              </div>
            </div>
          </div>
      <?php }

      // Display expired domains next
      foreach ($expiredDomains as $domain) { ?>
          <!--<div class="col">-->
          <!--  <div class="card h-100">-->
          <!--    <div class="card-header s"><?= $domain['company'] ?> is expired</div>-->
          <!--    <img class="card-img-top" src="<?= base_url(); ?>/sneatassets/assets/img/elements/1.jpg" alt="Card image cap" />-->
          <!--    <div class="card-body">-->
          <!--      <h5 class="card-title"><?= $domain['company'] ?></h5>-->
          <!--      <p class="card-text">This domain has expired and needs immediate attention.</p>-->
          <!--    </div>-->
          <!--  </div>-->
          <!--</div>-->
      <?php } ?>
    </div>
</div>

</div>


<?php include('includes/footer.php'); ?>