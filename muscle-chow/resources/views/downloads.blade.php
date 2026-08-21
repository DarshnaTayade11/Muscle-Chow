@extends('includes.appuser')

@section('content')



<body class="invoicex9-page">
  <main class="invoicex9-shell">

    <header class="invoicex9-header">
      <h1 class="invoicex9-title">Invoice Downloads</h1>
      <p class="invoicex9-subtitle">Download your billing history as PDF</p>
    </header>

    <section class="invoicex9-toolbar">
      <span class="invoicex9-count">6 invoices available</span>

      <button class="invoicex9-download-all" id="invoicex9-download-all" type="button">
        <span class="invoicex9-download-all-icon">↓</span>
        <span>Download all</span>
      </button>
    </section>

    <section class="invoicex9-list" aria-label="Invoice list">

      <button class="invoicex9-item-button" type="button" data-invoice="INV-2026-024">
        <article class="invoicex9-item">
          <div class="invoicex9-icon-box">
            <svg class="invoicex9-doc-icon" viewBox="0 0 24 24" aria-hidden="true">
              <rect x="5" y="3" width="14" height="18" rx="2"></rect>
              <line x1="8" y1="8" x2="16" y2="8"></line>
              <line x1="8" y1="12" x2="16" y2="12"></line>
              <line x1="8" y1="16" x2="13" y2="16"></line>
            </svg>
          </div>

          <div class="invoicex9-main-info">
            <strong class="invoicex9-number">INV-2026-024</strong>
            <span class="invoicex9-period">Jul 18–24, 2026</span>
          </div>

          <div class="invoicex9-price-info">
            <strong class="invoicex9-amount">$89.00</strong>
            <span class="invoicex9-date">24 Jul 2026</span>
          </div>

          <div class="invoicex9-badge-wrap">
            <span class="invoicex9-badge invoicex9-badge-subscription">Subscription</span>
          </div>
        </article>
      </button>

      <button class="invoicex9-item-button" type="button" data-invoice="INV-2026-023">
        <article class="invoicex9-item">
          <div class="invoicex9-icon-box">
            <svg class="invoicex9-doc-icon" viewBox="0 0 24 24" aria-hidden="true">
              <rect x="5" y="3" width="14" height="18" rx="2"></rect>
              <line x1="8" y1="8" x2="16" y2="8"></line>
              <line x1="8" y1="12" x2="16" y2="12"></line>
              <line x1="8" y1="16" x2="13" y2="16"></line>
            </svg>
          </div>

          <div class="invoicex9-main-info">
            <strong class="invoicex9-number">INV-2026-023</strong>
            <span class="invoicex9-period">Jul 11–17, 2026</span>
          </div>

          <div class="invoicex9-price-info">
            <strong class="invoicex9-amount">$89.00</strong>
            <span class="invoicex9-date">17 Jul 2026</span>
          </div>

          <div class="invoicex9-badge-wrap">
            <span class="invoicex9-badge invoicex9-badge-subscription">Subscription</span>
          </div>
        </article>
      </button>

      <button class="invoicex9-item-button" type="button" data-invoice="INV-2026-022">
        <article class="invoicex9-item">
          <div class="invoicex9-icon-box">
            <svg class="invoicex9-doc-icon" viewBox="0 0 24 24" aria-hidden="true">
              <rect x="5" y="3" width="14" height="18" rx="2"></rect>
              <line x1="8" y1="8" x2="16" y2="8"></line>
              <line x1="8" y1="12" x2="16" y2="12"></line>
              <line x1="8" y1="16" x2="13" y2="16"></line>
            </svg>
          </div>

          <div class="invoicex9-main-info">
            <strong class="invoicex9-number">INV-2026-022</strong>
            <span class="invoicex9-period">Jul 4–10, 2026</span>
          </div>

          <div class="invoicex9-price-info">
            <strong class="invoicex9-amount">$89.00</strong>
            <span class="invoicex9-date">10 Jul 2026</span>
          </div>

          <div class="invoicex9-badge-wrap">
            <span class="invoicex9-badge invoicex9-badge-subscription">Subscription</span>
          </div>
        </article>
      </button>

      <button class="invoicex9-item-button" type="button" data-invoice="INV-2026-021">
        <article class="invoicex9-item">
          <div class="invoicex9-icon-box">
            <svg class="invoicex9-doc-icon" viewBox="0 0 24 24" aria-hidden="true">
              <rect x="5" y="3" width="14" height="18" rx="2"></rect>
              <line x1="8" y1="8" x2="16" y2="8"></line>
              <line x1="8" y1="12" x2="16" y2="12"></line>
              <line x1="8" y1="16" x2="13" y2="16"></line>
            </svg>
          </div>

          <div class="invoicex9-main-info">
            <strong class="invoicex9-number">INV-2026-021</strong>
            <span class="invoicex9-period">Jun 27–Jul 3, 2026</span>
          </div>

          <div class="invoicex9-price-info">
            <strong class="invoicex9-amount">$89.00</strong>
            <span class="invoicex9-date">3 Jul 2026</span>
          </div>

          <div class="invoicex9-badge-wrap">
            <span class="invoicex9-badge invoicex9-badge-subscription">Subscription</span>
          </div>
        </article>
      </button>

      <button class="invoicex9-item-button" type="button" data-invoice="INV-2026-020">
        <article class="invoicex9-item">
          <div class="invoicex9-icon-box">
            <svg class="invoicex9-doc-icon" viewBox="0 0 24 24" aria-hidden="true">
              <rect x="5" y="3" width="14" height="18" rx="2"></rect>
              <line x1="8" y1="8" x2="16" y2="8"></line>
              <line x1="8" y1="12" x2="16" y2="12"></line>
              <line x1="8" y1="16" x2="13" y2="16"></line>
            </svg>
          </div>

          <div class="invoicex9-main-info">
            <strong class="invoicex9-number">INV-2026-020</strong>
            <span class="invoicex9-period">Jun 20–26, 2026</span>
          </div>

          <div class="invoicex9-price-info">
            <strong class="invoicex9-amount">$89.00</strong>
            <span class="invoicex9-date">26 Jun 2026</span>
          </div>

          <div class="invoicex9-badge-wrap">
            <span class="invoicex9-badge invoicex9-badge-subscription">Subscription</span>
          </div>
        </article>
      </button>

      <button class="invoicex9-item-button" type="button" data-invoice="INV-2026-019">
        <article class="invoicex9-item">
          <div class="invoicex9-icon-box">
            <svg class="invoicex9-doc-icon" viewBox="0 0 24 24" aria-hidden="true">
              <rect x="5" y="3" width="14" height="18" rx="2"></rect>
              <line x1="8" y1="8" x2="16" y2="8"></line>
              <line x1="8" y1="12" x2="16" y2="12"></line>
              <line x1="8" y1="16" x2="13" y2="16"></line>
            </svg>
          </div>

          <div class="invoicex9-main-info">
            <strong class="invoicex9-number">INV-2026-019</strong>
            <span class="invoicex9-period">One-time order</span>
          </div>

          <div class="invoicex9-price-info">
            <strong class="invoicex9-amount">$42.00</strong>
            <span class="invoicex9-date">19 Jun 2026</span>
          </div>

          <div class="invoicex9-badge-wrap">
            <span class="invoicex9-badge invoicex9-badge-order">Order</span>
          </div>
        </article>
      </button>

    </section>

    <div class="invoicex9-toast" id="invoicex9-toast" role="status" aria-live="polite"></div>
  </main>

  
   

@endsection