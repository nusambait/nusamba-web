@verbatim<style> .job-section-container * {
    box-sizing: border-box;
    font-family: 'DM Sans', sans-serif;
  }
  .job-section-container {
    padding: 20px 10px;
    background-color: #f8f9fa;
    display: flex;
    justify-content: center;
  }
  .job-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    max-width: 1200px;
    width: 100%;
    justify-content: center;
  }
  /* Card Styling */
  .job-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    padding: 24px;
    flex: 1 1 320px;
    max-width: 380px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border: 1px solid #eef2f6;
  }
  /* Header Section */
  .job-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
  }
  .badge-pills {
    background-color: #1B75BC;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 16px;
    border-radius: 20px;
  }
  .icon-circle {
    width: 44px;
    height: 44px;
    min-width: 44px;
    min-height: 44px;
    background-color: #1B75BC;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
  }
  /* Ukuran SVG Kunci secara ketat */
  .icon-circle svg {
    width: 22px !important;
    height: 22px !important;
    max-width: 22px !important;
    max-height: 22px !important;
    fill: #ffffff !important;
    display: block;
  }
  /* Title & Info */
  .job-title {
    font-size: 20px;
    font-weight: 700;
    color: #111827;
    margin: 0 0 12px 0;
  }
  .job-location {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 12px;
  }
  .job-meta-group {
    display: flex;
    gap: 20px;
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 16px;
  }
  .job-meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .job-meta-item svg, .job-location svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    fill: #1B75BC !important;
    display: inline-block;
  }
  /* Description & Qualification */
  .job-desc {
    font-size: 13px;
    line-height: 1.6;
    color: #4b5563;
    margin-bottom: 16px;
  }
  .qualification-title {
    font-size: 13px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 8px;
  }
  .qualification-list {
    margin: 0 0 24px 0;
    padding-left: 18px;
    font-size: 13px;
    line-height: 1.6;
    color: #4b5563;
  }
  .qualification-list li {
    margin-bottom: 4px;
  }
  /* Button Styling - Biru #1B75BC & Hover Oranye #F6861F */
  .btn-detail {
    display: block;
    width: 100%;
    padding: 12px;
    text-align: center;
    background-color: #1B75BC;
    border: 1.5px solid #1B75BC;
    border-radius: 20px;
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
  }
  .btn-detail:hover {
    background-color: #F6861F;
    border-color: #F6861F;
    color: #ffffff;
  } </style>@endverbatim