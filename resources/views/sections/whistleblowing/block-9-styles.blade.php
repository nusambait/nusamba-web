@verbatim
<style> .wbs-wrapper {
    font-family: 'DM Sans', sans-serif;
    background-color: #f4f7f9;
    color: #222222;
    padding: 20px;
    box-sizing: border-box;
    border-radius: 12px;
  }
  .wbs-wrapper * {
    box-sizing: border-box;
    font-family: 'DM Sans', sans-serif;
  }
  /* Ukuran dan Alignment Ikon SVG */
  .wbs-icon {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    flex-shrink: 0;
    fill: currentColor;
  }
  .wbs-icon-lg {
    width: 20px !important;
    height: 20px !important;
    max-width: 20px !important;
    max-height: 20px !important;
    flex-shrink: 0;
    fill: currentColor;
  }
  /* Header Utama */
  .wbs-main-header {
    background-color: #1B75BC;
    color: #ffffff;
    padding: 18px 24px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  }
  .wbs-main-header h2 {
    margin: 0 0 4px 0;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #ffffff;
  }
  .wbs-main-header p {
    margin: 0;
    font-size: 13px;
    font-weight: 500;
    opacity: 0.95;
  }
  /* Layout Grid Desktop */
  .wbs-grid-container {
    display: grid;
    grid-template-columns: 35% 1fr;
    gap: 20px;
    align-items: start;
  }
  /* Card Section */
  .wbs-card {
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
  }
  .wbs-card-header {
    background-color: #1B75BC;
    color: #ffffff;
    padding: 12px 18px;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    border-radius: 10px 10px 0 0;
  }
  .wbs-card-body {
    padding: 18px;
    font-size: 12px;
    line-height: 1.6;
    color: #333333;
  }
  .wbs-card-body p {
    font-size: 13.5px !important;
	line-height: 1.6 !important;
  }
  .wbs-card-body p:last-child {
    margin-bottom: 0;
  }
  /* Box Jaminan (Hijau Muda) */
  .wbs-jaminan-box {
    background-color: #e6f4ea;
    border: 1px solid #ceead6;
    border-radius: 8px;
    padding: 14px 16px;
    color: #1e4620;
  }
  .wbs-jaminan-box ul {
    margin: 0;
    padding-left: 18px;
  }
  .wbs-jaminan-box li {
    margin-bottom: 6px;
	font-size: 12px !important; /* Ubah angka ini jika ingin lebih kecil/besar */
	line-height: 1.5 !important;
  }
  .wbs-jaminan-box li:last-child {
    margin-bottom: 0;
  }
  /* Box Ketentuan (Biru Muda) */
  .wbs-ketentuan-box {
    background-color: #eef6fc;
    border: 1px solid #d0e5f7;
    border-radius: 8px;
    padding: 14px 16px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }
  .wbs-ketentuan-box input[type="checkbox"] {
    margin-top: 4px;
    width: 16px;
    height: 16px;
    accent-color: #1B75BC;
    cursor: pointer;
  }
  .wbs-ketentuan-box label {
    font-size: 13px;
    color: #222222;
    cursor: pointer;
    line-height: 1.5;
  }
  /* Form Elements */
  .wbs-form-group {
    margin-bottom: 14px;
  }
  .wbs-form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 6px;
  }
  .wbs-required {
    color: #e53e3e;
    margin-left: 2px;
  }
  .wbs-input,
  .wbs-select,
  .wbs-textarea {
    width: 100%;
    padding: 9px 12px;
    font-size: 13px;
    color: #222222;
    background-color: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  /* Warna Placeholder 50% Black */
  .wbs-input::placeholder,
  .wbs-textarea::placeholder {
    color: rgba(0, 0, 0, 0.5);
  }
  .wbs-select:invalid {
    color: rgba(0, 0, 0, 0.5);
  }
  .wbs-input:focus,
  .wbs-select:focus,
  .wbs-textarea:focus {
    outline: none;
    border-color: #1B75BC;
    box-shadow: 0 0 0 3px rgba(27, 117, 188, 0.15);
  }
  .wbs-textarea {
    resize: vertical;
    min-height: 75px;
  }
  /* Sub-Grid di dalam Form Kanan */
  .wbs-row-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
  }
  .wbs-row-2 {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
  }
  /* Tombol Aksi */
  .wbs-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 10px;
  }
  .wbs-btn {
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: opacity 0.2s, transform 0.1s;
  }
  .wbs-btn:hover {
    opacity: 0.9;
  }
  .wbs-btn:active {
    transform: scale(0.98);
  }
  .wbs-btn-reset {
    background-color: #64748b;
    color: #ffffff;
  }
  .wbs-btn-submit {
    background-color: #F7941D;
    color: #ffffff;
  }
  /* Responsif untuk Tablet & Mobile */
  @media (max-width: 992px) {
    .wbs-grid-container {
      grid-template-columns: 1fr;
    }
  }
  @media (max-width: 640px) {
    .wbs-row-3,
    .wbs-row-2 {
      grid-template-columns: 1fr;
    }
  } </style>
@endverbatim
