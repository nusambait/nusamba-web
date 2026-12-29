@verbatim<style> .riplay-wrapper {
    font-family: 'DM Sans', sans-serif !important;
    color: #333333;
    box-sizing: border-box;
    width: 100%;
    max-width: 1140px;
    margin: 0 auto;
    padding: 20px;
  }
  .riplay-wrapper * {
    box-sizing: border-box;
  }
  /* Grid Layout Utama */
  .riplay-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 24px;
    margin-bottom: 24px;
  }
  @media (max-width: 850px) {
    .riplay-grid {
      grid-template-columns: 1fr;
    }
  }
  /* Sidebar Kiri */
  .sidebar-box {
    background: #ffffff;
    border: 1px solid #eef2f6;
    border-radius: 12px;
    padding: 20px 14px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
  }
  .sidebar-title {
    font-size: 17px;
    font-weight: 700;
    color: #1B75BC;
    margin: 0 0 16px 10px;
  }
  .sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  .sidebar-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    border-radius: 8px;
    text-decoration: none;
    color: #1B75BC;
    font-size: 13.5px;
    font-weight: 600;
    transition: background 0.2s;
    cursor: pointer;
  }
  .sidebar-item.active {
    background-color: #f0f6fc;
  }
  .sidebar-item:hover:not(.active) {
    background-color: #f8fafc;
  }
  .sidebar-item-left {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  /* Konten Kanan */
  .content-title {
    font-size: 20px;
    font-weight: 700;
    color: #1B75BC;
    margin: 0 0 16px 0;
  }
  .doc-list {
    background: #ffffff;
    border: 1px solid #eef2f6;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
  }
  .doc-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 22px;
    border-bottom: 1px solid #f1f5f9;
    gap: 16px;
  }
  .doc-item:last-child {
    border-bottom: none;
  }
  .doc-info {
    display: flex;
    align-items: center;
    gap: 16px;
  }
  /* Badge PDF Merah */
  .pdf-box {
    width: 36px;
    height: 44px;
    min-width: 36px;
    border: 2px solid #ff3b30;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background: #fff;
    flex-shrink: 0;
  }
  .pdf-box span {
    color: #ff3b30;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.5px;
  }
  .doc-details h4 {
    margin: 0 0 4px 0;
    font-size: 14.5px;
    font-weight: 700;
    color: #1B75BC;
  }
  .doc-details p {
    margin: 0 0 4px 0;
    font-size: 12.5px;
    color: #555555;
  }
  .doc-details span {
    font-size: 11.5px;
    color: #718096;
  }
  /* Tombol Unduh PDF */
  .btn-download {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #ffffff;
    color: #1B75BC;
    text-decoration: none;
    flex-shrink: 0;
    transition: all 0.2s;
  }
  .btn-download:hover {
    border-color: #1B75BC;
    background-color: #f8fafc;
  }
  .btn-download-text {
    display: flex;
    flex-direction: column;
    text-align: left;
  }
  .btn-download-text .title {
    font-size: 12px;
    font-weight: 700;
    line-height: 1.2;
    color: #1B75BC;
  }
  .btn-download-text .size {
    font-size: 10.5px;
    color: #64748b;
  }
  /* Kotak Perhatian / Info Bawah */
  .info-note {
    background-color: #f4f8fc;
    border: 1px solid #dbeafe;
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }
  .info-content h5 {
    margin: 0 0 4px 0;
    font-size: 13.5px;
    font-weight: 700;
    color: #1B75BC;
  }
  .info-content p {
    margin: 0;
    font-size: 12.5px;
    color: #475569;
    line-height: 1.45;
  } </style>@endverbatim