<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
$pageTitle = "3D Custom Architectural Plaque & Signage Configurator - Pixel Laser Prints";
$pageDescription = "Design your custom 3D laser-cut architectural house number plaque or business signage in real time. Crafted in Charlottetown, PEI, Canada.";
// Set to true when ready to accept live online orders from the 3D configurator
$plaqueOrderingEnabled = false;
include '../includes/header.php';
?>

<!-- Official HelcimPay.js Script -->
<script type="text/javascript" src="https://secure.helcim.app/helcim-pay/services/start.js"></script>

<!-- Architectural Fonts for Live Selector Preview & 3D Extrusion -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@700&family=Montserrat:wght@700&display=swap" rel="stylesheet">

<!-- Three.js ES Module Import Map -->
<script type="importmap">
{
  "imports": {
    "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js",
    "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"
  }
}
</script>

<style>
  body {
    background-color: #000000 !important;
  }

  .plaque-config-page {
    background: #000000;
    min-height: 100vh;
    padding-top: 180px;
    padding-bottom: 64px;
    color: #f8fafc;
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
  }

  @media (max-width: 991.98px) {
    .plaque-config-page {
      padding-top: 135px;
    }
  }

  .plaque-badge-pei {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #e2e8f0;
    padding: 6px 16px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.4px;
    backdrop-filter: blur(8px);
  }

  .viewer-sticky-wrap {
    position: sticky;
    top: 24px;
  }

  .viewer-card {
    background: #191816;
    border: 1px solid rgba(255, 255, 255, 0.10);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.75);
  }

  #plaque-canvas-container {
    position: relative;
    width: 100%;
    height: 510px;
    background: #f3f3f1;
    cursor: grab;
    overflow: hidden;
  }

  #plaque-canvas-container:active {
    cursor: grabbing;
  }

  .viewer-overlay-top {
    position: absolute;
    top: 16px;
    left: 16px;
    right: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    pointer-events: none;
    z-index: 5;
    flex-wrap: wrap;
    gap: 8px;
  }

  .viewer-overlay-top > * {
    pointer-events: auto;
  }

  .viewer-overlay-bottom {
    position: absolute;
    bottom: 16px;
    left: 16px;
    right: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    pointer-events: none;
    z-index: 5;
    flex-wrap: wrap;
    gap: 10px;
  }

  .viewer-overlay-bottom > * {
    pointer-events: auto;
  }

  .viewer-rect-badge {
    display: inline-flex;
    align-items: center;
    background: #333333;
    color: #ffffff;
    border-radius: 7px;
    padding: 7px 14px;
    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.2;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
  }

  .cam-rect-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }

  .cam-rect-btn {
    background: #333333;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 7px;
    padding: 8px 14px;
    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.2;
    cursor: pointer;
    transition: background 0.18s ease, border-color 0.18s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
  }

  .cam-rect-btn:hover {
    background: #424242;
  }

  .cam-rect-btn.active {
    background: #242424;
    border-color: rgba(245, 184, 0, 0.7);
  }

  .viewer-footer-bar {
    background: #191816;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    padding: 14px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }

  .viewer-footer-caption {
    color: #a8a29e;
    font-size: 0.85rem;
    font-weight: 400;
  }

  .viewer-mode-group {
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .viewer-mode-btn {
    background: #22201d;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 8px;
    padding: 9px 18px;
    font-size: 0.82rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.18s ease;
  }

  .viewer-mode-btn:hover {
    border-color: rgba(255, 255, 255, 0.28);
  }

  .viewer-mode-btn.active {
    background: #f5b800;
    color: #111111;
    border-color: #f5b800;
  }

  .plaque-price-card {
    max-width: 290px;
    margin: 18px auto 0;
    padding: 14px 26px;
    background: #191816;
    border: 1px solid rgba(255, 255, 255, 0.10);
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
  }

  .plaque-price-label {
    color: #d6d3d1;
    font-size: 0.84rem;
    font-weight: 500;
    margin-bottom: 3px;
  }

  .plaque-price-value {
    color: #f5b800;
    font-size: 1.48rem;
    font-weight: 800;
    letter-spacing: 0.01em;
    line-height: 1.2;
  }

  .plaque-price-breakdown {
    color: #a8a29e;
    font-size: 0.72rem;
    margin-top: 5px;
    line-height: 1.3;
  }

  .cp-quote-banner {
    background: rgba(245, 184, 0, 0.08);
    border: 1px solid rgba(245, 184, 0, 0.32);
    border-radius: 8px;
    padding: 9px 11px;
    margin-top: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  .cp-quote-service {
    color: #f5f5f4;
    font-size: 0.78rem;
    font-weight: 600;
    line-height: 1.25;
  }

  .cp-quote-eta {
    color: #a8a29e;
    font-size: 0.7rem;
  }

  .cp-quote-rate {
    color: #f5b800;
    font-size: 0.9rem;
    font-weight: 800;
    white-space: nowrap;
  }

  /* ─── 4-Step Studio Right Panel Card ────────────────────────────────── */
  .design-panel-card {
    background: linear-gradient(160deg, rgba(15, 23, 42, 0.9), rgba(11, 16, 30, 0.95));
    border: 1px solid rgba(255, 255, 255, 0.11);
    border-radius: 24px;
    padding: 0;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    backdrop-filter: blur(14px);
    box-shadow: 0 24px 50px -15px rgba(0, 0, 0, 0.65);
  }

  .studio-stepper {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 6px;
    background: rgba(9, 13, 24, 0.72);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    padding: 10px 12px;
  }

  .studio-step-tab {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    background: rgba(30, 41, 59, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 12px;
    padding: 8px 6px;
    color: #94a3b8;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    user-select: none;
  }

  .studio-step-tab:hover {
    color: #e2e8f0;
    border-color: rgba(96, 165, 250, 0.4);
    background: rgba(30, 41, 59, 0.7);
  }

  .studio-step-tab .step-num {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.68rem;
    font-weight: 700;
    background: rgba(148, 163, 184, 0.16);
    color: #cbd5e1;
    flex-shrink: 0;
    transition: all 0.2s ease;
  }

  .studio-step-tab.visited .step-num {
    background: rgba(56, 189, 248, 0.22);
    color: #7dd3fc;
  }

  .studio-step-tab.active {
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.24), rgba(14, 165, 233, 0.18));
    border-color: #3b82f6;
    color: #ffffff;
    box-shadow: 0 4px 14px -4px rgba(59, 130, 246, 0.45);
  }

  .studio-step-tab.active .step-num {
    background: #3b82f6;
    color: #ffffff;
    box-shadow: 0 0 8px rgba(59, 130, 246, 0.7);
  }

  .studio-step-tab.active::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 20%;
    right: 20%;
    height: 2px;
    background: linear-gradient(90deg, #38bdf8, #3b82f6);
    border-radius: 999px;
    box-shadow: 0 0 8px rgba(56, 189, 248, 0.75);
  }

  .studio-alert-slot {
    padding: 0 22px;
  }

  .studio-alert-slot .alert {
    margin-top: 14px;
    margin-bottom: 0 !important;
  }

  .studio-step-body {
    padding: 20px 22px;
  }

  .studio-step-pane {
    animation: stepFadeIn 0.2s ease-out;
  }

  @keyframes stepFadeIn {
    from {
      opacity: 0;
      transform: translateY(5px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .studio-step-footer {
    background: rgba(9, 13, 24, 0.85);
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    padding: 14px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
  }

  .btn-step-prev {
    background: rgba(30, 41, 59, 0.65);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #cbd5e1;
    border-radius: 12px;
    padding: 9px 15px;
    font-size: 0.82rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .btn-step-prev:hover {
    background: rgba(51, 65, 85, 0.85);
    color: #ffffff;
    border-color: rgba(255, 255, 255, 0.25);
  }

  .btn-step-next {
    background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);
    border: none;
    color: #ffffff;
    border-radius: 12px;
    padding: 10px 18px;
    font-size: 0.84rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 8px 20px -6px rgba(37, 99, 235, 0.55);
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .btn-step-next:hover {
    transform: translateY(-1px);
    background: linear-gradient(135deg, #3b82f6 0%, #0ea5e9 100%);
    color: #ffffff;
  }

  .config-section-label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #94a3b8;
    font-weight: 700;
    margin-bottom: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .type-segmented-pill {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    background: rgba(9, 13, 24, 0.65);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
    padding: 5px;
  }

  .type-segmented-pill .choice-tile {
    padding: 10px 12px;
    border-radius: 10px;
    border-color: transparent;
    background: transparent;
  }

  .type-segmented-pill .choice-tile:hover {
    background: rgba(30, 41, 59, 0.65);
    border-color: rgba(96, 165, 250, 0.3);
  }

  .type-segmented-pill .choice-tile.active {
    background: rgba(37, 99, 235, 0.22);
    border-color: #3b82f6;
  }

  .choice-tile {
    background: rgba(30, 41, 59, 0.65);
    border: 1.5px solid rgba(255, 255, 255, 0.1);
    border-radius: 14px;
    padding: 12px 14px;
    color: #e2e8f0;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: left;
    position: relative;
  }

  .choice-tile:hover {
    border-color: rgba(96, 165, 250, 0.5);
    background: rgba(30, 41, 59, 0.9);
  }

  .choice-tile.active {
    border-color: #3b82f6;
    background: rgba(37, 99, 235, 0.16);
    box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.4);
  }

  .acm-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
  }

  .acrylic-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }

  .sintra-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }

  .standoff-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
  }

  .swatch-tile-compact {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
  }

  .swatch-single {
    display: inline-block;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid rgba(255, 255, 255, 0.28);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.45);
    flex-shrink: 0;
    margin-bottom: 0;
  }

  .materials-live-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(15, 23, 42, 0.8);
    border: 1px solid rgba(56, 189, 248, 0.24);
    border-radius: 12px;
    padding: 8px 12px;
    font-size: 0.75rem;
    color: #cbd5e1;
    margin-bottom: 14px;
  }

  .sintra-selector-muted {
    opacity: 0.78;
    transition: opacity 0.2s ease;
  }

  .assembly-legend-pill {
    position: absolute;
    top: 56px;
    right: 16px;
    background: rgba(15, 23, 42, 0.88);
    border: 1px solid rgba(56, 189, 248, 0.35);
    color: #e2e8f0;
    padding: 6px 12px;
    border-radius: 10px;
    font-size: 0.72rem;
    font-weight: 500;
    backdrop-filter: blur(10px);
    z-index: 5;
    pointer-events: none;
    max-width: calc(100% - 32px);
  }

  .construction-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }

  .font-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }

  .font-tile-compact {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
  }

  .font-preview-sample {
    font-size: 1.45rem;
    line-height: 1;
    color: #f8fafc;
    letter-spacing: 1px;
    margin-bottom: 0;
    flex-shrink: 0;
  }

  /* Step 3: Proportional 2-Column Size Grid + Craft Highlights */
  .size-grid-studio {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }

  .size-grid-studio .choice-tile[data-size="vertical"] {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    text-align: left;
  }

  .size-ratio-wrap {
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 6px;
  }

  .size-grid-studio .choice-tile[data-size="vertical"] .size-ratio-wrap {
    margin-bottom: 0;
    height: 36px;
    width: 32px;
  }

  .size-ratio-box {
    border: 1.5px solid rgba(148, 163, 184, 0.55);
    background: rgba(15, 23, 42, 0.65);
    border-radius: 3px;
    transition: all 0.2s ease;
  }

  .choice-tile.active .size-ratio-box {
    border-color: #38bdf8;
    background: rgba(56, 189, 248, 0.2);
    box-shadow: 0 0 10px rgba(56, 189, 248, 0.35);
  }

  .craft-highlights-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 14px;
  }

  .craft-highlight-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(15, 23, 42, 0.65);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    padding: 9px 11px;
    font-size: 0.72rem;
    color: #cbd5e1;
  }

  .delivery-toggle-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }

  .shipping-fields-panel {
    animation: fadeInSlide 0.25s ease-out;
  }

  @keyframes fadeInSlide {
    from {
      opacity: 0;
      transform: translateY(-6px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .precheckout-summary-card {
    background: rgba(15, 23, 42, 0.72);
    border: 1px solid rgba(59, 130, 246, 0.25);
    border-radius: 14px;
    padding: 12px 14px;
    margin-bottom: 14px;
  }

  @media (max-width: 575.98px) {
    .studio-step-tab {
      font-size: 0.72rem;
      padding: 7px 4px;
      gap: 4px;
    }
    .studio-step-tab .step-num {
      width: 18px;
      height: 18px;
      font-size: 0.64rem;
    }
    .studio-step-body {
      padding: 16px;
    }
    .studio-step-footer {
      padding: 12px 16px;
    }
    .acm-grid,
    .standoff-grid {
      grid-template-columns: 1fr 1fr;
    }
    .delivery-toggle-grid,
    .type-segmented-pill,
    .craft-highlights-grid,
    .font-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 479.98px) {
    .construction-grid {
      grid-template-columns: 1fr;
    }
  }

  .config-input {
    background: rgba(15, 23, 42, 0.9) !important;
    border: 1.5px solid rgba(255, 255, 255, 0.14) !important;
    color: #ffffff !important;
    border-radius: 12px !important;
    padding: 10px 13px !important;
    font-size: 0.92rem !important;
  }

  .config-input:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25) !important;
  }

  .config-input::placeholder {
    color: #64748b !important;
  }

  .payment-method-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }

  @media (max-width: 575.98px) {
    .payment-method-grid {
      grid-template-columns: 1fr;
    }
  }

  .btn-primary-checkout {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    border: none;
    border-radius: 14px;
    padding: 14px 20px;
    font-weight: 700;
    font-size: 0.98rem;
    transition: all 0.25s ease;
    box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.5);
  }

  .btn-primary-checkout:hover:not(:disabled) {
    transform: translateY(-2px);
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    box-shadow: 0 14px 28px -5px rgba(59, 130, 246, 0.6);
    color: #ffffff;
  }

  .btn-primary-checkout.mode-interac {
    background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    box-shadow: 0 10px 25px -5px rgba(217, 119, 6, 0.45);
  }

  .btn-primary-checkout.mode-interac:hover:not(:disabled) {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    box-shadow: 0 14px 28px -5px rgba(245, 158, 11, 0.55);
    color: #ffffff;
  }

  /* ─── Minimalist Single-View Configurator Card (Exact Match to Minimal Studio Spec) ─── */
  .design-panel-card.minimal-card {
    background: #191816;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 26px 22px;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.55);
    backdrop-filter: none;
  }

  .min-card-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: -0.015em;
    margin-bottom: 20px;
  }

  .min-label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    color: #f1f5f9;
    margin-bottom: 6px;
  }

  .min-helper {
    font-size: 0.74rem;
    color: #78716c;
    margin-top: 5px;
    line-height: 1.35;
  }

  .min-control,
  .min-select {
    width: 100%;
    background-color: #12110f !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 8px !important;
    color: #ffffff !important;
    font-size: 0.88rem !important;
    font-weight: 500;
    padding: 10px 14px !important;
    line-height: 1.35;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
  }

  .min-select {
    appearance: none;
    -webkit-appearance: none;
    padding-right: 36px !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    background-size: 11px;
    cursor: pointer;
  }

  .min-select option {
    background-color: #191816;
    color: #ffffff;
  }

  .min-control::placeholder {
    color: #57534e !important;
  }

  .min-control:hover,
  .min-select:hover {
    border-color: rgba(255, 255, 255, 0.25) !important;
  }

  .min-control:focus,
  .min-select:focus {
    outline: none !important;
    background-color: #151412 !important;
    border-color: #f5b800 !important;
    box-shadow: 0 0 0 2px rgba(245, 184, 0, 0.2) !important;
  }

  .min-shipping-box {
    background: #12100e;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    padding: 12px;
    margin-top: 8px;
  }

  .btn-order-minimal {
    width: 100%;
    background: #f5b800;
    color: #000000;
    border: none;
    border-radius: 8px;
    padding: 13px 18px;
    font-weight: 700;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: background-color 0.18s ease, transform 0.18s ease;
    cursor: pointer;
  }

  .btn-order-minimal:hover:not(:disabled) {
    background: #ffc414;
    color: #000000;
  }

  .btn-order-minimal:disabled {
    opacity: 0.65;
    cursor: not-allowed;
  }

  .btn-helcim-pay {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    border: none;
    border-radius: 14px;
    padding: 13px 20px;
    font-weight: 700;
    font-size: 0.96rem;
    transition: all 0.2s ease;
    box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.5);
  }

  .btn-helcim-pay:hover:not(:disabled) {
    transform: translateY(-1px);
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #ffffff;
  }

  .btn-interac-pay {
    background: rgba(30, 41, 59, 0.9);
    color: #f8fafc;
    border: 1.5px solid rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    padding: 12px 20px;
    font-weight: 600;
    font-size: 0.94rem;
    transition: all 0.2s ease;
  }

  .btn-interac-pay:hover:not(:disabled) {
    background: rgba(51, 65, 85, 0.95);
    border-color: #f59e0b;
    color: #ffffff;
  }

  .confirmation-box {
    border-radius: 16px;
    padding: 18px;
    margin-top: 16px;
  }

  @media (max-width: 991.98px) {
    .viewer-sticky-wrap {
      position: static;
    }
    #plaque-canvas-container {
      height: 380px;
    }
  }
</style>

<div class="plaque-config-page">
  <div class="container">
    <!-- Testing Notice Banner -->
    <div class="alert border-0 rounded-4 shadow-sm mb-4 p-3 d-flex align-items-center gap-3" style="background: rgba(212, 175, 55, 0.12); border-left: 4px solid #D4AF37 !important; color: #f8fafc;">
      <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: rgba(212, 175, 55, 0.2); color: #f3d467;">
        <i class="bi bi-tools fs-5"></i>
      </div>
      <div>
        <div class="fw-semibold text-warning" style="font-size: 0.88rem; letter-spacing: 0.04em;">
          3D STUDIO TESTING IN PROGRESS
        </div>
        <div class="small text-secondary" style="font-size: 0.82rem;">
          We are currently fine-tuning and testing our 3D configurator experience. You can explore the interactive 3D viewer and finishes while we prepare the official launch.
        </div>
      </div>
    </div>

    <!-- Header Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
      <div>
        <h1 class="fw-bold mb-1" style="font-size: clamp(1.6rem, 2.8vw, 2.35rem);">
          3D Architectural Plaque &amp; Signage Studio
        </h1>
        <p class="text-secondary mb-0 small">
          Real multi-layer architectural signage: ACM front plate, 6mm Sintra PVC backer &amp; 3D laser-cut acrylic lettering with 2 lateral standoffs.
        </p>
      </div>
      <div class="text-md-end">
        <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 rounded-pill px-3 py-2">
          <i class="bi bi-box-seam me-1"></i> Weatherproof Exterior Grade &bull; CAD Pricing
        </span>
      </div>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="row g-4 align-items-start">
      <!-- LEFT COLUMN: 3D Interactive Viewer -->
      <div class="col-lg-7">
        <div class="viewer-sticky-wrap">
          <div class="viewer-card">
            <!-- 3D WebGL Canvas Wrapper -->
            <div id="plaque-canvas-container">
              <!-- Top Overlay -->
              <div class="viewer-overlay-top">
                <span class="viewer-rect-badge">Interactive 3D preview</span>
                <span class="viewer-rect-badge" id="viewer-size-pill">10&quot; &times; 13&quot;</span>
              </div>

              <!-- Exploded Layer Order Legend (shown in Exploded View) -->
              <div id="assemblyLegendPill" class="assembly-legend-pill d-none">
                <i class="bi bi-layers-half text-warning me-1"></i>
                Back &rarr; Front: <strong>1. Rear Standoffs</strong> &rarr; <strong>2. Solid ACM Plate</strong> &rarr; <strong>3. Raised Acrylic Digits</strong> &rarr; <strong>4. Front Caps</strong>
              </div>

              <!-- Bottom Overlay -->
              <div class="viewer-overlay-bottom">
                <span class="viewer-rect-badge">Drag to rotate</span>

                <div class="cam-rect-group" role="group" aria-label="Camera Angles">
                  <button type="button" class="cam-rect-btn active" data-cam="front">Front</button>
                  <button type="button" class="cam-rect-btn" data-cam="angle">Angled</button>
                  <button type="button" class="cam-rect-btn" data-cam="back">Back</button>
                  <button type="button" class="cam-rect-btn" id="btnSpin360">Spin 360&deg;</button>
                </div>
              </div>
            </div>

            <!-- Viewer Bottom Construction & Exploded/Assemble Bar -->
            <div class="viewer-footer-bar">
              <div class="viewer-footer-caption" id="viewer-construction-desc">
                ACM with raised acrylic digits, plus standoffs.
              </div>
              <div class="viewer-mode-group" role="group" aria-label="Assembly Mode">
                <button type="button" id="btnViewExploded" class="viewer-mode-btn">Exploded</button>
                <button type="button" id="btnViewAssemble" class="viewer-mode-btn active">Assemble</button>
              </div>
            </div>
          </div>

          <!-- Centered Plaque Price Box (No $ Sign) -->
          <div class="plaque-price-card">
            <div class="plaque-price-label" id="plaque-price-label">Plaque price</div>
            <div class="plaque-price-value" id="plaque-price-hero">60 CAD</div>
            <div class="plaque-price-breakdown d-none" id="plaque-price-breakdown"></div>
          </div>
        </div>
      </div>

      <!-- RIGHT COLUMN: Minimalist Single-View Configurator Form -->
      <div class="col-lg-5">
        <div class="design-panel-card minimal-card">
          <h2 class="min-card-title">Design your plaque</h2>

          <!-- Validation / Status Alert -->
          <div id="checkoutAlertBox" class="alert d-none py-2 small rounded-3 mb-3"></div>

          <form id="plaqueConfigForm" onsubmit="return false;">
            <div class="row g-3">

              <!-- Row 1: House Number + Plaque Size -->
              <div class="col-6">
                <label for="primaryTextInput" class="min-label" id="primaryTextLabel">House number</label>
                <input type="text" id="primaryTextInput" class="min-control"
                       value="98" maxlength="24" placeholder="98" required>
                <div class="min-helper" id="primaryTextHelper">Enter 2 to 4 digits.</div>
              </div>

              <div class="col-6">
                <label for="selectSize" class="min-label">Plaque size</label>
                <select id="selectSize" class="min-select">
                  <option value="small" selected>Small &middot; 10&quot; &times; 13&quot;</option>
                  <option value="medium">Medium &middot; 10&quot; &times; 15&quot;</option>
                  <option value="large">Large &middot; 10&quot; &times; 17&quot;</option>
                  <option value="extra_large">Extra Large &middot; 10&quot; &times; 23.5&quot;</option>
                  <option value="vertical">Vertical Column &middot; 5&quot; &times; 17&quot;</option>
                </select>
              </div>

              <!-- Row 2: Number Style (Full Width) -->
              <div class="col-12">
                <label for="selectConstructionStyle" class="min-label">Number style</label>
                <select id="selectConstructionStyle" class="min-select">
                  <option value="raised_acrylic" selected>Raised acrylic</option>
                  <option value="cnc_cut_acm">CNC cut ACM (+10 CAD)</option>
                </select>
                <input type="hidden" id="selectFontStyle" value="athletic_block">
                <input type="hidden" id="selectPlaqueType" value="house">
              </div>

              <!-- Row 3: ACM Finish + Acrylic Finish -->
              <div class="col-6">
                <label for="selectAcmFinish" class="min-label">ACM finish</label>
                <select id="selectAcmFinish" class="min-select">
                  <option value="matte_black" selected>Matte black</option>
                  <option value="brushed_silver">Brushed silver</option>
                  <option value="white">White</option>
                </select>
              </div>

              <div class="col-6">
                <label for="selectAcrylicFinish" class="min-label">Acrylic finish</label>
                <select id="selectAcrylicFinish" class="min-select">
                  <option value="mirror_gold" selected>Mirror gold</option>
                  <option value="mirror_silver">Mirror silver</option>
                  <option value="matte_white">Matte white</option>
                  <option value="matte_black">Matte black</option>
                </select>
              </div>

              <!-- Row 4: Standoff Finish (Full Width) -->
              <div class="col-12">
                <label for="selectStandoffFinish" class="min-label">Standoff finish</label>
                <select id="selectStandoffFinish" class="min-select">
                  <option value="black">Black</option>
                  <option value="silver">Silver</option>
                  <option value="gold" selected>Gold</option>
                </select>
              </div>

              <!-- Conditional Sintra Backing Color (Only when CNC Cut ACM is selected) -->
              <div class="col-12 d-none" id="sintraSelectorWrap">
                <label for="selectSintraColor" class="min-label">Sintra backing (6mm PVC)</label>
                <select id="selectSintraColor" class="min-select">
                  <option value="black" selected>Black Sintra</option>
                  <option value="white">White Sintra</option>
                </select>
              </div>

              <!-- Row 5: Optional Engraving (Full Width) -->
              <div class="col-12" id="engravingSelectorGroup">
                <label for="selectEngravingMode" class="min-label">Optional engraving</label>
                <select id="selectEngravingMode" class="min-select">
                  <option value="text" selected>Street name or number</option>
                  <option value="none">No secondary engraving</option>
                </select>
              </div>

              <!-- Row 6: Street name or number (Full Width) -->
              <div class="col-12" id="subtitleInputGroup">
                <label for="subtitleTextInput" class="min-label">Street name or number</label>
                <input type="text" id="subtitleTextInput" class="min-control"
                       value="" maxlength="32" placeholder="Enter your engraving">
              </div>

              <div id="subtitle-vertical-hint" class="col-12 d-none">
                <div class="min-helper mt-0">
                  <i class="bi bi-info-circle me-1"></i> Vertical Column uses full plaque height for primary digits.
                </div>
              </div>

              <!-- Row 7: Delivery Method (Full Width) -->
              <div class="col-12">
                <label for="selectDeliveryMethod" class="min-label">Delivery method</label>
                <select id="selectDeliveryMethod" class="min-select">
                  <option value="" disabled selected>Choose shipping or pickup</option>
                  <option value="pickup">Pick up in store (Free &middot; Charlottetown)</option>
                  <option value="shipping">Direct shipping</option>
                </select>
                <input type="hidden" id="selectPaymentMethod" value="helcim">
              </div>

              <!-- Collapsible Shipping Destination Panel -->
              <div id="shippingFieldsContainer" class="col-12 d-none">
                <div class="min-shipping-box">
                  <div class="row g-2">
                    <div class="col-12">
                      <label for="shippingAddress1" class="min-label">Street address *</label>
                      <input type="text" id="shippingAddress1" class="min-control" placeholder="e.g. 428 Queen St">
                    </div>
                    <div class="col-12">
                      <label for="shippingAddress2" class="min-label">Apt / Suite (Optional)</label>
                      <input type="text" id="shippingAddress2" class="min-control" placeholder="e.g. Suite 200">
                    </div>
                    <div class="col-sm-6">
                      <label for="shippingCity" class="min-label">City *</label>
                      <input type="text" id="shippingCity" class="min-control" placeholder="Charlottetown">
                    </div>
                    <div class="col-sm-3 col-6">
                      <label for="shippingProvince" class="min-label">Province *</label>
                      <select id="shippingProvince" class="min-select">
                        <option value="PE" selected>PE</option>
                        <option value="NS">NS</option>
                        <option value="NB">NB</option>
                        <option value="ON">ON</option>
                        <option value="QC">QC</option>
                        <option value="BC">BC</option>
                        <option value="AB">AB</option>
                        <option value="SK">SK</option>
                        <option value="MB">MB</option>
                        <option value="NL">NL</option>
                        <option value="YT">YT</option>
                        <option value="NT">NT</option>
                        <option value="NU">NU</option>
                      </select>
                    </div>
                    <div class="col-sm-3 col-6">
                      <label for="shippingPostal" class="min-label">Postal *</label>
                      <input type="text" id="shippingPostal" class="min-control" placeholder="C1A 2Z1">
                    </div>
                    <div class="col-sm-5">
                      <label for="shippingCountry" class="min-label">Country</label>
                      <input type="text" id="shippingCountry" class="min-control" value="Canada" readonly>
                    </div>
                    <div class="col-sm-7">
                      <label for="shippingNotes" class="min-label">Delivery notes</label>
                      <input type="text" id="shippingNotes" class="min-control" placeholder="Optional instructions">
                    </div>
                    <div class="col-12">
                      <div id="shippingQuoteBox" class="cp-quote-banner">
                        <div class="d-flex align-items-center gap-2">
                          <i class="bi bi-truck text-warning"></i>
                          <div>
                            <div class="cp-quote-service" id="shippingQuoteService">Canada Post Regular Parcel</div>
                            <div class="cp-quote-eta" id="shippingQuoteEta">Enter postal code for Canada Post lowest rate</div>
                          </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                          <span class="spinner-border spinner-border-sm text-warning d-none" id="shippingQuoteSpinner"></span>
                          <span class="cp-quote-rate" id="shippingQuoteRate">-- CAD</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 8: Email Address (Full Width) -->
              <div class="col-12">
                <label for="customerEmail" class="min-label">Email address (required)</label>
                <input type="email" id="customerEmail" class="min-control" placeholder="" required>
                <input type="hidden" id="customerName" value="">
                <input type="hidden" id="customerPhone" value="">
              </div>

              <!-- Row 9: Primary Minimalist Order CTA Button -->
              <div class="col-12 pt-2">
                <button type="button" id="btnSubmitOrder" class="btn-order-minimal"
                  <?php echo !$plaqueOrderingEnabled ? 'disabled aria-disabled="true" style="opacity: 0.55; cursor: not-allowed;"' : ''; ?>>
                  <span class="d-inline-flex align-items-center gap-2">
                    <span class="spinner-border spinner-border-sm d-none" id="spinnerSubmitOrder"></span>
                    <span id="btnSubmitLabel"><?php echo $plaqueOrderingEnabled ? 'Order now' : 'Order now — Coming Soon'; ?></span>
                  </span>
                  <i class="bi bi-arrow-right fs-6"></i>
                </button>
                <?php if (!$plaqueOrderingEnabled): ?>
                  <div class="mt-2 p-3 rounded-3 small text-center" style="background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.3); color: #f3d467;">
                    <i class="bi bi-tools me-1"></i>
                    Online ordering for the 3D Number Editor is temporarily paused while we finalize testing.
                    <a href="<?php echo BASE_URL; ?>/views/contact.php?title=<?php echo rawurlencode('Custom 3D House Number Plaque'); ?>" class="text-white fw-semibold text-decoration-underline ms-1">Request a custom order</a>
                  </div>
                <?php endif; ?>
              </div>

            </div>
          </form>

          <!-- Order Confirmation / Interac Instructions Panel -->
          <div id="orderConfirmationPanel" class="confirmation-box d-none"></div>
        </div>
      </div>
    </div>

    <!-- Bottom Studio Footer / Origin Badge -->
    <div class="d-flex justify-content-center align-items-center mt-4 pt-3 border-top border-secondary border-opacity-25 text-center">
      <div class="plaque-badge-pei">
        <i class="bi bi-geo-alt-fill text-danger"></i>
        <span>Made in PEI Canada</span>
      </div>
    </div>
  </div>
</div>

<script type="module">
  import * as THREE from 'three';
  import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
  import { FontLoader } from 'three/addons/loaders/FontLoader.js';
  import { TTFLoader } from 'three/addons/loaders/TTFLoader.js';
  import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

  // ─── Reactive Configurator State ───────────────────────────────────────
  const state = {
    delivery_method: '',
    payment_method: 'helcim',
    environment: 'white_siding',
    plaque_type: 'house',
    construction_style: 'raised_acrylic',
    font_style: 'athletic_block',
    primary_text: '98',
    subtitle_text: '',
    acm_finish: 'matte_black',
    acrylic_finish: 'mirror_gold',
    sintra_color: 'black',
    standoff_finish: 'gold',
    size: 'small',
    exploded: false,
    base_price_cad: 60.00,
    cnc_surcharge_cad: 0.00,
    plaque_subtotal_cad: 60.00,
    shipping_cad: 0.00,
    shipping_service: 'Canada Post Regular Parcel',
    shipping_eta: '',
    shipping_source: 'canada_post_estimate',
    subtotal_cad: 60.00,
    hst_cad: 9.00,
    total_cad: 69.00
  };

  let activeHelcimOrder = null;
  let isSubmittingOrder = false;
  let currentCheckoutKey = null;

  function getOrCreateCheckoutKey() {
    if (!currentCheckoutKey) {
      currentCheckoutKey = (window.crypto && typeof window.crypto.randomUUID === 'function')
        ? window.crypto.randomUUID()
        : ('plp-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10));
    }
    return currentCheckoutKey;
  }

  function resetCheckoutKey() {
    currentCheckoutKey = null;
    activeHelcimOrder = null;
  }

  const CATALOG = {
    construction_styles: {
      raised_acrylic: {
        name: 'Raised 3D Acrylic (Solid ACM)',
        shortName: 'Raised 3D Acrylic',
        legendHtml: 'Back &rarr; Front: <strong>1. Rear Standoffs</strong> &rarr; <strong>2. Solid ACM Plate</strong> &rarr; <strong>3. Raised Acrylic Digits</strong> &rarr; <strong>4. Front Caps</strong>',
        backingSummary: 'Solid ACM Plate & 2 Lateral Standoffs'
      },
      cnc_cut_acm: {
        name: 'CNC Cut ACM + Inlaid Acrylic (Black Sintra Backer)',
        shortName: 'CNC Cut ACM + Inlaid',
        legendHtml: 'Back &rarr; Front: <strong>1. Rear Standoffs</strong> &rarr; <strong>2. Black Sintra</strong> &rarr; <strong>3. Acrylic Digits</strong> &rarr; <strong>4. CNC ACM Plate</strong> &rarr; <strong>5. Front Caps</strong>',
        backingSummary: 'Black Sintra Base & 2 Lateral Standoffs'
      }
    },
    font_styles: {
      athletic_block: {
        name: 'Athletic Octagonal Block',
        shortName: 'Athletic Block',
        ttfUrl: 'https://fonts.gstatic.com/s/chakrapetch/v13/cIflMapbsEk7TDLdtEz1BwkeJI9FQA.ttf',
        fallbackJsonUrl: 'https://cdn.jsdelivr.net/npm/three@0.160.0/examples/fonts/helvetiker_bold.typeface.json',
        useProceduralDigits: true,
        bevelScale: 0.013,
        maxPrimaryBevel: 0.008,
        maxSubBevel: 0.004
      },
      modern_sans: {
        name: 'Modern Architectural Sans',
        shortName: 'Modern Sans',
        ttfUrl: 'https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCuM70w-.ttf',
        fallbackJsonUrl: 'https://cdn.jsdelivr.net/npm/three@0.160.0/examples/fonts/helvetiker_bold.typeface.json',
        useProceduralDigits: false,
        bevelScale: 0.013,
        maxPrimaryBevel: 0.008,
        maxSubBevel: 0.004
      }
    },
    sizes: {
      small:       { price: 60.00, cncSurcharge: 10.00, dimsLabel: '10" × 13"',   label: 'Small (10" × 13" / 25 × 33 cm)',         shortLabel: 'Small · 10" × 13"',          w: 4.20, h: 3.20, camScale: 0.96 },
      medium:      { price: 70.00, cncSurcharge: 10.00, dimsLabel: '10" × 15"',   label: 'Medium (10" × 15" / 25 × 38 cm)',        shortLabel: 'Medium · 10" × 15"',         w: 4.80, h: 3.20, camScale: 1.00 },
      large:       { price: 80.00, cncSurcharge: 15.00, dimsLabel: '10" × 17"',   label: 'Large (10" × 17" / 25 × 43 cm)',         shortLabel: 'Large · 10" × 17"',          w: 5.44, h: 3.20, camScale: 1.08 },
      extra_large: { price: 90.00, cncSurcharge: 15.00, dimsLabel: '10" × 23.5"', label: 'Extra Large (10" × 23.5" / 25 × 60 cm)', shortLabel: 'Extra Large · 10" × 23.5"', w: 7.52, h: 3.20, camScale: 1.28 },
      vertical:    { price: 60.00, cncSurcharge: 10.00, dimsLabel: '5" × 17"',    label: 'Vertical (5" × 17" / 13 × 43 cm)',      shortLabel: 'Vertical Column · 5" × 17"', w: 2.10, h: 6.40, isVertical: true, camScale: 1.40 }
    },
    acm_finishes: {
      matte_black: {
        name: 'Matte Black ACM',
        shortName: 'Matte Black',
        color: 0x16171a,
        metalness: 0.18,
        roughness: 0.68,
        edgeColor: 0x26282e,
        envMapIntensity: 0.80,
        isBrushed: false
      },
      brushed_silver: {
        name: 'Brushed Silver ACM',
        shortName: 'Brushed Silver',
        color: 0xd4d4d8,
        metalness: 0.85,
        roughness: 0.32,
        edgeColor: 0x3b3f47,
        envMapIntensity: 1.08,
        isBrushed: true
      },
      white: {
        name: 'White ACM',
        shortName: 'White',
        color: 0xf1f3f5,
        metalness: 0.06,
        roughness: 0.58,
        edgeColor: 0x4b5563,
        envMapIntensity: 0.72,
        isBrushed: false
      }
    },
    acrylic_finishes: {
      mirror_gold: {
        name: 'Mirror Gold Acrylic',
        shortName: 'Mirror Gold',
        color: 0xd9a84a,
        metalness: 0.95,
        roughness: 0.09,
        envMapIntensity: 1.30,
        isMirror: true,
        mirrorTint: 'gold',
        mirrorSpecular: 0xffe4a0
      },
      mirror_silver: {
        name: 'Mirror Silver Acrylic',
        shortName: 'Mirror Silver',
        color: 0xe8edf3,
        metalness: 1.0,
        roughness: 0.03,
        envMapIntensity: 1.65,
        isMirror: true,
        mirrorTint: 'silver',
        mirrorSpecular: 0xe2e8f0
      },
      matte_white: {
        name: 'Matte White Acrylic',
        shortName: 'Matte White',
        color: 0xffffff,
        metalness: 0.02,
        roughness: 0.75,
        envMapIntensity: 0.75,
        isMirror: false
      },
      matte_black: {
        name: 'Matte Black Acrylic',
        shortName: 'Matte Black',
        color: 0x111111,
        metalness: 0.05,
        roughness: 0.80,
        envMapIntensity: 0.80,
        isMirror: false
      }
    },
    sintra_colors: {
      black: {
        name: 'Black Sintra (6mm)',
        shortName: 'Black Sintra 6mm',
        color: 0x121215,
        roughness: 0.88,
        metalness: 0.04,
        envMapIntensity: 0.50
      },
      white: {
        name: 'White Sintra (6mm)',
        shortName: 'White Sintra 6mm',
        color: 0xf4f4f5,
        roughness: 0.78,
        metalness: 0.02,
        envMapIntensity: 0.65
      }
    },
    standoff_finishes: {
      black: {
        name: 'Black Standoffs',
        shortName: 'Black',
        color: 0x18181b,
        metalness: 0.55,
        roughness: 0.42,
        envMapIntensity: 0.90
      },
      gold: {
        name: 'Gold Standoffs',
        shortName: 'Gold',
        color: 0xdcb056,
        metalness: 0.94,
        roughness: 0.22,
        envMapIntensity: 1.25
      },
      silver: {
        name: 'Silver Standoffs',
        shortName: 'Silver',
        color: 0xd4d4d8,
        metalness: 0.92,
        roughness: 0.22,
        envMapIntensity: 1.25
      }
    },
    environments: {
      white_siding: {
        name: 'White Siding',
        hint: 'Exterior white horizontal clapboard siding backdrop'
      }
    }
  };

  // ─── Procedural Brushed Aluminum Maps (Color & Directional Bump) ───────
  function createBrushedAluminumMaps() {
    const size = 512;

    const colorCanvas = document.createElement('canvas');
    colorCanvas.width = size;
    colorCanvas.height = size;
    const cCtx = colorCanvas.getContext('2d');
    cCtx.fillStyle = '#f2f2f5';
    cCtx.fillRect(0, 0, size, size);

    const bumpCanvas = document.createElement('canvas');
    bumpCanvas.width = size;
    bumpCanvas.height = size;
    const bCtx = bumpCanvas.getContext('2d');
    bCtx.fillStyle = '#808080';
    bCtx.fillRect(0, 0, size, size);

    // Subtle directional horizontal grain
    for (let i = 0; i < 1100; i++) {
      const y = (i * 73) % size;
      const x = (i * 137) % size;
      const w = 120 + (i % 260);
      const isHighlight = i % 2 === 0;
      const tone = isHighlight ? 255 : 210;
      cCtx.fillStyle = `rgba(${tone}, ${tone}, ${Math.min(255, tone + 2)}, 0.16)`;
      cCtx.fillRect(0, y, size, 1);
      cCtx.fillRect(x, y, w, 1);

      const bumpTone = isHighlight ? 180 : 95;
      bCtx.fillStyle = `rgba(${bumpTone}, ${bumpTone}, ${bumpTone}, 0.28)`;
      bCtx.fillRect(0, y, size, 1);
      bCtx.fillRect(x, y, w, 1);
    }

    const colorMap = new THREE.CanvasTexture(colorCanvas);
    colorMap.wrapS = THREE.RepeatWrapping;
    colorMap.wrapT = THREE.RepeatWrapping;
    colorMap.repeat.set(0.28, 0.28);
    colorMap.colorSpace = THREE.SRGBColorSpace;

    const bumpMap = new THREE.CanvasTexture(bumpCanvas);
    bumpMap.wrapS = THREE.RepeatWrapping;
    bumpMap.wrapT = THREE.RepeatWrapping;
    bumpMap.repeat.set(0.28, 0.28);

    return { colorMap, bumpMap };
  }

  const brushedMaps = createBrushedAluminumMaps();

  // ─── Procedural Architectural Powder-Coat Micro-Grain Maps (Matte ACM) ───
  function createMatteAcmMicroGrainMaps() {
    const size = 256;
    const bumpCanvas = document.createElement('canvas');
    bumpCanvas.width = size;
    bumpCanvas.height = size;
    const bCtx = bumpCanvas.getContext('2d');
    const img = bCtx.createImageData(size, size);
    const d = img.data;

    let seed = 1337;
    for (let i = 0; i < d.length; i += 4) {
      seed = (seed * 1664525 + 1013904223) >>> 0;
      const v = 112 + ((seed >> 24) % 32);
      d[i] = v;
      d[i + 1] = v;
      d[i + 2] = v;
      d[i + 3] = 255;
    }
    bCtx.putImageData(img, 0, 0);

    const bumpMap = new THREE.CanvasTexture(bumpCanvas);
    bumpMap.wrapS = THREE.RepeatWrapping;
    bumpMap.wrapT = THREE.RepeatWrapping;
    bumpMap.repeat.set(6, 4);

    return { bumpMap, roughnessMap: bumpMap };
  }

  const matteAcmMaps = createMatteAcmMicroGrainMaps();

  // ─── Three.js Scene & Studio Reflection Environment Setup ──────────────
  const container = document.getElementById('plaque-canvas-container');
  const scene = new THREE.Scene();
  scene.background = new THREE.Color(0xf3f3f1);

  const camera = new THREE.PerspectiveCamera(36, container.clientWidth / container.clientHeight, 0.1, 100);
  camera.position.set(0, 0.05, 8.6);

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance', preserveDrawingBuffer: true });
  renderer.setSize(container.clientWidth, container.clientHeight);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.0;
  container.appendChild(renderer.domElement);

  // PMREM + RoomEnvironment for realistic metallic & beveled-edge reflections
  const pmremGenerator = new THREE.PMREMGenerator(renderer);
  pmremGenerator.compileEquirectangularShader();
  const roomEnv = new RoomEnvironment(renderer);
  scene.environment = pmremGenerator.fromScene(roomEnv, 0.015).texture;
  roomEnv.dispose();
  pmremGenerator.dispose();

  // ─── Optical Mirror Acrylic CubeMap Generator (1024px desktop / 512px mobile) ───
  const mirrorCubeMapCache = {};
  let activeMirrorMaterials = [];

  function buildMirrorColorLut(finishKey) {
    const lut = new Uint8ClampedArray(256 * 3);
    const stops = finishKey === 'mirror_gold'
      ? [
          { t: 0.00, r: 78,  g: 55,  b: 20  }, // Deep warm bronze-gold shadows (dark windows/roofs)
          { t: 0.28, r: 146, g: 108, b: 44  }, // Shaded building facades & road
          { t: 0.56, r: 206, g: 159, b: 74  }, // Dominant warm sunlit architectural gold
          { t: 0.80, r: 238, g: 199, b: 118 }, // Bright champagne gold sky & sunlit walls
          { t: 0.94, r: 252, g: 228, b: 168 }, // Bright golden sheen
          { t: 1.00, r: 255, g: 249, b: 226 }  // Crisp localized sunflare peak
        ]
      : [
          { t: 0.00, r: 16,  g: 20,  b: 28  }, // Deep chrome charcoal
          { t: 0.28, r: 78,  g: 86,  b: 98  }, // Cool dark steel
          { t: 0.56, r: 168, g: 178, b: 192 }, // Crisp mirror chrome
          { t: 0.82, r: 224, g: 232, b: 242 }, // Bright silver reflection
          { t: 1.00, r: 248, g: 251, b: 255 }  // Pure silver-white specular highlight
        ];

    for (let i = 0; i < 256; i++) {
      const lum = i / 255;
      let s0 = stops[0];
      let s1 = stops[stops.length - 1];
      for (let k = 0; k < stops.length - 1; k++) {
        if (lum >= stops[k].t && lum <= stops[k + 1].t) {
          s0 = stops[k];
          s1 = stops[k + 1];
          break;
        }
      }
      const span = Math.max(1e-5, s1.t - s0.t);
      const f = (lum - s0.t) / span;
      lut[i * 3]     = Math.round(s0.r + (s1.r - s0.r) * f);
      lut[i * 3 + 1] = Math.round(s0.g + (s1.g - s0.g) * f);
      lut[i * 3 + 2] = Math.round(s0.b + (s1.b - s0.b) * f);
    }
    return lut;
  }

  function applyMirrorLut(canvas, lut) {
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const img = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const data = img.data;
    for (let i = 0; i < data.length; i += 4) {
      const lum = Math.min(255, Math.max(0, (data[i] * 77 + data[i + 1] * 150 + data[i + 2] * 29) >> 8));
      const idx = lum * 3;
      data[i]     = lut[idx];
      data[i + 1] = lut[idx + 1];
      data[i + 2] = lut[idx + 2];
    }
    ctx.putImageData(img, 0, 0);
    return canvas;
  }

  function paintStreetMirrorCubeFace(faceIndex, size) {
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const S = size;

    if (faceIndex === 2) {
      // +Y Open bright sky canopy
      const skyGrad = ctx.createRadialGradient(S * 0.5, S * 0.4, S * 0.05, S * 0.5, S * 0.5, S * 0.78);
      skyGrad.addColorStop(0.0, '#eff3f8');
      skyGrad.addColorStop(0.55, '#cfd8e4');
      skyGrad.addColorStop(1.0, '#9ba8b8');
      ctx.fillStyle = skyGrad;
      ctx.fillRect(0, 0, S, S);
      return canvas;
    }

    if (faceIndex === 3) {
      // -Y Sunlit street asphalt
      const groundGrad = ctx.createLinearGradient(0, 0, 0, S);
      groundGrad.addColorStop(0.0, '#727982');
      groundGrad.addColorStop(0.5, '#596069');
      groundGrad.addColorStop(1.0, '#3e434a');
      ctx.fillStyle = groundGrad;
      ctx.fillRect(0, 0, S, S);
      return canvas;
    }

    // Horizon faces (+X, -X, +Z front heritage streetscape, -Z rear)
    const horizonY = S * 0.72;
    const skyGrad = ctx.createLinearGradient(0, 0, 0, horizonY);
    skyGrad.addColorStop(0.0, '#dce2ea');
    skyGrad.addColorStop(0.55, '#e8edf3');
    skyGrad.addColorStop(1.0, '#eef2f6');
    ctx.fillStyle = skyGrad;
    ctx.fillRect(0, 0, S, horizonY);

    // Subtle sunlit street across lower third
    const roadGrad = ctx.createLinearGradient(0, horizonY, 0, S);
    roadGrad.addColorStop(0.0, '#7e8690');
    roadGrad.addColorStop(0.35, '#68707a');
    roadGrad.addColorStop(1.0, '#50565f');
    ctx.fillStyle = roadGrad;
    ctx.fillRect(0, horizonY, S, S - horizonY);

    // Sidewalk & curb line
    ctx.fillStyle = '#aeb6c0';
    ctx.fillRect(0, horizonY - S * 0.015, S, S * 0.022);
    ctx.fillStyle = '#484e56';
    ctx.fillRect(0, horizonY + S * 0.007, S, S * 0.008);

    if (faceIndex === 4) {
      // +Z Directly across the street from the plaque: heritage 2-story townhouses + utility pole + sunlit gleam

      // Left 2.5-story corner heritage building (x: 0.06..0.46, y: 0.24..0.72)
      const b1X = S * 0.06;
      const b1Y = S * 0.24;
      const b1W = S * 0.40;
      const b1H = horizonY - b1Y;

      // Side shaded wall + front sunlit wall
      ctx.fillStyle = '#636a73';
      ctx.fillRect(b1X, b1Y, b1W * 0.24, b1H);
      ctx.fillStyle = '#a8afb8';
      ctx.fillRect(b1X + b1W * 0.24, b1Y, b1W * 0.76, b1H);

      // Horizontal clapboard siding lines across building facade
      ctx.fillStyle = 'rgba(40, 45, 52, 0.14)';
      for (let sy = b1Y + S * 0.03; sy < horizonY; sy += S * 0.016) {
        ctx.fillRect(b1X, sy, b1W, Math.max(1, S * 0.002));
      }

      // Roof cornice & parapet
      ctx.fillStyle = '#2d3239';
      ctx.fillRect(b1X - S * 0.008, b1Y - S * 0.02, b1W + S * 0.016, S * 0.026);
      ctx.fillStyle = '#3d434c';
      ctx.fillRect(b1X + b1W * 0.12, b1Y - S * 0.065, S * 0.045, S * 0.045);
      ctx.fillRect(b1X + b1W * 0.72, b1Y - S * 0.055, S * 0.04, S * 0.035);

      // Dark framed sash window grid (2 upper stories × 4 bays)
      const b1FaceX = b1X + b1W * 0.27;
      const b1FaceW = b1W * 0.70;
      [0.29, 0.46].forEach((wyFrac) => {
        for (let col = 0; col < 4; col++) {
          const wx = b1FaceX + col * (b1FaceW / 4) + S * 0.012;
          const wy = S * wyFrac;
          const ww = S * 0.048;
          const wh = S * 0.115;
          ctx.fillStyle = '#23282e';
          ctx.fillRect(wx, wy, ww, wh);
          ctx.strokeStyle = '#d8dee6';
          ctx.lineWidth = Math.max(1.5, S * 0.004);
          ctx.strokeRect(wx, wy, ww, wh);
          // Window sash divider
          ctx.beginPath();
          ctx.moveTo(wx, wy + wh * 0.48);
          ctx.lineTo(wx + ww, wy + wh * 0.48);
          ctx.stroke();
        }
      });

      // Lower porch doorway & shaded steps
      ctx.fillStyle = '#2e333b';
      ctx.fillRect(b1FaceX + S * 0.015, S * 0.60, S * 0.055, S * 0.11);
      ctx.fillRect(b1FaceX + b1FaceW * 0.54, S * 0.60, S * 0.11, S * 0.11);

      // Right heritage townhouses receding in gentle perspective (x: 0.52..0.98)
      const rightBuildings = [
        { x: 0.52, w: 0.21, y: 0.30, wall: '#8f96a0', roof: '#343942' },
        { x: 0.73, w: 0.25, y: 0.35, wall: '#787f8a', roof: '#2c3138' }
      ];
      rightBuildings.forEach((rb) => {
        const rx = S * rb.x;
        const ry = S * rb.y;
        const rw = S * rb.w;
        const rh = horizonY - ry;
        ctx.fillStyle = rb.wall;
        ctx.fillRect(rx, ry, rw, rh);

        // Pitched gable roof silhouette
        ctx.fillStyle = rb.roof;
        ctx.beginPath();
        ctx.moveTo(rx - S * 0.006, ry);
        ctx.lineTo(rx + rw * 0.5, ry - S * 0.08);
        ctx.lineTo(rx + rw + S * 0.006, ry);
        ctx.closePath();
        ctx.fill();

        // Gable dormer & chimney
        ctx.fillStyle = '#474d57';
        ctx.fillRect(rx + rw * 0.74, ry - S * 0.10, S * 0.032, S * 0.05);

        // 2 rows of dark framed townhouse windows
        [ry + S * 0.035, ry + S * 0.175].forEach((wy) => {
          for (let c = 0; c < 3; c++) {
            const wx = rx + rw * (0.14 + c * 0.28);
            const ww = rw * 0.19;
            const wh = S * 0.095;
            ctx.fillStyle = '#21252b';
            ctx.fillRect(wx, wy, ww, wh);
            ctx.strokeStyle = '#cbd2dc';
            ctx.lineWidth = Math.max(1.2, S * 0.003);
            ctx.strokeRect(wx, wy, ww, wh);
          }
        });
      });

      // Utility pole & crossarm between left building and townhouses
      ctx.fillStyle = '#2a2e34';
      ctx.fillRect(S * 0.482, S * 0.16, S * 0.015, horizonY - S * 0.15);
      ctx.fillRect(S * 0.455, S * 0.21, S * 0.070, S * 0.008);
      ctx.strokeStyle = 'rgba(42, 46, 52, 0.45)';
      ctx.lineWidth = Math.max(1, S * 0.002);
      ctx.beginPath();
      ctx.moveTo(0, S * 0.214);
      ctx.quadraticCurveTo(S * 0.24, S * 0.245, S * 0.488, S * 0.214);
      ctx.quadraticCurveTo(S * 0.74, S * 0.245, S, S * 0.22);
      ctx.stroke();

      // Sunlit perspective curb & street shadow lines
      ctx.fillStyle = 'rgba(35, 40, 48, 0.22)';
      ctx.beginPath();
      ctx.moveTo(0, horizonY + S * 0.015);
      ctx.lineTo(S, horizonY + S * 0.055);
      ctx.lineTo(S, horizonY + S * 0.085);
      ctx.lineTo(0, horizonY + S * 0.035);
      ctx.closePath();
      ctx.fill();

      // Localized warm solar gleam across the building facade (matches reference glint)
      const flareGrad = ctx.createRadialGradient(S * 0.56, S * 0.52, S * 0.005, S * 0.56, S * 0.52, S * 0.24);
      flareGrad.addColorStop(0.0, 'rgba(255, 255, 255, 0.96)');
      flareGrad.addColorStop(0.18, 'rgba(255, 252, 240, 0.78)');
      flareGrad.addColorStop(0.50, 'rgba(248, 242, 224, 0.28)');
      flareGrad.addColorStop(1.0, 'rgba(248, 242, 224, 0)');
      ctx.fillStyle = flareGrad;
      ctx.fillRect(S * 0.26, S * 0.22, S * 0.60, S * 0.60);
    } else {
      // Side & rear neighborhood buildings & trees for continuous orbiting reflections
      for (let b = 0; b < 4; b++) {
        const bx = S * (0.04 + b * 0.24);
        const bh = S * (0.28 + (b % 2) * 0.08);
        const by = horizonY - bh;
        const bw = S * 0.20;
        ctx.fillStyle = b % 2 === 0 ? '#858d98' : '#6f7782';
        ctx.fillRect(bx, by, bw, bh);
        ctx.fillStyle = '#2d3239';
        ctx.fillRect(bx, by - S * 0.015, bw, S * 0.018);
        for (let r = 0; r < 2; r++) {
          for (let c = 0; c < 2; c++) {
            ctx.fillStyle = '#22262c';
            ctx.fillRect(bx + bw * (0.20 + c * 0.42), by + S * (0.04 + r * 0.11), bw * 0.24, S * 0.075);
          }
        }
      }
    }

    return canvas;
  }

  function getMirrorCubeMap(envKey, finishKey) {
    const tier = finishKey === 'mirror_silver' ? 'mirror_silver' : 'mirror_gold';
    const cacheKey = `white_siding_${tier}`;
    if (mirrorCubeMapCache[cacheKey]) {
      return mirrorCubeMapCache[cacheKey];
    }

    const size = window.innerWidth >= 768 ? 1024 : 512;
    const lut = buildMirrorColorLut(tier);
    const faces = [];

    for (let i = 0; i < 6; i++) {
      const rawCanvas = paintStreetMirrorCubeFace(i, size);
      faces.push(applyMirrorLut(rawCanvas, lut));
    }

    const cubeTex = new THREE.CubeTexture(faces);
    cubeTex.mapping = THREE.CubeReflectionMapping;
    cubeTex.colorSpace = THREE.SRGBColorSpace;
    cubeTex.generateMipmaps = true;
    cubeTex.minFilter = THREE.LinearMipmapLinearFilter;
    cubeTex.magFilter = THREE.LinearFilter;
    cubeTex.needsUpdate = true;

    mirrorCubeMapCache[cacheKey] = cubeTex;
    return cubeTex;
  }

  const controls = new OrbitControls(camera, renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = 0.06;
  controls.minDistance = 3.8;
  controls.maxDistance = 19.0;
  controls.maxPolarAngle = Math.PI * 0.85;

  // Calibrated Studio + Exterior Lighting for crisp white siding and rich champagne-gold mirror acrylic
  const ambientLight = new THREE.AmbientLight(0xffffff, 0.82);
  scene.add(ambientLight);

  const keyLight = new THREE.DirectionalLight(0xfffbf2, 1.32);
  keyLight.position.set(2.2, 4.0, 7.6);
  keyLight.castShadow = true;
  keyLight.shadow.mapSize.width = 2048;
  keyLight.shadow.mapSize.height = 2048;
  keyLight.shadow.bias = -0.00015;
  keyLight.shadow.normalBias = 0.008;
  keyLight.shadow.camera.near = 1.0;
  keyLight.shadow.camera.far = 22;
  keyLight.shadow.camera.left = -5.5;
  keyLight.shadow.camera.right = 5.5;
  keyLight.shadow.camera.top = 4.5;
  keyLight.shadow.camera.bottom = -4.5;
  scene.add(keyLight);

  const fillLight = new THREE.DirectionalLight(0xf5f7fa, 0.52);
  fillLight.position.set(-5.5, 2.5, 5.0);
  scene.add(fillLight);

  const rimLight = new THREE.DirectionalLight(0xffeec2, 0.32);
  rimLight.position.set(0, -4, -3);
  scene.add(rimLight);

  // Subtle architectural wall + standoff contact shadow + floating plaque ambient shadow
  function createContactShadowTexture() {
    const size = 128;
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const grad = ctx.createRadialGradient(size / 2, size / 2, 4, size / 2, size / 2, size / 2);
    grad.addColorStop(0.0, 'rgba(0, 0, 0, 0.56)');
    grad.addColorStop(0.45, 'rgba(0, 0, 0, 0.22)');
    grad.addColorStop(1.0, 'rgba(0, 0, 0, 0.0)');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, size, size);
    return new THREE.CanvasTexture(canvas);
  }

  function createPlaqueFloatShadowTexture() {
    const w = 256;
    const h = 256;
    const canvas = document.createElement('canvas');
    canvas.width = w;
    canvas.height = h;
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, w, h);
    ctx.save();
    ctx.filter = 'blur(18px)';
    ctx.fillStyle = 'rgba(0, 0, 0, 0.48)';
    ctx.beginPath();
    ctx.roundRect(36, 36, w - 72, h - 72, 22);
    ctx.fill();
    ctx.restore();
    return new THREE.CanvasTexture(canvas);
  }

  const contactShadowTexture = createContactShadowTexture();
  const plaqueFloatShadowTexture = createPlaqueFloatShadowTexture();

  const wallGroup = new THREE.Group();
  wallGroup.position.z = -0.62;
  scene.add(wallGroup);

  const wallGeo = new THREE.PlaneGeometry(26, 18);
  const wallMat = new THREE.ShadowMaterial({ opacity: 0.34 });
  const wallMesh = new THREE.Mesh(wallGeo, wallMat);
  wallMesh.receiveShadow = true;

  const wallContactShadowsLayer = new THREE.Group();
  wallGroup.add(wallContactShadowsLayer);

  // ─── Permanent Photorealistic White Horizontal Clapboard Siding Backdrop ───────────
  function createWhiteSidingTextures() {
    const size = 1024;
    const colorCanvas = document.createElement('canvas');
    colorCanvas.width = size;
    colorCanvas.height = size;
    const cCtx = colorCanvas.getContext('2d');

    const bumpCanvas = document.createElement('canvas');
    bumpCanvas.width = size;
    bumpCanvas.height = size;
    const bCtx = bumpCanvas.getContext('2d');

    cCtx.fillStyle = '#f6f6f4';
    cCtx.fillRect(0, 0, size, size);
    bCtx.fillStyle = '#808080';
    bCtx.fillRect(0, 0, size, size);

    const numBoards = 8;
    const boardH = size / numBoards;

    for (let b = 0; b < numBoards; b++) {
      const y = b * boardH;

      // Subtle downward clapboard slope shading across each plank
      const boardGrad = cCtx.createLinearGradient(0, y, 0, y + boardH);
      boardGrad.addColorStop(0.00, '#fdfdfd');
      boardGrad.addColorStop(0.55, '#f6f6f4');
      boardGrad.addColorStop(0.95, '#ecece9');
      boardGrad.addColorStop(1.00, '#d6d6d2');
      cCtx.fillStyle = boardGrad;
      cCtx.fillRect(0, y, size, boardH - 3);

      // Sloped bump profile per plank
      const bumpGrad = bCtx.createLinearGradient(0, y, 0, y + boardH);
      bumpGrad.addColorStop(0.00, '#969696');
      bumpGrad.addColorStop(0.95, '#b6b6b6');
      bumpGrad.addColorStop(1.00, '#4a4a4a');
      bCtx.fillStyle = bumpGrad;
      bCtx.fillRect(0, y, size, boardH);

      // Dense continuous full-width horizontal brushed siding grain lines (matches reference texture)
      for (let l = 0; l < 55; l++) {
        const sy = y + 6 + ((l / 55) * (boardH - 12));
        const isLight = l % 2 === 0;
        const alpha = isLight ? 0.55 : (0.06 + ((l * 7 + b * 3) % 8) * 0.011);
        cCtx.fillStyle = isLight ? `rgba(255, 255, 255, ${alpha})` : `rgba(130, 130, 125, ${alpha})`;
        cCtx.fillRect(0, sy, size, isLight ? 1 : 1.2);

        bCtx.fillStyle = isLight ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.08)';
        bCtx.fillRect(0, sy, size, 1);
      }

      // Fine overlapping short striations for organic depth
      for (let i = 0; i < 120; i++) {
        const sx = (i * 173 + b * 41) % size;
        const sy = y + 5 + ((i * 29) % Math.max(8, boardH - 12));
        const sw = 120 + (i % 240);
        const h = 1 + (i % 2);
        const isLight = i % 3 === 0;
        cCtx.fillStyle = isLight ? 'rgba(255, 255, 255, 0.42)' : 'rgba(135, 135, 130, 0.08)';
        cCtx.fillRect(sx, sy, sw, h);
        if (sx + sw > size) cCtx.fillRect(0, sy, (sx + sw) - size, h);
      }

      // Soft drop shadow cast under the lip of the previous board above
      const lipShadow = cCtx.createLinearGradient(0, y, 0, y + 10);
      lipShadow.addColorStop(0.0, 'rgba(0, 0, 0, 0.17)');
      lipShadow.addColorStop(1.0, 'rgba(0, 0, 0, 0.0)');
      cCtx.fillStyle = lipShadow;
      cCtx.fillRect(0, y, size, 10);

      // Crisp 1.5px top highlight along the plank edge
      cCtx.fillStyle = '#ffffff';
      cCtx.fillRect(0, y + boardH - 4.5, size, 1.5);

      // Sharp underside bevel line between siding planks
      cCtx.fillStyle = '#8e8e8a';
      cCtx.fillRect(0, y + boardH - 3, size, 3);
      bCtx.fillStyle = '#202020';
      bCtx.fillRect(0, y + boardH - 3, size, 3);
    }

    const maxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy ? renderer.capabilities.getMaxAnisotropy() : 4);

    const colorMap = new THREE.CanvasTexture(colorCanvas);
    colorMap.wrapS = THREE.RepeatWrapping;
    colorMap.wrapT = THREE.RepeatWrapping;
    colorMap.repeat.set(3.0, 4.3);
    colorMap.anisotropy = maxAniso;
    colorMap.colorSpace = THREE.SRGBColorSpace;

    const bumpMap = new THREE.CanvasTexture(bumpCanvas);
    bumpMap.wrapS = THREE.RepeatWrapping;
    bumpMap.wrapT = THREE.RepeatWrapping;
    bumpMap.repeat.set(3.0, 4.3);
    bumpMap.anisotropy = maxAniso;

    return { colorMap, bumpMap };
  }

  function createRadialBrushedCapMap() {
    const size = 256;
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const cx = size / 2;
    const cy = size / 2;
    const grad = ctx.createConicGradient(0.4, cx, cy);
    grad.addColorStop(0.00, '#c29238');
    grad.addColorStop(0.18, '#fbe39e');
    grad.addColorStop(0.32, '#fff5d1');
    grad.addColorStop(0.50, '#b5842a');
    grad.addColorStop(0.68, '#fae096');
    grad.addColorStop(0.84, '#fff2c4');
    grad.addColorStop(1.00, '#c29238');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, size, size);
    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
  }

  const radialBrushedCapMap = createRadialBrushedCapMap();

  const whiteSidingMaps = createWhiteSidingTextures();
  const whiteSidingWallMat = new THREE.MeshStandardMaterial({
    color: 0xffffff,
    map: whiteSidingMaps.colorMap,
    bumpMap: whiteSidingMaps.bumpMap,
    bumpScale: 0.025,
    roughness: 0.78,
    metalness: 0.02,
    envMapIntensity: 0.25
  });
  const whiteSidingWallMesh = new THREE.Mesh(new THREE.PlaneGeometry(34, 24), whiteSidingWallMat);
  whiteSidingWallMesh.position.z = -0.002;
  whiteSidingWallMesh.receiveShadow = true;
  wallGroup.add(whiteSidingWallMesh);

  // ─── Multi-Layer Plaque Hierarchy (Back → Front) ───────────────────────
  const rootGroup = new THREE.Group();
  scene.add(rootGroup);

  const standoffsRearLayer = new THREE.Group();  // 1. Rear Standoff Barrels
  const sintraBackLayer    = new THREE.Group();  // 2. Black Sintra PVC Backing
  const acrylicDigitsLayer = new THREE.Group();  // 3. Individual 3D Acrylic Digits & Subtitle
  const acmFrontLayer      = new THREE.Group();  // 4. CNC-Cut ACM Front Plate + Counter Islands
  const standoffsCapLayer  = new THREE.Group();  // 5. Front Metallic Standoff Caps

  rootGroup.add(standoffsRearLayer);
  rootGroup.add(sintraBackLayer);
  rootGroup.add(acrylicDigitsLayer);
  rootGroup.add(acmFrontLayer);
  rootGroup.add(standoffsCapLayer);

  const fontCache = {};
  const fontLoadPromises = {};
  let loadedFontFallback = null;
  const jsonFontLoader = new FontLoader();
  const ttfLoader = new TTFLoader();

  function loadJsonFont(url) {
    return new Promise((resolve, reject) => {
      jsonFontLoader.load(url, resolve, undefined, reject);
    });
  }

  async function loadFontForStyle(styleKey) {
    const spec = CATALOG.font_styles[styleKey];
    if (!spec) return null;
    if (fontCache[styleKey]) return fontCache[styleKey];
    if (fontLoadPromises[styleKey]) return fontLoadPromises[styleKey];

    fontLoadPromises[styleKey] = (async () => {
      try {
        const res = await fetch(spec.ttfUrl, { mode: 'cors' });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const buf = await res.arrayBuffer();

        ttfLoader.reversed = false;
        let parsed = jsonFontLoader.parse(ttfLoader.parse(buf.slice(0)));
        const testO = parsed.generateShapes('O', 100) || [];
        const hasCleanHole = testO.length === 1 && testO[0].holes && testO[0].holes.length === 1;

        if (!hasCleanHole) {
          ttfLoader.reversed = true;
          const alt = jsonFontLoader.parse(ttfLoader.parse(buf.slice(0)));
          const altO = alt.generateShapes('O', 100) || [];
          if (altO.length === 1 && altO[0].holes && altO[0].holes.length === 1) {
            parsed = alt;
          }
        }
        ttfLoader.reversed = false;

        fontCache[styleKey] = parsed;
        if (!loadedFontFallback) loadedFontFallback = parsed;
        return parsed;
      } catch (err) {
        ttfLoader.reversed = false;
        try {
          const fallbackFont = await loadJsonFont(spec.fallbackJsonUrl);
          fontCache[styleKey] = fallbackFont;
          if (!loadedFontFallback) loadedFontFallback = fallbackFont;
          return fallbackFont;
        } catch (_) {
          return loadedFontFallback;
        }
      } finally {
        if (state.font_style === styleKey) {
          buildPlaqueModel();
        }
      }
    })();

    return fontLoadPromises[styleKey];
  }

  // Canonical counter-clockwise rounded rectangle Shape (outer boundary)
  function createRoundedRectShape(width, height, radius) {
    const shape = new THREE.Shape();
    const x = -width / 2;
    const y = -height / 2;
    shape.moveTo(x + radius, y);
    shape.lineTo(x + width - radius, y);
    shape.quadraticCurveTo(x + width, y, x + width, y + radius);
    shape.lineTo(x + width, y + height - radius);
    shape.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
    shape.lineTo(x + radius, y + height);
    shape.quadraticCurveTo(x, y + height, x, y + height - radius);
    shape.lineTo(x, y + radius);
    shape.quadraticCurveTo(x, y, x + radius, y);
    return shape;
  }

  function ensureWinding(pts, wantClockwise) {
    const cloned = pts.map(p => new THREE.Vector2(p.x, p.y));
    if (THREE.ShapeUtils.isClockWise(cloned) !== wantClockwise) {
      cloned.reverse();
    }
    return cloned;
  }

  // Canonical clockwise circular Path (for mounting standoff cutouts)
  function createCirclePath(cx, cy, radius, segments = 24) {
    const pts = [];
    for (let i = 0; i < segments; i++) {
      const theta = (i / segments) * Math.PI * 2;
      pts.push(new THREE.Vector2(
        cx + Math.cos(theta) * radius,
        cy - Math.sin(theta) * radius
      ));
    }
    const cwPts = ensureWinding(pts, true);
    const path = new THREE.Path(cwPts);
    path.closePath();
    return path;
  }

  function sampleCleanPoints(curvePath, divisions = 8) {
    const raw = curvePath.getPoints(divisions);
    const cleaned = [];
    for (let i = 0; i < raw.length; i++) {
      const pt = raw[i];
      if (!Number.isFinite(pt.x) || !Number.isFinite(pt.y)) continue;
      const prev = cleaned[cleaned.length - 1];
      if (prev && Math.hypot(pt.x - prev.x, pt.y - prev.y) < 1e-4) continue;
      cleaned.push(new THREE.Vector2(pt.x, pt.y));
    }
    if (cleaned.length > 2) {
      const first = cleaned[0];
      const last = cleaned[cleaned.length - 1];
      if (Math.hypot(first.x - last.x, first.y - last.y) < 1e-4) {
        cleaned.pop();
      }
    }
    if (cleaned.length < 3) return null;
    if (Math.abs(THREE.ShapeUtils.area(cleaned)) <= 1e-5) return null;
    return cleaned;
  }

  // ─── Procedural 45° Chamfered Athletic Octagonal Block Digits (0–9) ────
  const ATHLETIC_DIGIT_DEFS = {
    '0': {
      w: 0.68,
      outer: [
        [0.13, 0.00], [0.55, 0.00], [0.68, 0.13], [0.68, 0.87],
        [0.55, 1.00], [0.13, 1.00], [0.00, 0.87], [0.00, 0.13]
      ],
      holes: [
        [[0.21, 0.20], [0.21, 0.80], [0.47, 0.80], [0.47, 0.20]]
      ]
    },
    '1': {
      w: 0.56,
      outer: [
        [0.06, 0.00], [0.50, 0.00], [0.54, 0.04], [0.54, 0.19],
        [0.39, 0.19], [0.39, 1.00], [0.19, 1.00], [0.04, 0.85],
        [0.04, 0.69], [0.18, 0.69], [0.18, 0.19], [0.02, 0.19],
        [0.02, 0.04]
      ],
      holes: []
    },
    '2': {
      w: 0.68,
      outer: [
        [0.00, 0.00], [0.68, 0.00], [0.68, 0.20], [0.21, 0.20],
        [0.21, 0.40], [0.55, 0.40], [0.68, 0.53], [0.68, 0.87],
        [0.55, 1.00], [0.13, 1.00], [0.00, 0.87], [0.00, 0.69],
        [0.21, 0.69], [0.21, 0.80], [0.47, 0.80], [0.47, 0.60],
        [0.13, 0.60], [0.00, 0.47]
      ],
      holes: []
    },
    '3': {
      w: 0.68,
      outer: [
        [0.13, 0.00], [0.55, 0.00], [0.68, 0.13], [0.68, 0.41],
        [0.60, 0.50], [0.68, 0.59], [0.68, 0.87], [0.55, 1.00],
        [0.13, 1.00], [0.00, 0.87], [0.00, 0.71], [0.21, 0.71],
        [0.21, 0.80], [0.47, 0.80], [0.47, 0.59], [0.22, 0.59],
        [0.22, 0.41], [0.47, 0.41], [0.47, 0.20], [0.21, 0.20],
        [0.21, 0.29], [0.00, 0.29], [0.00, 0.13]
      ],
      holes: []
    },
    '4': {
      w: 0.70,
      outer: [
        [0.41, 0.00], [0.62, 0.00], [0.62, 0.25], [0.70, 0.25],
        [0.70, 0.44], [0.62, 0.44], [0.62, 1.00], [0.35, 1.00],
        [0.00, 0.44], [0.00, 0.25], [0.41, 0.25]
      ],
      holes: [
        [[0.20, 0.44], [0.41, 0.77], [0.41, 0.44]]
      ]
    },
    '5': {
      w: 0.68,
      outer: [
        [0.13, 0.00], [0.55, 0.00], [0.68, 0.13], [0.68, 0.50],
        [0.55, 0.63], [0.21, 0.63], [0.21, 0.80], [0.64, 0.80],
        [0.64, 1.00], [0.02, 1.00], [0.02, 0.44], [0.47, 0.44],
        [0.47, 0.20], [0.21, 0.20], [0.21, 0.29], [0.00, 0.29],
        [0.00, 0.13]
      ],
      holes: []
    },
    '6': {
      w: 0.68,
      outer: [
        [0.13, 0.00], [0.55, 0.00], [0.68, 0.13], [0.68, 0.47],
        [0.55, 0.60], [0.21, 0.60], [0.21, 0.80], [0.47, 0.80],
        [0.47, 0.72], [0.68, 0.72], [0.68, 0.87], [0.55, 1.00],
        [0.13, 1.00], [0.00, 0.87], [0.00, 0.13]
      ],
      holes: [
        [[0.21, 0.20], [0.21, 0.41], [0.47, 0.41], [0.47, 0.20]]
      ]
    },
    '7': {
      w: 0.66,
      outer: [
        [0.18, 0.00], [0.40, 0.00], [0.66, 0.79], [0.66, 1.00],
        [0.00, 1.00], [0.00, 0.71], [0.20, 0.71], [0.20, 0.80],
        [0.43, 0.80]
      ],
      holes: []
    },
    '8': {
      w: 0.68,
      outer: [
        [0.13, 0.00], [0.55, 0.00], [0.68, 0.13], [0.68, 0.39],
        [0.60, 0.50], [0.68, 0.61], [0.68, 0.87], [0.55, 1.00],
        [0.13, 1.00], [0.00, 0.87], [0.00, 0.61], [0.08, 0.50],
        [0.00, 0.39], [0.00, 0.13]
      ],
      holes: [
        [[0.21, 0.19], [0.21, 0.41], [0.47, 0.41], [0.47, 0.19]],
        [[0.21, 0.59], [0.21, 0.81], [0.47, 0.81], [0.47, 0.59]]
      ]
    }
  };
  // 9 is exact 180-degree rotational mirror of 6
  ATHLETIC_DIGIT_DEFS['9'] = {
    w: ATHLETIC_DIGIT_DEFS['6'].w,
    outer: ATHLETIC_DIGIT_DEFS['6'].outer.map(([x, y]) => [+(0.68 - x).toFixed(4), +(1.00 - y).toFixed(4)]),
    holes: ATHLETIC_DIGIT_DEFS['6'].holes.map(h => h.map(([x, y]) => [+(0.68 - x).toFixed(4), +(1.00 - y).toFixed(4)]))
  };

  function getAthleticBlockDigit(ch, fontSize) {
    const def = ATHLETIC_DIGIT_DEFS[ch];
    if (!def) return null;
    const outerPts = def.outer.map(([x, y]) => new THREE.Vector2(x * fontSize, y * fontSize));
    const holePtsList = def.holes.map(h => h.map(([x, y]) => new THREE.Vector2(x * fontSize, y * fontSize)));
    return {
      advance: def.w * fontSize,
      contours: [{ outerPts, holePtsList }]
    };
  }

  function extractRawCharContours(ch, fontSize, curveDivisions, useProceduralDigits, activeFont, resolution, glyphs) {
    if (useProceduralDigits && /^[0-9]$/.test(ch)) {
      const proc = getAthleticBlockDigit(ch, fontSize);
      if (proc) {
        return { advance: proc.advance, contours: proc.contours };
      }
    }

    if (!activeFont) {
      return { advance: fontSize * 0.62, contours: [] };
    }

    const glyphMeta = glyphs[ch] || glyphs['?'];
    if (!glyphMeta) {
      return { advance: fontSize * 0.50, contours: [] };
    }

    const glyphShapes = activeFont.generateShapes(ch, fontSize) || [];
    const advance = typeof glyphMeta.ha === 'number'
      ? (glyphMeta.ha / resolution) * fontSize
      : fontSize * 0.65;

    const contours = [];
    for (const shape of glyphShapes) {
      const outerPts = sampleCleanPoints(shape, curveDivisions);
      if (!outerPts) continue;

      const holePtsList = [];
      for (const hole of (shape.holes || [])) {
        const holePts = sampleCleanPoints(hole, curveDivisions);
        if (!holePts) continue;
        holePtsList.push(holePts);
      }

      contours.push({ outerPts, holePtsList });
    }

    return { advance, contours };
  }

  // Builds centered & auto-fitted per-character 2D contours in plaque XY coordinates
  function buildCharGlyphLayouts(text, fontSize, maxWidth, maxHeight, targetY, curveDivisions, fontStyleKey, activeFont, verticalStack = false) {
    if (!text) {
      return { characters: [], effectiveFontSize: fontSize };
    }

    const fontSpec = CATALOG.font_styles[fontStyleKey] || CATALOG.font_styles.athletic_block;
    const useProceduralDigits = Boolean(fontSpec.useProceduralDigits);
    const normalizedText = verticalStack ? text.replace(/\s+/g, ' ').trim() : text;
    if (!normalizedText) {
      return { characters: [], effectiveFontSize: fontSize };
    }

    const chars = Array.from(normalizedText);
    const extraSpacing = fontSize * 0.055;
    const resolution = activeFont?.data?.resolution || 1000;
    const glyphs = activeFont?.data?.glyphs || {};

    let minX = Infinity, maxX = -Infinity, minY = Infinity, maxY = -Infinity;
    const rawChars = [];

    if (verticalStack) {
      const charGap = fontSize * 0.10;
      const wordGap = fontSize * 0.40;
      let cursorY = 0;
      let pendingGap = 0;

      for (const ch of chars) {
        if (ch === ' ') {
          if (rawChars.length > 0) {
            pendingGap = Math.max(pendingGap, wordGap);
          }
          continue;
        }

        const extracted = extractRawCharContours(
          ch, fontSize, curveDivisions, useProceduralDigits, activeFont, resolution, glyphs
        );
        if (!extracted.contours || extracted.contours.length === 0) {
          continue;
        }

        let gMinX = Infinity, gMaxX = -Infinity, gMinY = Infinity, gMaxY = -Infinity;
        for (const c of extracted.contours) {
          for (const p of c.outerPts) {
            if (p.x < gMinX) gMinX = p.x;
            if (p.x > gMaxX) gMaxX = p.x;
            if (p.y < gMinY) gMinY = p.y;
            if (p.y > gMaxY) gMaxY = p.y;
          }
        }
        if (!Number.isFinite(gMinX)) {
          continue;
        }

        if (rawChars.length > 0) {
          cursorY -= pendingGap;
        }

        const gCenterX = (gMinX + gMaxX) / 2;
        const actualH = Math.max(gMaxY - gMinY, 1e-4);
        const slotH = Math.max(actualH, fontSize * 0.18);
        const dx = -gCenterX;
        const dy = cursorY - (slotH - actualH) / 2 - gMaxY;

        const shiftedContours = extracted.contours.map(c => ({
          outerPts: c.outerPts.map(p => {
            const sx = p.x + dx;
            const sy = p.y + dy;
            if (sx < minX) minX = sx;
            if (sx > maxX) maxX = sx;
            if (sy < minY) minY = sy;
            if (sy > maxY) maxY = sy;
            return new THREE.Vector2(sx, sy);
          }),
          holePtsList: c.holePtsList.map(h => h.map(p => new THREE.Vector2(p.x + dx, p.y + dy)))
        }));

        rawChars.push({ char: ch, contours: shiftedContours });
        cursorY -= slotH;
        pendingGap = charGap;
      }
    } else {
      let cursorX = 0;

      for (const ch of chars) {
        if (ch === ' ') {
          const sp = glyphs[' '];
          const spAdv = sp && typeof sp.ha === 'number' ? (sp.ha / resolution) * fontSize : fontSize * 0.35;
          cursorX += spAdv + extraSpacing;
          continue;
        }

        const extracted = extractRawCharContours(
          ch, fontSize, curveDivisions, useProceduralDigits, activeFont, resolution, glyphs
        );

        if (extracted.contours.length > 0) {
          const shiftedContours = extracted.contours.map(c => ({
            outerPts: c.outerPts.map(p => {
              const sx = p.x + cursorX;
              const sy = p.y;
              if (sx < minX) minX = sx;
              if (sx > maxX) maxX = sx;
              if (sy < minY) minY = sy;
              if (sy > maxY) maxY = sy;
              return new THREE.Vector2(sx, sy);
            }),
            holePtsList: c.holePtsList.map(h => h.map(p => new THREE.Vector2(p.x + cursorX, p.y)))
          }));
          rawChars.push({ char: ch, contours: shiftedContours });
        }
        cursorX += extracted.advance + extraSpacing;
      }
    }

    if (rawChars.length === 0 || !Number.isFinite(minX)) {
      return { characters: [], effectiveFontSize: fontSize };
    }

    const rawW = Math.max(maxX - minX, 1e-4);
    const rawH = Math.max(maxY - minY, 1e-4);
    const centerX = (minX + maxX) / 2;
    const centerY = (minY + maxY) / 2;
    const fitScale = verticalStack
      ? Math.min(maxWidth / rawW, maxHeight / rawH)
      : Math.min(1, maxWidth / rawW, maxHeight / rawH);

    const characters = rawChars.map(entry => ({
      char: entry.char,
      contours: entry.contours.map(c => ({
        outerPts: ensureWinding(
          c.outerPts.map(p => new THREE.Vector2((p.x - centerX) * fitScale, (p.y - centerY) * fitScale + targetY)),
          false
        ),
        holePtsList: c.holePtsList.map(h => ensureWinding(
          h.map(p => new THREE.Vector2((p.x - centerX) * fitScale, (p.y - centerY) * fitScale + targetY)),
          true
        ))
      }))
    }));

    return { characters, effectiveFontSize: fontSize * fitScale };
  }

  function clearGroup(group) {
    while (group.children.length > 0) {
      const child = group.children[0];
      if (child.geometry) child.geometry.dispose();
      if (child.material) {
        if (Array.isArray(child.material)) {
          child.material.forEach(m => m && m.dispose());
        } else {
          child.material.dispose();
        }
      }
      group.remove(child);
    }
  }

  function addLayoutToAcrylicAndAcm(
    layout,
    extrusionDepth,
    bevelThickness,
    bevelScale,
    bevelSizeMax,
    zAcrylicMount,
    acrylicMaterial,
    acmDepth,
    acmFaceMat,
    acmEdgeMat,
    safeHalfW,
    safeHalfH,
    isCncCut,
    acmHolesList,
    acmIslandsQueue
  ) {
    for (const chEntry of layout.characters) {
      for (const contour of chEntry.contours) {
        // 1. Independent 3D Acrylic Digit/Character Mesh
        const charShape = new THREE.Shape(contour.outerPts);
        charShape.closePath();
        for (const holePts of contour.holePtsList) {
          const hPath = new THREE.Path(holePts);
          hPath.closePath();
          charShape.holes.push(hPath);
        }

        const bevelSize = Math.min(bevelSizeMax, layout.effectiveFontSize * bevelScale);
        let charGeo;
        try {
          charGeo = new THREE.ExtrudeGeometry(charShape, {
            depth: extrusionDepth,
            bevelEnabled: true,
            bevelThickness: bevelThickness,
            bevelSize: bevelSize,
            bevelOffset: -bevelSize,
            bevelSegments: 2,
            curveSegments: 8
          });
        } catch (err) {
          charGeo = new THREE.ExtrudeGeometry(charShape, {
            depth: extrusionDepth,
            bevelEnabled: false,
            curveSegments: 8
          });
        }

        charGeo.computeBoundingBox();
        const backOffsetZ = charGeo.boundingBox ? -charGeo.boundingBox.min.z : 0;

        const charMesh = new THREE.Mesh(charGeo, acrylicMaterial);
        charMesh.position.z = backOffsetZ + zAcrylicMount;
        charMesh.castShadow = true;
        charMesh.receiveShadow = true;
        acrylicDigitsLayer.add(charMesh);

        // 2. Register Matching CNC Cutout Hole + Inner Island ONLY when cnc_cut_acm is active
        if (isCncCut) {
          const fitsSafely = contour.outerPts.every(
            p => Math.abs(p.x) < safeHalfW && Math.abs(p.y) < safeHalfH
          );
          if (fitsSafely) {
            const cutoutPts = ensureWinding(contour.outerPts, true);
            const cutoutPath = new THREE.Path(cutoutPts);
            cutoutPath.closePath();
            acmHolesList.push(cutoutPath);

            for (const holePts of contour.holePtsList) {
              const islandFits = holePts.every(
                p => Math.abs(p.x) < safeHalfW && Math.abs(p.y) < safeHalfH
              );
              if (islandFits) {
                const islandPts = ensureWinding(holePts, false);
                acmIslandsQueue.push({ islandPts, acmDepth, acmFaceMat, acmEdgeMat });
              }
            }
          }
        }
      }
    }
  }

  function createAcrylicMaterial(acrylicSpec, envKey, finishKey) {
    if (acrylicSpec && acrylicSpec.isMirror) {
      const mirrorCubeMap = getMirrorCubeMap(envKey, finishKey);
      const isGold = acrylicSpec.mirrorTint === 'gold';

      const mirrorFaceMat = new THREE.MeshPhongMaterial({
        color: isGold ? 0xb8862e : 0x22262c,
        emissive: 0x000000,
        specular: acrylicSpec.mirrorSpecular || (isGold ? 0xffe4a0 : 0xe2e8f0),
        shininess: isGold ? 185 : 240,
        envMap: mirrorCubeMap,
        combine: THREE.MixOperation,
        reflectivity: 0.94
      });
      activeMirrorMaterials.push(mirrorFaceMat);

      const mirrorEdgeMat = new THREE.MeshPhysicalMaterial({
        color: isGold ? 0xd9a84a : acrylicSpec.color,
        metalness: isGold ? 0.95 : 1.0,
        roughness: isGold ? 0.13 : 0.05,
        clearcoat: isGold ? 0.80 : 1.0,
        clearcoatRoughness: isGold ? 0.09 : 0.03,
        envMapIntensity: isGold ? 1.25 : 1.75
      });

      return [mirrorFaceMat, mirrorEdgeMat];
    }

    return new THREE.MeshStandardMaterial({
      color: acrylicSpec.color,
      metalness: acrylicSpec.metalness,
      roughness: acrylicSpec.roughness,
      envMapIntensity: acrylicSpec.envMapIntensity ?? 1.0
    });
  }

  function buildPlaqueModel() {
    clearGroup(standoffsRearLayer);
    clearGroup(sintraBackLayer);
    clearGroup(acrylicDigitsLayer);
    clearGroup(acmFrontLayer);
    clearGroup(standoffsCapLayer);
    clearGroup(wallContactShadowsLayer);
    activeMirrorMaterials = [];

    const sizeSpec = CATALOG.sizes[state.size] || CATALOG.sizes.medium;
    const acmSpec = CATALOG.acm_finishes[state.acm_finish] || CATALOG.acm_finishes.matte_black;
    const acrylicSpec = CATALOG.acrylic_finishes[state.acrylic_finish] || CATALOG.acrylic_finishes.mirror_gold;
    const sintraSpec = CATALOG.sintra_colors[state.sintra_color] || CATALOG.sintra_colors.black;
    const standoffSpec = CATALOG.standoff_finishes[state.standoff_finish] || CATALOG.standoff_finishes.silver;
    const fontSpec = CATALOG.font_styles[state.font_style] || CATALOG.font_styles.athletic_block;
    const isCncCut = state.construction_style === 'cnc_cut_acm';
    const isVertical = Boolean(sizeSpec.isVertical || state.size === 'vertical');

    const activeFont = fontCache[state.font_style] || loadedFontFallback;

    const width = isVertical ? sizeSpec.w : (state.plaque_type === 'business' ? sizeSpec.w * 1.08 : sizeSpec.w);
    const height = isVertical ? sizeSpec.h : (state.plaque_type === 'business' ? sizeSpec.h * 0.95 : sizeSpec.h);
    const cornerRadius = 0.28;

    // ─── Materials ───────────────────────────────────────────────────────
    const sintraMat = new THREE.MeshStandardMaterial({
      color: sintraSpec.color,
      roughness: sintraSpec.roughness,
      metalness: sintraSpec.metalness,
      envMapIntensity: sintraSpec.envMapIntensity ?? 0.50
    });

    const acmFaceMat = new THREE.MeshPhysicalMaterial({
      color: acmSpec.color,
      metalness: acmSpec.metalness,
      roughness: acmSpec.roughness,
      envMapIntensity: acmSpec.envMapIntensity ?? 1.0,
      map: acmSpec.isBrushed ? brushedMaps.colorMap : null,
      bumpMap: acmSpec.isBrushed ? brushedMaps.bumpMap : matteAcmMaps.bumpMap,
      bumpScale: acmSpec.isBrushed ? 0.008 : 0.0032,
      roughnessMap: acmSpec.isBrushed ? null : matteAcmMaps.roughnessMap,
      clearcoat: acmSpec.isBrushed ? 0.18 : 0.12,
      clearcoatRoughness: acmSpec.isBrushed ? 0.35 : 0.52
    });

    const acmEdgeMat = new THREE.MeshPhysicalMaterial({
      color: acmSpec.edgeColor,
      roughness: 0.42,
      metalness: 0.45,
      clearcoat: 0.20,
      clearcoatRoughness: 0.40,
      envMapIntensity: 0.85
    });

    const acrylicMat = createAcrylicMaterial(acrylicSpec, state.environment, state.acrylic_finish);

    const standoffMat = new THREE.MeshPhysicalMaterial({
      color: standoffSpec.color,
      metalness: standoffSpec.metalness,
      roughness: standoffSpec.roughness,
      clearcoat: 0.35,
      clearcoatRoughness: 0.22,
      envMapIntensity: standoffSpec.envMapIntensity ?? 1.25
    });

    const standoffCapMat = standoffMat.clone();
    if (state.standoff_finish === 'gold' || state.standoff_finish === 'silver') {
      standoffCapMat.map = radialBrushedCapMap;
      if (state.standoff_finish === 'gold') {
        standoffCapMat.color.setHex(0xffffff);
      }
      standoffCapMat.needsUpdate = true;
    }

    const gasketMat = new THREE.MeshStandardMaterial({
      color: 0x0b0c0e,
      roughness: 0.88,
      metalness: 0.04
    });

    // ─── Floating Architectural Plaque Shadow on Rear Wall ───────────────
    const floatShadowPlane = new THREE.Mesh(
      new THREE.PlaneGeometry(width + 1.15, height + 1.15),
      new THREE.MeshBasicMaterial({
        map: plaqueFloatShadowTexture,
        transparent: true,
        opacity: 0.42,
        depthWrite: false
      })
    );
    floatShadowPlane.position.set(0.03, -0.08, 0.004);
    wallContactShadowsLayer.add(floatShadowPlane);

    // ─── 1. Two Machined Lateral Standoffs + Chamfered Caps + Cushion Washers ───
    const mountPoints = isVertical
      ? [[0, height / 2 - 0.38], [0, -(height / 2 - 0.38)]]
      : [[-(width / 2 - 0.34), 0], [width / 2 - 0.34, 0]];

    const barrelGeo = new THREE.CylinderGeometry(0.11, 0.11, 0.50, 32);
    barrelGeo.rotateX(Math.PI / 2);

    const rearSpacerGeo = new THREE.CylinderGeometry(0.125, 0.125, 0.014, 32);
    rearSpacerGeo.rotateX(Math.PI / 2);

    const frontWasherGeo = new THREE.CylinderGeometry(0.140, 0.140, 0.012, 32);
    frontWasherGeo.rotateX(Math.PI / 2);

    // Chamfered machined front cap profile via LatheGeometry
    const capProfile = [
      new THREE.Vector2(0.0, 0.0),
      new THREE.Vector2(0.136, 0.0),
      new THREE.Vector2(0.136, 0.058),
      new THREE.Vector2(0.116, 0.080),
      new THREE.Vector2(0.0, 0.080)
    ];
    const capGeo = new THREE.LatheGeometry(capProfile, 36);
    capGeo.rotateX(Math.PI / 2);

    const frontFaceZ = isCncCut ? 0.147 : 0.000;
    const contactGeo = new THREE.PlaneGeometry(0.55, 0.55);

    mountPoints.forEach(([cx, cy]) => {
      const barrel = new THREE.Mesh(barrelGeo.clone(), standoffMat.clone());
      barrel.position.set(cx, cy, -0.37); // Spans -0.62 (wall) to -0.12 (rear of Sintra or Solid ACM)
      barrel.castShadow = true;
      standoffsRearLayer.add(barrel);

      const rearWasher = new THREE.Mesh(rearSpacerGeo.clone(), gasketMat.clone());
      rearWasher.position.set(cx, cy, -0.127);
      standoffsRearLayer.add(rearWasher);

      const frontWasher = new THREE.Mesh(frontWasherGeo.clone(), gasketMat.clone());
      frontWasher.position.set(cx, cy, frontFaceZ + 0.006);
      standoffsCapLayer.add(frontWasher);

      const cap = new THREE.Mesh(capGeo.clone(), standoffCapMat.clone());
      cap.position.set(cx, cy, frontFaceZ + 0.012);
      cap.castShadow = true;
      standoffsCapLayer.add(cap);

      const contactDisc = new THREE.Mesh(
        contactGeo.clone(),
        new THREE.MeshBasicMaterial({
          map: contactShadowTexture,
          transparent: true,
          opacity: 0.72,
          depthWrite: false
        })
      );
      contactDisc.position.set(cx, cy, 0.002); // Sits directly on the wall plane at wallGroup (z = -0.62)
      wallContactShadowsLayer.add(contactDisc);
    });

    barrelGeo.dispose();
    rearSpacerGeo.dispose();
    frontWasherGeo.dispose();
    capGeo.dispose();
    contactGeo.dispose();
    standoffMat.dispose();
    standoffCapMat.dispose();
    gasketMat.dispose();

    // ─── 2. Black Sintra PVC Backing Layer (CNC Cut Mode Only) ───────────
    if (isCncCut) {
      const sintraShape = createRoundedRectShape(width, height, cornerRadius);
      mountPoints.forEach(([cx, cy]) => {
        sintraShape.holes.push(createCirclePath(cx, cy, 0.095, 20));
      });

      const sintraGeo = new THREE.ExtrudeGeometry(sintraShape, {
        depth: 0.12,
        bevelEnabled: false,
        curveSegments: 10
      });
      const sintraMesh = new THREE.Mesh(sintraGeo, sintraMat);
      sintraMesh.position.z = -0.12; // Flush front surface at z = 0.000
      sintraMesh.castShadow = true;
      sintraMesh.receiveShadow = true;
      sintraBackLayer.add(sintraMesh);
    } else {
      sintraMat.dispose();
    }

    // ─── 3. Individual 3D Acrylic Digits & Subtitle + ACM Plate ──────────
    // CNC mode: visible thick 0.145 ACM front plate at z=0.002..0.147 + recessed 0.086 acrylic shadow box
    // Raised mode: solid 0.120 ACM at z=-0.120..0.000 + bold 0.197 tall protruding acrylic numbers
    const acmDepth = isCncCut ? 0.145 : 0.120;
    const acmPosZ = isCncCut ? 0.002 : -0.120;
    const zAcrylicMount = isCncCut ? 0.000 : 0.002;
    const primaryExtrudeDepth = isCncCut ? 0.068 : 0.165;
    const primaryBevelThickness = isCncCut ? 0.009 : 0.016;
    const subtitleExtrudeDepth = isCncCut ? 0.062 : 0.085;
    const subtitleBevelThickness = isCncCut ? 0.006 : 0.008;
    const dividerExtrudeDepth = isCncCut ? 0.060 : 0.065;
    const dividerBevelThickness = isCncCut ? 0.005 : 0.006;

    const acmShape = createRoundedRectShape(width, height, cornerRadius);
    const acmHolesList = [];
    const acmIslandsQueue = [];

    mountPoints.forEach(([cx, cy]) => {
      acmHolesList.push(createCirclePath(cx, cy, 0.095, 20));
    });

    const primaryStr = (state.primary_text || '428').trim().toUpperCase();
    const subtitleStr = isVertical ? '' : (state.subtitle_text || '').trim().toUpperCase();

    const safeHalfW = isVertical ? (width / 2 - 0.14) : (width / 2 - 0.50);
    const safeHalfH = isVertical ? (height / 2 - 0.54) : (height / 2 - 0.16);
    const maxTextWidth = isVertical ? 1.65 : (width - 1.24);

    // Hero Primary 3D Text (Protagonist Scale; spans full height between standoffs on Vertical Column)
    const primaryMaxH = isVertical
      ? 5.20
      : (subtitleStr ? 1.82 : 2.25);
    const primaryTargetY = isVertical
      ? 0.0
      : (subtitleStr ? 0.36 : 0.0);
    const basePrimarySize = isVertical
      ? 1.0
      : (state.plaque_type === 'house' ? (subtitleStr ? 1.85 : 2.20) : (subtitleStr ? 1.15 : 1.35));

    const primaryLayout = buildCharGlyphLayouts(
      primaryStr,
      basePrimarySize,
      maxTextWidth,
      primaryMaxH,
      primaryTargetY,
      8,
      state.font_style,
      activeFont,
      isVertical
    );

    addLayoutToAcrylicAndAcm(
      primaryLayout,
      primaryExtrudeDepth,
      primaryBevelThickness,
      fontSpec.bevelScale,
      fontSpec.maxPrimaryBevel,
      zAcrylicMount,
      acrylicMat,
      acmDepth,
      acmFaceMat,
      acmEdgeMat,
      safeHalfW,
      safeHalfH,
      isCncCut,
      acmHolesList,
      acmIslandsQueue
    );

    // Optional Secondary Subtitle & Slim Architectural Divider Bar (Only for horizontal plaques)
    if (!isVertical && subtitleStr) {
      const subTargetY = -1.06;
      const subMaxH = 0.28;
      const baseSubSize = 0.28;

      const subLayout = buildCharGlyphLayouts(
        subtitleStr,
        baseSubSize,
        maxTextWidth,
        subMaxH,
        subTargetY,
        6,
        state.font_style,
        activeFont,
        false
      );

      addLayoutToAcrylicAndAcm(
        subLayout,
        subtitleExtrudeDepth,
        subtitleBevelThickness,
        fontSpec.bevelScale,
        fontSpec.maxSubBevel,
        zAcrylicMount,
        acrylicMat,
        acmDepth,
        acmFaceMat,
        acmEdgeMat,
        safeHalfW,
        safeHalfH,
        isCncCut,
        acmHolesList,
        acmIslandsQueue
      );

      const dividerW = Math.min(width * 0.38, 2.0);
      const dividerH = 0.032;
      const dividerY = -0.72;

      const divShape = createRoundedRectShape(dividerW, dividerH, 0.015);
      const divPtsRaw = sampleCleanPoints(divShape, 4);
      if (divPtsRaw) {
        const divPtsAcrylic = ensureWinding(
          divPtsRaw.map(p => new THREE.Vector2(p.x, p.y + dividerY)),
          false
        );
        const divAcrylicShape = new THREE.Shape(divPtsAcrylic);
        divAcrylicShape.closePath();

        const divGeo = new THREE.ExtrudeGeometry(divAcrylicShape, {
          depth: dividerExtrudeDepth,
          bevelEnabled: true,
          bevelThickness: dividerBevelThickness,
          bevelSize: 0.0025,
          bevelOffset: -0.0025,
          bevelSegments: 2
        });
        divGeo.computeBoundingBox();
        const divBackZ = divGeo.boundingBox ? -divGeo.boundingBox.min.z : 0;
        const divMesh = new THREE.Mesh(divGeo, acrylicMat);
        divMesh.position.z = divBackZ + zAcrylicMount;
        divMesh.castShadow = true;
        divMesh.receiveShadow = true;
        acrylicDigitsLayer.add(divMesh);

        if (isCncCut) {
          const divFits = divPtsAcrylic.every(
            p => Math.abs(p.x) < safeHalfW && Math.abs(p.y) < safeHalfH
          );
          if (divFits) {
            const divCutoutPts = ensureWinding(divPtsAcrylic, true);
            const divCutoutPath = new THREE.Path(divCutoutPts);
            divCutoutPath.closePath();
            acmHolesList.push(divCutoutPath);
          }
        }
      }
    }

    // ─── 4. Front ACM Plate (CNC Cutout Holes OR Solid Panel) ───────────
    acmHolesList.forEach(h => acmShape.holes.push(h));

    const acmBevelThickness = 0.008;
    const acmBodyDepth = Math.max(0.02, acmDepth - acmBevelThickness * 2);
    let acmGeo;
    try {
      acmGeo = new THREE.ExtrudeGeometry(acmShape, {
        depth: acmBodyDepth,
        bevelEnabled: true,
        bevelThickness: acmBevelThickness,
        bevelSize: 0.007,
        bevelOffset: -0.007,
        bevelSegments: 2,
        curveSegments: 14
      });
    } catch (err) {
      // Safe fallback to plain ACM with mounting holes if an unusual glyph trips Earcut
      const fallbackAcm = createRoundedRectShape(width, height, cornerRadius);
      mountPoints.forEach(([cx, cy]) => {
        fallbackAcm.holes.push(createCirclePath(cx, cy, 0.095, 20));
      });
      acmGeo = new THREE.ExtrudeGeometry(fallbackAcm, {
        depth: acmDepth,
        bevelEnabled: false,
        curveSegments: 12
      });
    }

    acmGeo.computeBoundingBox();
    const acmBackOffsetZ = acmGeo.boundingBox ? -acmGeo.boundingBox.min.z : 0;
    const acmMesh = new THREE.Mesh(acmGeo, [acmFaceMat, acmEdgeMat]);
    acmMesh.position.z = acmBackOffsetZ + acmPosZ;
    acmMesh.castShadow = true;
    acmMesh.receiveShadow = true;
    acmFrontLayer.add(acmMesh);

    // Floating Inner Counter Islands of the ACM Plate (CNC Cut Mode Only)
    if (isCncCut) {
      for (const isl of acmIslandsQueue) {
        try {
          const islandShape = new THREE.Shape(isl.islandPts);
          islandShape.closePath();
          const islandGeo = new THREE.ExtrudeGeometry(islandShape, {
            depth: isl.acmDepth,
            bevelEnabled: false,
            curveSegments: 8
          });
          const islandMesh = new THREE.Mesh(islandGeo, [isl.acmFaceMat, isl.acmEdgeMat]);
          islandMesh.position.z = 0.002;
          islandMesh.castShadow = true;
          islandMesh.receiveShadow = true;
          acmFrontLayer.add(islandMesh);
        } catch (_) {
          // Ignore degenerate micro-islands
        }
      }
    }
  }

  // Load initial typeface (procedural Athletic Block digits render immediately) & build initial model
  loadFontForStyle(state.font_style);
  buildPlaqueModel();

  // Quietly preload the remaining font styles in the background for instant switching
  setTimeout(() => {
    Object.keys(CATALOG.font_styles).forEach(key => {
      if (key !== state.font_style) loadFontForStyle(key);
    });
  }, 600);

  // ─── Camera Preset & Exploded Assembly Animation Loop ──────────────────
  const targetCameraPos = new THREE.Vector3(0, 0.05, 8.6);
  const targetControlsLook = new THREE.Vector3(0, 0, 0);
  let cameraAnimating = false;
  let currentCamKey = 'front';

  const CAM_PRESETS = {
    front:   { pos: [0, 0.05, 8.6],   look: [0, 0, 0] },
    angle:   { pos: [4.3, 2.1, 7.5],  look: [0, 0, 0] },
    back:    { pos: [0, 0.05, -8.6],  look: [0, 0, 0] },
    profile: { pos: [7.8, 0.35, 2.2], look: [0, 0, 0] },
    mounts:  { pos: [2.6, 1.65, 3.6], look: [1.8, 1.0, 0] }
  };

  controls.autoRotate = false;
  controls.autoRotateSpeed = 3.2;

  function applyCameraPreset(camKey) {
    currentCamKey = camKey || 'front';
    const sizeSpec = CATALOG.sizes[state.size] || CATALOG.sizes.medium;
    const camScale = sizeSpec.camScale || 1.0;
    const isVertical = Boolean(sizeSpec.isVertical || state.size === 'vertical');

    if (currentCamKey === 'mounts') {
      const width = isVertical ? sizeSpec.w : (state.plaque_type === 'business' ? sizeSpec.w * 1.08 : sizeSpec.w);
      const height = isVertical ? sizeSpec.h : (state.plaque_type === 'business' ? sizeSpec.h * 0.95 : sizeSpec.h);
      const cx = isVertical ? 0 : (width / 2 - 0.34);
      const cy = isVertical ? (height / 2 - 0.38) : 0;
      targetControlsLook.set(cx, cy, 0);
      targetCameraPos.set(cx + 1.15, cy + 0.55, 3.20);
    } else {
      const preset = CAM_PRESETS[currentCamKey] || CAM_PRESETS.front;
      const offsetX = 0;
      targetCameraPos.set(
        preset.pos[0] * camScale + offsetX,
        preset.pos[1] * camScale,
        preset.pos[2] * camScale
      );
      targetControlsLook.set(preset.look[0] + offsetX, preset.look[1], preset.look[2]);
    }
    cameraAnimating = true;
  }

  const btnSpin360 = document.getElementById('btnSpin360');

  document.querySelectorAll('.cam-rect-btn[data-cam]').forEach(btn => {
    btn.addEventListener('click', () => {
      controls.autoRotate = false;
      btnSpin360?.classList.remove('active');
      document.querySelectorAll('.cam-rect-btn[data-cam]').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      applyCameraPreset(btn.dataset.cam);
    });
  });

  btnSpin360?.addEventListener('click', () => {
    const nextSpin = !controls.autoRotate;
    controls.autoRotate = nextSpin;
    cameraAnimating = false;
    btnSpin360.classList.toggle('active', nextSpin);
    if (nextSpin) {
      document.querySelectorAll('.cam-rect-btn[data-cam]').forEach(b => b.classList.remove('active'));
    }
  });

  controls.addEventListener('start', () => {
    cameraAnimating = false;
    controls.autoRotate = false;
    btnSpin360?.classList.remove('active');
  });

  let explodeProgress = 0;

  function animate() {
    requestAnimationFrame(animate);

    // Smooth camera preset transitions
    if (cameraAnimating) {
      camera.position.lerp(targetCameraPos, 0.08);
      controls.target.lerp(targetControlsLook, 0.08);
      if (camera.position.distanceTo(targetCameraPos) < 0.03) {
        cameraAnimating = false;
      }
    }

    // Smooth Exploded Assembly View per active Construction Style
    const targetExplode = state.exploded ? 1.0 : 0.0;
    explodeProgress += (targetExplode - explodeProgress) * 0.09;

    if (state.construction_style === 'cnc_cut_acm') {
      // Back → Front: 1. Rear Standoffs → 2. Black Sintra → 3. Acrylic Digits → 4. CNC ACM Plate → 5. Front Caps
      standoffsRearLayer.position.z = -explodeProgress * 1.60;
      sintraBackLayer.position.z    = -explodeProgress * 0.80;
      acrylicDigitsLayer.position.z =  explodeProgress * 0.15;
      acmFrontLayer.position.z      =  explodeProgress * 1.15;
      standoffsCapLayer.position.z  =  explodeProgress * 1.65;
      wallGroup.position.z          = -0.62 - explodeProgress * 1.65;
    } else {
      // Back → Front: 1. Rear Standoffs → 2. Solid ACM Plate → 3. Raised Acrylic Digits → 4. Front Caps
      standoffsRearLayer.position.z = -explodeProgress * 1.45;
      sintraBackLayer.position.z    =  0;
      acmFrontLayer.position.z      = -explodeProgress * 0.45;
      acrylicDigitsLayer.position.z =  explodeProgress * 0.55;
      standoffsCapLayer.position.z  =  explodeProgress * 1.30;
      wallGroup.position.z          = -0.62 - explodeProgress * 1.50;
    }

    wallGroup.visible = (camera.position.z > -0.45);
    controls.update();
    renderer.render(scene, camera);
  }
  animate();

  window.addEventListener('resize', () => {
    if (!container) return;
    camera.aspect = container.clientWidth / container.clientHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(container.clientWidth, container.clientHeight);
  });

  // ─── UI Reactivity, Pricing Updates & Browser Event Bridge ────────────
  let lastSavedSubtitle = document.getElementById('subtitleTextInput')?.value || 'QUEEN ST';

  function updatePricingAndSummaryUI() {
    const sizeSpec = CATALOG.sizes[state.size] || CATALOG.sizes.medium;
    const constructionSpec = CATALOG.construction_styles[state.construction_style] || CATALOG.construction_styles.raised_acrylic;
    const fontSpec = CATALOG.font_styles[state.font_style] || CATALOG.font_styles.athletic_block;
    const acmSpec = CATALOG.acm_finishes[state.acm_finish] || CATALOG.acm_finishes.matte_black;
    const acrylicSpec = CATALOG.acrylic_finishes[state.acrylic_finish] || CATALOG.acrylic_finishes.mirror_gold;
    const sintraSpec = CATALOG.sintra_colors[state.sintra_color] || CATALOG.sintra_colors.black;
    const standoffSpec = CATALOG.standoff_finishes[state.standoff_finish] || CATALOG.standoff_finishes.silver;
    const isCncCut = state.construction_style === 'cnc_cut_acm';
    const isVertical = Boolean(sizeSpec.isVertical || state.size === 'vertical');

    state.base_price_cad = sizeSpec.price;
    state.cnc_surcharge_cad = isCncCut ? (sizeSpec.cncSurcharge || 0) : 0;
    state.plaque_subtotal_cad = Math.round((state.base_price_cad + state.cnc_surcharge_cad) * 100) / 100;
    const isDirectShipping = state.delivery_method === 'shipping';
    const activeShipping = isDirectShipping ? (Number(state.shipping_cad) || 0) : 0;
    state.subtotal_cad = Math.round((state.plaque_subtotal_cad + activeShipping) * 100) / 100;
    state.hst_cad = Math.round(state.subtotal_cad * 0.15 * 100) / 100;
    state.total_cad = Math.round((state.subtotal_cad + state.hst_cad) * 100) / 100;

    const fmtDisplayNum = (val) => Number.isInteger(val) ? String(val) : Number(val).toFixed(2);
    const fmtDisplayPrice = fmtDisplayNum(state.subtotal_cad) + ' CAD';
    const elPriceHero = document.getElementById('plaque-price-hero');
    const elPriceLabel = document.getElementById('plaque-price-label');
    const elPriceBreakdown = document.getElementById('plaque-price-breakdown');
    if (elPriceHero) elPriceHero.textContent = fmtDisplayPrice;
    if (elPriceLabel) {
      elPriceLabel.textContent = (isDirectShipping && activeShipping > 0) ? 'Plaque + Shipping' : 'Plaque price';
    }
    if (elPriceBreakdown) {
      if (isDirectShipping && activeShipping > 0) {
        elPriceBreakdown.textContent = `Plaque ${fmtDisplayNum(state.plaque_subtotal_cad)} + Canada Post ${activeShipping.toFixed(2)} CAD`;
        elPriceBreakdown.classList.remove('d-none');
      } else {
        elPriceBreakdown.textContent = '';
        elPriceBreakdown.classList.add('d-none');
      }
    }

    const fmtSub = '$' + state.subtotal_cad.toFixed(2);
    const fmtHst = '$' + state.hst_cad.toFixed(2);
    const fmtTot = '$' + state.total_cad.toFixed(2) + ' CAD';

    const elPriceSub = document.getElementById('price-subtotal');
    const elPriceHst = document.getElementById('price-hst');
    const elPriceTot = document.getElementById('price-total');
    if (elPriceSub) elPriceSub.textContent = fmtSub;
    if (elPriceHst) elPriceHst.textContent = fmtHst;
    if (elPriceTot) elPriceTot.textContent = fmtTot;

    const submitLabel = document.getElementById('btnSubmitLabel');
    const submitTotal = document.getElementById('btn-submit-total');
    if (submitTotal) {
      submitTotal.textContent = fmtTot;
    }
    if (submitLabel) {
      submitLabel.textContent = !PLAQUE_ORDERING_ENABLED
        ? 'Order now — Coming Soon'
        : (state.payment_method === 'interac' ? 'Order via Interac' : 'Order now');
    }

    // Update dynamic prices inside size & construction selects (without $ sign)
    const selectConstruction = document.getElementById('selectConstructionStyle');
    if (selectConstruction) {
      const cncOpt = selectConstruction.querySelector('option[value="cnc_cut_acm"]');
      if (cncOpt) {
        cncOpt.textContent = `CNC cut ACM (+${sizeSpec.cncSurcharge || 10} CAD)`;
      }
    }

    const selectSize = document.getElementById('selectSize');
    if (selectSize) {
      Array.from(selectSize.options).forEach(opt => {
        const sSpec = CATALOG.sizes[opt.value];
        if (sSpec) {
          opt.textContent = sSpec.shortLabel;
        }
      });
    }

    const elSizePill = document.getElementById('viewer-size-pill');
    if (elSizePill && sizeSpec.dimsLabel) {
      elSizePill.textContent = sizeSpec.dimsLabel;
    }

    const elConstructionDesc = document.getElementById('viewer-construction-desc');
    if (elConstructionDesc) {
      elConstructionDesc.textContent = isCncCut
        ? 'CNC cut ACM with inlaid acrylic & Sintra backing, plus standoffs.'
        : 'ACM with raised acrylic digits, plus standoffs.';
    }

    // Update viewer footer summaries (kept safe if removed)
    const backingDetail = isCncCut
      ? `${sintraSpec.shortName} • 2 Lateral ${standoffSpec.shortName} Standoffs`
      : `2 Lateral ${standoffSpec.shortName} Standoffs`;

    const summaryFinish = document.getElementById('summary-finish-name');
    const summarySize = document.getElementById('summary-size-dims');
    if (summaryFinish) {
      summaryFinish.textContent = `${constructionSpec.shortName} • ${acmSpec.shortName} ACM + ${acrylicSpec.shortName}`;
    }
    if (summarySize) {
      summarySize.textContent = `${sizeSpec.shortLabel} • ${fontSpec.shortName} • ${backingDetail}`;
    }

    const legendPill = document.getElementById('assemblyLegendPill');
    if (legendPill) {
      const legendText = isCncCut
        ? `1. ${standoffSpec.shortName} Standoffs → 2. ${sintraSpec.shortName} → 3. Acrylic Digits → 4. CNC Cut ACM → 5. Standoff Caps`
        : `1. ${standoffSpec.shortName} Standoffs → 2. Solid ACM Plate → 3. Raised Acrylic Digits → 4. Standoff Caps`;
      legendPill.innerHTML = `<i class="bi bi-layers-half text-info me-1"></i> ${legendText}`;
    }

    const sintraWrap = document.getElementById('sintraSelectorWrap');
    if (sintraWrap) {
      sintraWrap.classList.toggle('d-none', !isCncCut);
    }

    const typeLabel = state.plaque_type === 'business' ? 'Business Signage' : 'House Plaque';
    const viewerSpec = document.getElementById('viewer-spec-text');
    if (viewerSpec) {
      viewerSpec.textContent = `${typeLabel} • ${sizeSpec.shortLabel}`;
    }

    // Optional engraving & Vertical Column visibility
    const engravingGroup = document.getElementById('engravingSelectorGroup');
    const selectEngraving = document.getElementById('selectEngravingMode');
    const subtitleGroup = document.getElementById('subtitleInputGroup');
    const subtitleHint = document.getElementById('subtitle-vertical-hint');
    const engravingOff = selectEngraving && selectEngraving.value === 'none';

    if (engravingGroup) engravingGroup.classList.toggle('d-none', isVertical);
    if (subtitleGroup) subtitleGroup.classList.toggle('d-none', isVertical || engravingOff);
    if (subtitleHint) subtitleHint.classList.toggle('d-none', !isVertical);

    resetCheckoutKey();
  }

  function dispatchPlaqueUpdate() {
    window.dispatchEvent(new CustomEvent('update-3d-plaque', { detail: { ...state } }));
  }

  window.addEventListener('update-3d-plaque', () => {
    try {
      updatePricingAndSummaryUI();
    } catch (err) {
      console.error('UI summary update error:', err);
    }
    buildPlaqueModel();
  });

  // Live Text Inputs
  const primaryInput = document.getElementById('primaryTextInput');
  const subtitleInput = document.getElementById('subtitleTextInput');

  primaryInput?.addEventListener('input', (e) => {
    state.primary_text = e.target.value || ' ';
    dispatchPlaqueUpdate();
  });

  subtitleInput?.addEventListener('input', (e) => {
    lastSavedSubtitle = e.target.value;
    const mode = document.getElementById('selectEngravingMode')?.value || 'text';
    state.subtitle_text = mode === 'none' ? '' : e.target.value;
    dispatchPlaqueUpdate();
  });

  // Minimalist Select Controls Bindings
  document.getElementById('selectPlaqueType')?.addEventListener('change', (e) => {
    state.plaque_type = e.target.value;
    const pLabel = document.getElementById('primaryTextLabel');
    const pHelper = document.getElementById('primaryTextHelper');

    if (state.plaque_type === 'business') {
      if (pLabel) pLabel.textContent = 'Business name';
      if (pHelper) pHelper.textContent = 'Enter company name or suite (up to 24 chars).';
      if (primaryInput && primaryInput.value === '428') {
        primaryInput.value = 'POU TECH';
        state.primary_text = primaryInput.value;
        if (subtitleInput) {
          subtitleInput.value = 'CHARLOTTETOWN';
          lastSavedSubtitle = subtitleInput.value;
          if ((document.getElementById('selectEngravingMode')?.value || 'text') !== 'none') {
            state.subtitle_text = subtitleInput.value;
          }
        }
      }
    } else {
      if (pLabel) pLabel.textContent = 'House number';
      if (pHelper) pHelper.textContent = 'Enter 2 to 4 digits (up to 24 chars).';
      if (primaryInput && primaryInput.value === 'POU TECH') {
        primaryInput.value = '428';
        state.primary_text = primaryInput.value;
        if (subtitleInput) {
          subtitleInput.value = 'QUEEN ST';
          lastSavedSubtitle = subtitleInput.value;
          if ((document.getElementById('selectEngravingMode')?.value || 'text') !== 'none') {
            state.subtitle_text = subtitleInput.value;
          }
        }
      }
    }
    dispatchPlaqueUpdate();
  });

  document.getElementById('selectSize')?.addEventListener('change', (e) => {
    state.size = e.target.value;
    dispatchPlaqueUpdate();
    applyCameraPreset(currentCamKey);
  });

  document.getElementById('selectConstructionStyle')?.addEventListener('change', (e) => {
    state.construction_style = e.target.value;
    dispatchPlaqueUpdate();
  });

  document.getElementById('selectFontStyle')?.addEventListener('change', (e) => {
    state.font_style = e.target.value;
    dispatchPlaqueUpdate();
    if (!fontCache[state.font_style]) {
      loadFontForStyle(state.font_style);
    }
  });

  document.getElementById('selectAcmFinish')?.addEventListener('change', (e) => {
    state.acm_finish = e.target.value;
    dispatchPlaqueUpdate();
  });

  document.getElementById('selectAcrylicFinish')?.addEventListener('change', (e) => {
    state.acrylic_finish = e.target.value;
    dispatchPlaqueUpdate();
  });

  document.getElementById('selectSintraColor')?.addEventListener('change', (e) => {
    state.sintra_color = e.target.value;
    dispatchPlaqueUpdate();
  });

  document.getElementById('selectStandoffFinish')?.addEventListener('change', (e) => {
    state.standoff_finish = e.target.value;
    dispatchPlaqueUpdate();
  });

  document.getElementById('selectEngravingMode')?.addEventListener('change', (e) => {
    if (e.target.value === 'none') {
      if (subtitleInput) lastSavedSubtitle = subtitleInput.value;
      state.subtitle_text = '';
    } else {
      state.subtitle_text = subtitleInput ? (subtitleInput.value || lastSavedSubtitle) : lastSavedSubtitle;
    }
    dispatchPlaqueUpdate();
  });

  document.getElementById('selectDeliveryMethod')?.addEventListener('change', (e) => {
    state.delivery_method = e.target.value;
    const shipPanel = document.getElementById('shippingFieldsContainer');
    if (shipPanel) {
      shipPanel.classList.toggle('d-none', state.delivery_method !== 'shipping');
    }
    if (state.delivery_method === 'shipping') {
      scheduleCanadaPostQuote(true);
    } else {
      state.shipping_cad = 0;
      updatePricingAndSummaryUI();
    }
  });

  document.getElementById('selectPaymentMethod')?.addEventListener('change', (e) => {
    state.payment_method = e.target.value;
    updatePricingAndSummaryUI();
  });

  // Assembly Exploded / Assemble Mode Buttons
  const btnViewExploded = document.getElementById('btnViewExploded');
  const btnViewAssemble = document.getElementById('btnViewAssemble');

  function setExplodedMode(isExploded) {
    state.exploded = Boolean(isExploded);
    btnViewExploded?.classList.toggle('active', state.exploded);
    btnViewAssemble?.classList.toggle('active', !state.exploded);

    const legendPill = document.getElementById('assemblyLegendPill');
    if (legendPill) {
      legendPill.classList.toggle('d-none', !state.exploded);
    }
    if (state.exploded && currentCamKey === 'front') {
      const angleBtn = document.querySelector('.cam-rect-btn[data-cam="angle"]');
      if (angleBtn) angleBtn.click();
    }
    dispatchPlaqueUpdate();
  }

  btnViewExploded?.addEventListener('click', () => setExplodedMode(true));
  btnViewAssemble?.addEventListener('click', () => setExplodedMode(false));

  // ─── Canada Post Hybrid Automatic Lowest-Rate Quote ───────────────────
  let quoteDebounceTimer = null;
  let quoteRequestSeq = 0;

  async function fetchCanadaPostQuote() {
    if (state.delivery_method !== 'shipping') return;
    const seq = ++quoteRequestSeq;

    const elSpinner = document.getElementById('shippingQuoteSpinner');
    const elService = document.getElementById('shippingQuoteService');
    const elEta = document.getElementById('shippingQuoteEta');
    const elRate = document.getElementById('shippingQuoteRate');

    elSpinner?.classList.remove('d-none');

    const postal = (document.getElementById('shippingPostal')?.value || '').trim();
    const province = (document.getElementById('shippingProvince')?.value || 'PE').trim();

    try {
      const response = await fetch(apiEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'shipping_quote',
          size: state.size,
          construction_style: state.construction_style,
          shipping_postal_code: postal,
          shipping_province: province
        })
      });
      const result = await response.json();
      if (seq !== quoteRequestSeq || state.delivery_method !== 'shipping') return;

      if (result.success && result.data) {
        const q = result.data;
        state.shipping_cad = Number(q.shipping_cad) || 0;
        state.shipping_service = q.service_name || 'Canada Post Regular Parcel';
        state.shipping_eta = q.estimated_days || '2–6 business days';
        state.shipping_source = q.source || 'canada_post_estimate';

        if (elService) elService.textContent = state.shipping_service + ' (Lowest Rate)';
        if (elEta) {
          const modeLabel = state.shipping_source === 'canada_post_api' ? 'Live Canada Post' : 'Canada Post Est.';
          elEta.textContent = `${modeLabel} · ${state.shipping_eta}`;
        }
        if (elRate) elRate.textContent = state.shipping_cad.toFixed(2) + ' CAD';

        updatePricingAndSummaryUI();
      }
    } catch (err) {
      if (seq === quoteRequestSeq && elEta) {
        elEta.textContent = 'Shipping rate will be calculated at checkout';
      }
    } finally {
      if (seq === quoteRequestSeq) {
        elSpinner?.classList.add('d-none');
      }
    }
  }

  function scheduleCanadaPostQuote(immediate = false) {
    if (state.delivery_method !== 'shipping') return;
    if (quoteDebounceTimer) clearTimeout(quoteDebounceTimer);
    if (immediate) {
      fetchCanadaPostQuote();
    } else {
      quoteDebounceTimer = setTimeout(fetchCanadaPostQuote, 300);
    }
  }

  document.getElementById('selectSize')?.addEventListener('change', () => {
    if (state.delivery_method === 'shipping') scheduleCanadaPostQuote(true);
  });
  document.getElementById('selectConstructionStyle')?.addEventListener('change', () => {
    if (state.delivery_method === 'shipping') scheduleCanadaPostQuote(true);
  });
  document.getElementById('shippingProvince')?.addEventListener('change', () => {
    if (state.delivery_method === 'shipping') scheduleCanadaPostQuote(true);
  });
  document.getElementById('shippingPostal')?.addEventListener('input', () => {
    if (state.delivery_method === 'shipping') scheduleCanadaPostQuote(false);
  });

  ['shippingAddress1', 'shippingAddress2', 'shippingCity', 'shippingProvince', 'shippingPostal', 'customerName', 'customerEmail', 'customerPhone', 'shippingCountry', 'shippingNotes'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      el.addEventListener('input', resetCheckoutKey);
      el.addEventListener('change', resetCheckoutKey);
    }
  });

  // ─── Checkout & Unified Order Submission ──────────────────────────────
  const PLAQUE_ORDERING_ENABLED = <?php echo $plaqueOrderingEnabled ? 'true' : 'false'; ?>;
  const apiEndpoint = "<?php echo BASE_URL; ?>/includes/plaque_api.php";
  const alertBox = document.getElementById('checkoutAlertBox');
  const confirmPanel = document.getElementById('orderConfirmationPanel');
  const btnSubmitOrder = document.getElementById('btnSubmitOrder');
  const spinnerSubmitOrder = document.getElementById('spinnerSubmitOrder');

  function scrollToFormAlert() {
    alertBox?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  function showAlert(type, message) {
    alertBox.className = `alert alert-${type} py-2 small rounded-3 mb-3`;
    alertBox.innerHTML = message;
    alertBox.classList.remove('d-none');
    scrollToFormAlert();
  }

  function hideAlert() {
    alertBox.classList.add('d-none');
  }

  function capturePlaqueSnapshot() {
    try {
      if (renderer && scene && camera) {
        renderer.render(scene, camera);
        const w = renderer.domElement.width;
        const h = renderer.domElement.height;
        if (w > 0 && h > 0) {
          const exportCanvas = document.createElement('canvas');
          exportCanvas.width = Math.min(w, 900);
          exportCanvas.height = Math.round(exportCanvas.width * (h / w));
          const ctx = exportCanvas.getContext('2d');
          if (ctx) {
            ctx.fillStyle = '#f3f3f1';
            ctx.fillRect(0, 0, exportCanvas.width, exportCanvas.height);
            ctx.drawImage(renderer.domElement, 0, 0, exportCanvas.width, exportCanvas.height);
            return exportCanvas.toDataURL('image/jpeg', 0.82);
          }
        }
        return renderer.domElement.toDataURL('image/jpeg', 0.82);
      }
    } catch (e) {
      console.warn('Could not capture plaque 3D snapshot:', e);
    }
    return null;
  }

  function getCustomerPayload(paymentMethod) {
    const email = (document.getElementById('customerEmail')?.value || '').trim();
    const name = (document.getElementById('customerName')?.value || '').trim() || (email ? email.split('@')[0] : 'Customer');
    const phone = (document.getElementById('customerPhone')?.value || '').trim();
    const primary = (document.getElementById('primaryTextInput')?.value || '').trim();
    const activeSizeSpec = CATALOG.sizes[state.size] || CATALOG.sizes.medium;
    const isVerticalSize = Boolean(activeSizeSpec.isVertical || state.size === 'vertical');
    const engravingDisabled = document.getElementById('selectEngravingMode')?.value === 'none';
    const subtitle = (isVerticalSize || engravingDisabled) ? '' : (document.getElementById('subtitleTextInput')?.value || '').trim();

    if (!primary) {
      showAlert('warning', '<i class="bi bi-exclamation-triangle-fill me-1"></i> Please enter the house number or primary text for your plaque.');
      document.getElementById('primaryTextInput')?.focus();
      return null;
    }
    if (!email) {
      showAlert('warning', '<i class="bi bi-exclamation-triangle-fill me-1"></i> Please enter your email address.');
      document.getElementById('customerEmail')?.focus();
      return null;
    }

    const deliveryMethod = document.getElementById('selectDeliveryMethod')?.value || state.delivery_method || 'pickup';
    if (!deliveryMethod || deliveryMethod === '') {
      showAlert('warning', '<i class="bi bi-exclamation-triangle-fill me-1"></i> Please choose shipping or pickup.');
      document.getElementById('selectDeliveryMethod')?.focus();
      return null;
    }
    const shipAddr1 = (document.getElementById('shippingAddress1')?.value || '').trim();
    const shipAddr2 = (document.getElementById('shippingAddress2')?.value || '').trim();
    const shipCity = (document.getElementById('shippingCity')?.value || '').trim();
    const shipProv = (document.getElementById('shippingProvince')?.value || '').trim();
    const shipPostal = (document.getElementById('shippingPostal')?.value || '').trim();
    const shipCountry = (document.getElementById('shippingCountry')?.value || 'Canada').trim();
    const shipNotes = (document.getElementById('shippingNotes')?.value || '').trim();

    if (deliveryMethod === 'shipping') {
      if (!shipAddr1 || !shipCity || !shipProv || !shipPostal) {
        showAlert('warning', '<i class="bi bi-exclamation-triangle-fill me-1"></i> Please complete your shipping street address, city, province, and postal code.');
        if (!shipAddr1) document.getElementById('shippingAddress1')?.focus();
        else if (!shipCity) document.getElementById('shippingCity')?.focus();
        else if (!shipPostal) document.getElementById('shippingPostal')?.focus();
        return null;
      }
    }

    const snapshotImage = capturePlaqueSnapshot();

    return {
      action: 'create_order',
      customer_name: name,
      customer_email: email,
      customer_phone: phone,
      delivery_method: deliveryMethod,
      shipping_address_line1: shipAddr1,
      shipping_address_line2: shipAddr2,
      shipping_city: shipCity,
      shipping_province: shipProv,
      shipping_postal_code: shipPostal,
      shipping_country: shipCountry,
      shipping_instructions: shipNotes,
      preview_image: snapshotImage,
      plaque_type: state.plaque_type,
      construction_style: state.construction_style,
      font_style: state.font_style,
      primary_text: primary,
      subtitle_text: subtitle,
      acm_finish: state.acm_finish,
      acrylic_finish: state.acrylic_finish,
      sintra_color: state.sintra_color,
      standoff_finish: state.standoff_finish,
      size: state.size,
      payment_method: paymentMethod,
      idempotency_key: getOrCreateCheckoutKey()
    };
  }

  // Single Action Button: Trigger Payment with Card (Helcim) or Order with Interac
  btnSubmitOrder?.addEventListener('click', async () => {
    if (!PLAQUE_ORDERING_ENABLED) return;
    if (isSubmittingOrder) return;
    hideAlert();
    const method = state.payment_method || 'helcim';
    const payload = getCustomerPayload(method);
    if (!payload) return;

    isSubmittingOrder = true;
    btnSubmitOrder.disabled = true;
    spinnerSubmitOrder?.classList.remove('d-none');

    try {
      if (method === 'helcim') {
        if (activeHelcimOrder && activeHelcimOrder.idempotency_key === payload.idempotency_key && activeHelcimOrder.checkout_token) {
          spinnerSubmitOrder?.classList.add('d-none');
          window.dispatchEvent(new CustomEvent('open-helcim-checkout', {
            detail: { checkoutToken: activeHelcimOrder.checkout_token }
          }));
          return;
        }

        try {
          const response = await fetch(apiEndpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
          });
          const result = await response.json();

          spinnerSubmitOrder?.classList.add('d-none');

          if (!result.success || !result.data?.checkout_token) {
            btnSubmitOrder.disabled = false;
            showAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i> ' + (result.message || 'Could not initialize Helcim card checkout. You can also select Interac e-Transfer.'));
            return;
          }

          const constructionFallback = (CATALOG.construction_styles[payload.construction_style] || {}).name || payload.construction_style;
          const fontFallback = (CATALOG.font_styles[payload.font_style] || {}).name || payload.font_style;
          const acmFallback = (CATALOG.acm_finishes[payload.acm_finish] || {}).name || payload.acm_finish;
          const acrylicFallback = (CATALOG.acrylic_finishes[payload.acrylic_finish] || {}).name || payload.acrylic_finish;
          const sintraFallback = (CATALOG.sintra_colors[payload.sintra_color] || {}).name || payload.sintra_color;
          const standoffFallback = (CATALOG.standoff_finishes[payload.standoff_finish] || {}).name || payload.standoff_finish;
          const sizeFallback = (CATALOG.sizes[payload.size] || {}).label || payload.size;
          const deliveryFallback = payload.delivery_method === 'shipping'
            ? `Direct Shipping to ${payload.shipping_address_line1}, ${payload.shipping_city}, ${payload.shipping_province} ${payload.shipping_postal_code}, Canada`
            : 'Pick up in Store — 180 Belvedere Ave, Charlottetown, PEI, C1A 2Z1, Canada';

          activeHelcimOrder = {
            ...payload,
            checkout_token: result.data.checkout_token,
            order_id: result.data.order_id,
            order_number: result.data.order_number,
            subtotal_cad: result.data.subtotal_cad,
            plaque_subtotal_cad: result.data.plaque_subtotal_cad,
            shipping_cad: result.data.shipping_cad,
            shipping_service: result.data.shipping_service,
            hst_cad: result.data.hst_cad,
            total_cad: result.data.total_cad,
            delivery_method: payload.delivery_method,
            delivery_summary: result.data.delivery_summary || deliveryFallback,
            construction_style_label: result.data.construction_style_label || constructionFallback,
            font_style_label: result.data.font_style_label || fontFallback,
            acm_finish_label: result.data.acm_finish_label || acmFallback,
            acrylic_finish_label: result.data.acrylic_finish_label || acrylicFallback,
            sintra_color_label: result.data.sintra_color_label || sintraFallback,
            standoff_finish_label: result.data.standoff_finish_label || standoffFallback,
            finish_label: result.data.finish_label || `${acmFallback} + ${acrylicFallback}`,
            size_label: result.data.size_label || sizeFallback
          };

          // Dispatch open-helcim-checkout custom event and invoke official HelcimPay.js iframe
          window.dispatchEvent(new CustomEvent('open-helcim-checkout', {
            detail: { checkoutToken: result.data.checkout_token }
          }));

        } catch (err) {
          spinnerSubmitOrder?.classList.add('d-none');
          btnSubmitOrder.disabled = false;
          showAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i> Network error while initializing checkout. Please try again.');
        }
      } else {
        // Interac e-Transfer Submission
        try {
          const response = await fetch(apiEndpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
          });
          const result = await response.json();

          spinnerSubmitOrder?.classList.add('d-none');

          if (!result.success) {
            btnSubmitOrder.disabled = false;
            showAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i> ' + (result.message || 'Unable to submit order.'));
            return;
          }

          currentCheckoutKey = null;

        const d = result.data;
        const constructionFallback = (CATALOG.construction_styles[payload.construction_style] || {}).name || payload.construction_style;
        const fontFallback = (CATALOG.font_styles[payload.font_style] || {}).name || payload.font_style;
        const acmFallback = (CATALOG.acm_finishes[payload.acm_finish] || {}).name || payload.acm_finish;
        const acrylicFallback = (CATALOG.acrylic_finishes[payload.acrylic_finish] || {}).name || payload.acrylic_finish;
        const sintraFallback = (CATALOG.sintra_colors[payload.sintra_color] || {}).name || payload.sintra_color;
        const standoffFallback = (CATALOG.standoff_finishes[payload.standoff_finish] || {}).name || payload.standoff_finish;
        const sizeFallback = (CATALOG.sizes[payload.size] || {}).label || payload.size;
        const deliveryFallback = payload.delivery_method === 'shipping'
          ? `Direct Shipping to ${payload.shipping_address_line1}, ${payload.shipping_city}, ${payload.shipping_province} ${payload.shipping_postal_code}, Canada`
          : 'Pick up in Store — 180 Belvedere Ave, Charlottetown, PEI, C1A 2Z1, Canada';

        confirmPanel.className = 'confirmation-box bg-warning bg-opacity-10 border border-warning text-light';
        confirmPanel.innerHTML = `
          <div class="d-flex align-items-center gap-2 text-warning fw-bold mb-2">
            <i class="bi bi-bank2 fs-4"></i>
            <span>Order Reserved &mdash; Interac e-Transfer Instructions</span>
          </div>
          <p class="small text-light mb-2">
            Your custom 3D plaque order has been registered in our production portal. To start fabrication, please send an <strong>Interac e-Transfer</strong> with the details below:
          </p>
          <div class="p-3 rounded-3 bg-dark bg-opacity-75 small mb-2">
            <div class="mb-1"><span class="text-secondary">Recipient Email:</span> <strong class="text-warning font-monospace">${d.interac_email || 'contact@pixellaserprints.ca'}</strong></div>
            ${Number(d.shipping_cad) > 0 ? `<div class="mb-1"><span class="text-secondary">Shipping (${d.shipping_service || 'Canada Post'}):</span> <strong class="text-light">$${Number(d.shipping_cad).toFixed(2)} CAD</strong></div>` : ''}
            <div class="mb-1"><span class="text-secondary">Amount (incl. 15% PEI HST):</span> <strong class="text-info fs-6">$${Number(d.total_cad).toFixed(2)} CAD</strong></div>
            <div class="mb-1"><span class="text-secondary">Message / Reference #:</span> <strong class="text-white font-monospace">${d.order_number}</strong></div>
            <hr class="border-secondary border-opacity-25 my-2">
            <div class="mb-1"><span class="text-secondary">Construction:</span> <strong class="text-light">${d.construction_style_label || constructionFallback}</strong></div>
            <div class="mb-1"><span class="text-secondary">Font Style:</span> <strong class="text-light">${d.font_style_label || fontFallback}</strong></div>
            <div class="mb-1"><span class="text-secondary">Front Plate (ACM):</span> <strong class="text-light">${d.acm_finish_label || acmFallback}</strong></div>
            <div class="mb-1"><span class="text-secondary">3D Digits (Acrylic):</span> <strong class="text-light">${d.acrylic_finish_label || acrylicFallback}</strong></div>
            ${payload.construction_style === 'cnc_cut_acm' ? `<div class="mb-1"><span class="text-secondary">Sintra Backing (6mm):</span> <strong class="text-light">${d.sintra_color_label || sintraFallback}</strong></div>` : ''}
            <div class="mb-1"><span class="text-secondary">Standoffs:</span> <strong class="text-light">2 Lateral ${d.standoff_finish_label || standoffFallback}</strong></div>
            <div class="mb-1"><span class="text-secondary">Fulfillment:</span> <strong class="text-light">${d.delivery_summary || deliveryFallback}</strong></div>
            <div><span class="text-secondary">Size:</span> <strong class="text-light">${d.size_label || sizeFallback}</strong></div>
          </div>
          <div class="small text-secondary">
            <i class="bi bi-info-circle me-1"></i> Auto-deposit is enabled. Include your order number <strong>${d.order_number}</strong> in the transfer message.
          </div>
        `;
        confirmPanel.classList.remove('d-none');
        btnSubmitOrder.classList.add('d-none');
        confirmPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

      } catch (err) {
        spinnerSubmitOrder?.classList.add('d-none');
        btnSubmitOrder.disabled = false;
        showAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i> Network error submitting your order. Please try again.');
      }
    }
    } finally {
      isSubmittingOrder = false;
    }
  });

  // Helcim Sandbox Test Modal for Developer / Testing Mode
  function showHelcimTestModal(token) {
    let modal = document.getElementById('helcimTestModal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'helcimTestModal';
      modal.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.78);backdrop-filter:blur(8px);z-index:99999;display:flex;align-items:center;justify-content:center;padding:16px;';
      document.body.appendChild(modal);
    }

    const totalFmt = activeHelcimOrder ? ('$' + Number(activeHelcimOrder.total_cad).toFixed(2) + ' CAD') : '$69.00 CAD';
    const orderNum = activeHelcimOrder ? activeHelcimOrder.order_number : 'PLP-TEST';

    modal.innerHTML = `
      <div style="background:#0f172a;border:1.5px solid rgba(59,130,246,0.4);border-radius:20px;max-width:440px;width:100%;padding:24px;color:#f8fafc;box-shadow:0 25px 50px rgba(0,0,0,0.85);font-family:sans-serif;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
          <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:36px;height:36px;border-radius:10px;background:#2563eb;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(37,99,235,0.4);">
              <i class="bi bi-credit-card-2-front-fill" style="color:#fff;font-size:1.1rem;"></i>
            </div>
            <div>
              <div style="font-weight:700;font-size:1rem;line-height:1.2;">HelcimPay.js Simulator</div>
              <div style="font-size:0.72rem;color:#38bdf8;">Sandbox Test Checkout Mode</div>
            </div>
          </div>
          <button type="button" id="btnCancelHelcimTest" style="background:none;border:none;color:#94a3b8;font-size:1.4rem;cursor:pointer;padding:0 4px;line-height:1;">&times;</button>
        </div>

        <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:12px;padding:14px;margin-bottom:16px;font-size:0.83rem;">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
            <span style="color:#94a3b8;">Order Reference:</span>
            <span style="font-weight:600;font-family:monospace;color:#fff;">${orderNum}</span>
          </div>
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
            <span style="color:#94a3b8;">Customer:</span>
            <span style="color:#fff;">${activeHelcimOrder?.customer_name || 'Customer'}</span>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;padding-top:6px;border-top:1px solid rgba(255,255,255,0.08);">
            <span style="color:#94a3b8;">Total to Authorize:</span>
            <span style="font-weight:700;color:#38bdf8;font-size:1.1rem;">${totalFmt}</span>
          </div>
        </div>

        <div style="margin-bottom:12px;">
          <label style="display:block;font-size:0.75rem;color:#94a3b8;margin-bottom:5px;">Simulated Card Number</label>
          <input type="text" value="4500 •••• •••• 0001 (Visa Test)" readonly style="width:100%;padding:10px 13px;border-radius:10px;background:rgba(15,23,42,0.9);border:1px solid rgba(255,255,255,0.18);color:#fff;font-size:0.88rem;box-sizing:border-box;">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px;">
          <div>
            <label style="display:block;font-size:0.75rem;color:#94a3b8;margin-bottom:5px;">Expiry</label>
            <input type="text" value="12/28" readonly style="width:100%;padding:10px 13px;border-radius:10px;background:rgba(15,23,42,0.9);border:1px solid rgba(255,255,255,0.18);color:#fff;font-size:0.88rem;box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block;font-size:0.75rem;color:#94a3b8;margin-bottom:5px;">CVV</label>
            <input type="text" value="123" readonly style="width:100%;padding:10px 13px;border-radius:10px;background:rgba(15,23,42,0.9);border:1px solid rgba(255,255,255,0.18);color:#fff;font-size:0.88rem;box-sizing:border-box;">
          </div>
        </div>

        <div style="display:grid;gap:8px;">
          <button type="button" id="btnConfirmHelcimTest" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);border:none;color:#fff;padding:13px;border-radius:12px;font-weight:700;font-size:0.95rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 8px 20px rgba(37,99,235,0.5);">
            <i class="bi bi-shield-check"></i> Authorize &amp; Pay ${totalFmt}
          </button>
          <button type="button" id="btnCancelHelcimTest2" style="background:transparent;border:1px solid rgba(255,255,255,0.15);color:#94a3b8;padding:10px;border-radius:12px;font-size:0.85rem;cursor:pointer;">
            Cancel
          </button>
        </div>

        <div style="margin-top:14px;text-align:center;font-size:0.7rem;color:#64748b;">
          <i class="bi bi-info-circle me-1"></i> Simulated checkout for test/review. Order notification will be dispatched to <strong>test@poutechnologies.com</strong>.
        </div>
      </div>
    `;

    modal.style.display = 'flex';

    const closeModal = () => {
      modal.style.display = 'none';
      if (btnSubmitOrder) btnSubmitOrder.disabled = false;
      if (spinnerSubmitOrder) spinnerSubmitOrder.classList.add('d-none');
    };

    document.getElementById('btnCancelHelcimTest')?.addEventListener('click', closeModal);
    document.getElementById('btnCancelHelcimTest2')?.addEventListener('click', closeModal);

    document.getElementById('btnConfirmHelcimTest')?.addEventListener('click', () => {
      modal.style.display = 'none';
      const fakeTxId = 'TX-TEST-' + Math.floor(100000 + Math.random() * 900000);
      window.postMessage({
        eventName: 'helcimPayTransactionSuccess',
        eventStatus: 'SUCCESS',
        data: {
          status: 'APPROVED',
          transactionId: fakeTxId,
          amount: activeHelcimOrder?.total_cad || 69.00,
          currency: 'CAD',
          cardBatchId: 'TEST-BATCH-001'
        }
      }, '*');
    });
  }

  // Listen for open-helcim-checkout to launch HelcimPay.js Modal or Sandbox Simulator
  window.addEventListener('open-helcim-checkout', (e) => {
    const token = e.detail?.checkoutToken;
    if (!token) return;

    if (token.startsWith('test_helcim_')) {
      showHelcimTestModal(token);
      return;
    }

    if (typeof appendHelcimPayIframe === 'function') {
      appendHelcimPayIframe(token);
    } else {
      if (btnSubmitOrder) btnSubmitOrder.disabled = false;
      showAlert('warning', 'HelcimPay.js script could not be loaded by your browser. Please disable any ad-blocker or select Interac e-Transfer.');
    }
  });

  // Listen for HelcimPay.js postMessage completion events
  window.addEventListener('message', async (event) => {
    if (!event.data || !activeHelcimOrder) return;

    const msg = event.data;
    const eventName = String(msg.eventName || msg.event || '');
    const eventStatus = String(msg.eventStatus || msg.status || msg.data?.status || '').toUpperCase();

    const isAborted = eventStatus === 'ABORTED' || eventStatus === 'CANCELLED' || eventStatus === 'HIDE'
      || eventName.toLowerCase().includes('abort') || eventName.toLowerCase().includes('hide');
    if (isAborted && !activeHelcimOrder._confirming) {
      if (btnSubmitOrder) btnSubmitOrder.disabled = false;
      if (spinnerSubmitOrder) spinnerSubmitOrder.classList.add('d-none');
      return;
    }

    const isSuccess = eventName.includes('helcimPayJsIdentifier') && eventStatus === 'SUCCESS'
      || eventName === 'helcimPayTransactionSuccess'
      || eventStatus === 'APPROVED';

    if (isSuccess && !activeHelcimOrder._confirming) {
      activeHelcimOrder._confirming = true;
      if (typeof removeHelcimPayIframe === 'function') {
        try { removeHelcimPayIframe(); } catch (_) {}
      }

      showAlert('info', '<i class="bi bi-hourglass-split me-1"></i> Verifying payment and confirming your order...');

      try {
        const confirmRes = await fetch(apiEndpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'confirm_helcim',
            ...activeHelcimOrder,
            preview_image: activeHelcimOrder?.preview_image || capturePlaqueSnapshot(),
            transaction_data: typeof msg === 'object' ? msg : { raw: msg }
          })
        });
        const confirmData = await confirmRes.json();

        if (!confirmRes.ok || !confirmData.success) {
          activeHelcimOrder._confirming = false;
          if (btnSubmitOrder) btnSubmitOrder.disabled = false;
          showAlert('danger', '<i class="bi bi-x-circle-fill me-1"></i> ' + (confirmData.message || 'Could not verify Helcim payment. Please contact us with reference ' + activeHelcimOrder.order_number + '.'));
          return;
        }

        hideAlert();
        const txId = confirmData.data?.transaction_id || 'CONFIRMED';
        const constructionLabel = confirmData.data?.construction_style_label || activeHelcimOrder.construction_style_label;
        const fontLabel = confirmData.data?.font_style_label || activeHelcimOrder.font_style_label;
        const acmLabel = confirmData.data?.acm_finish_label || activeHelcimOrder.acm_finish_label;
        const acrylicLabel = confirmData.data?.acrylic_finish_label || activeHelcimOrder.acrylic_finish_label;
        const sintraLabel = confirmData.data?.sintra_color_label || activeHelcimOrder.sintra_color_label;
        const standoffLabel = confirmData.data?.standoff_finish_label || activeHelcimOrder.standoff_finish_label;

        confirmPanel.className = 'confirmation-box bg-success bg-opacity-10 border border-success text-light';
        confirmPanel.innerHTML = `
          <div class="d-flex align-items-center gap-2 text-success fw-bold mb-2">
            <i class="bi bi-check-circle-fill fs-4"></i>
            <span>Payment Approved &mdash; Order Confirmed!</span>
          </div>
          <p class="small text-light mb-2">
            Thank you, <strong>${activeHelcimOrder.customer_name}</strong>! Your custom 3D plaque is now queued for laser production in Charlottetown.
          </p>
          <div class="p-3 rounded-3 bg-dark bg-opacity-75 small font-monospace mb-2">
            <div><strong>Order Reference:</strong> ${activeHelcimOrder.order_number}</div>
            <div><strong>Helcim Tx ID:</strong> ${txId}</div>
            <div><strong>Construction:</strong> ${constructionLabel}</div>
            <div><strong>Font Style:</strong> ${fontLabel}</div>
            <div><strong>Front Plate (ACM):</strong> ${acmLabel}</div>
            <div><strong>3D Digits (Acrylic):</strong> ${acrylicLabel}</div>
            ${activeHelcimOrder.construction_style === 'cnc_cut_acm' ? `<div><strong>Sintra Backing (6mm):</strong> ${sintraLabel}</div>` : ''}
            <div><strong>Standoffs:</strong> 2 Lateral ${standoffLabel}</div>
            <div><strong>Fulfillment:</strong> ${activeHelcimOrder.delivery_summary}</div>
            <div><strong>Size:</strong> ${activeHelcimOrder.size_label}</div>
            <div><strong>Total Paid:</strong> $${Number(activeHelcimOrder.total_cad).toFixed(2)} CAD (incl. 15% HST)</div>
          </div>
          <div class="small text-secondary">
            A confirmation copy has been sent to our production team.
          </div>
        `;
        confirmPanel.classList.remove('d-none');
        btnSubmitOrder?.classList.add('d-none');
        activeHelcimOrder = null;
        currentCheckoutKey = null;
      } catch (err) {
        if (activeHelcimOrder) {
          activeHelcimOrder._confirming = false;
        }
        if (btnSubmitOrder) btnSubmitOrder.disabled = false;
        showAlert('warning', 'Payment completed, please save your order reference: <strong>' + (activeHelcimOrder?.order_number || '') + '</strong>.');
      }
    }
  });
</script>

<?php include '../includes/footer.php'; ?>
