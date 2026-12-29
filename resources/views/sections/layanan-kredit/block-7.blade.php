<section class="cms-clearfix cms-section-4" id="block-7">
      <div class="cms-clearfix cms-sheet cms-valign-middle-xxl cms-sheet-1">
        <div class="cms-clearfix cms-custom-html cms-expanded-width cms-custom-html-1">
          <div class="kredit-container">
            <div class="kredit-sidebar">
              <h2>{{ $s->text('t1') }}</h2>
              <p class="subtitle">{{ $s->text('t2') }}</p>
              <div class="input-group">
                <label>{{ $s->text('t3') }}</label>
                <input type="text" id="jumlahPinjaman" value="{{ $s->text('n1') }}" oninput="formatRupiah(this); hitungKredit();">
              </div>
              <div class="input-group">
                <label>{{ $s->text('t4') }}</label>
                <select id="jangkaWaktu" onchange="hitungKredit()">
                  <option value="12">{{ $s->text('t5') }}</option>
                  <option value="24">{{ $s->text('t6') }}</option>
                  <option value="36" selected="">{{ $s->text('t7') }}</option>
                  <option value="48">{{ $s->text('t8') }}</option>
                  <option value="60">{{ $s->text('t9') }}</option>
                </select>
              </div>
              <div class="input-group">
                <label>{{ $s->text('t10') }}</label>
                <input type="number" id="sukuBunga" value="{{ $s->text('n2') }}" step="0.01" oninput="hitungKredit()">
              </div>
              <button class="btn-hitung" onclick="hitungKredit()"><span class="icon">{{ $s->text('t11') }}</span> {{ $s->text('t12') }} 
              </button>
              <p class="disclaimer">{{ $s->text('t13') }}</p>
            </div>
            <div class="kredit-main">
              <div class="kredit-tabs">
                <button class="active tab-btn" onclick="switchTab(this, 'flat')">{{ $s->text('t14') }}</button>
                <button class="tab-btn" onclick="switchTab(this, 'anuitas')">{{ $s->text('t15') }}</button>
                <button class="tab-btn" onclick="switchTab(this, 'sliding')">{{ $s->text('t16') }}</button>
                <button class="tab-btn" onclick="switchTab(this, 'floating')">{{ $s->text('t17') }}</button>
              </div>
              <div class="kredit-content">
                <h3 id="tipeBungaTitle">{{ $s->text('t18') }}</h3>
                <p id="tipeBungaDesc" class="desc">{{ $s->text('t19') }}</p>
                <div class="results-grid">
                  <div class="card"><span class="card-label">{{ $s->text('t20') }}</span><span class="card-value" id="resPinjaman">{{ $s->text('t21') }}</span>
                  </div>
                  <div class="card"><span class="card-label">{{ $s->text('t22') }}</span><span class="card-value" id="resTenor">{{ $s->text('t23') }}</span>
                  </div>
                  <div class="card"><span class="card-label">{{ $s->text('t24') }}</span><span class="card-value" id="resBungaPersen">{{ $s->text('t25') }}</span>
                  </div>
                  <div class="card"><span class="card-label">{{ $s->text('t26') }}</span><span class="bold card-value" id="resTotalBunga">{{ $s->text('t27') }}</span>
                  </div>
                </div>
                <div class="summary-row">
                  <div class="card total-pay"><span class="card-label">{{ $s->text('t28') }}</span><span class="bold card-value" id="resTotalBayar">{{ $s->text('t29') }}</span>
                  </div>
                  <div class="card estimasi-box"><span class="blue-text card-label">{{ $s->text('t30') }}</span><span class="big-blue card-value" id="resAngsuran">{{ $s->text('t31') }}</span>
                  </div>
                </div>
                <div class="notes">
                  <strong>{{ $s->text('t32') }}</strong>
                  <ul>
                    <li>{{ $s->text('t33') }}</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          @verbatim<style> .kredit-container {
  display: flex;
  font-family: 'DM Sans', Roboto, Helvetica, Arial, sans-serif;
  gap: 20px;
  background-color: #1b75bc;
  padding: 20px;
  border-radius: 8px;
  color: #333;
}
.kredit-sidebar {
  flex: 1;
  background: #ffffff;
  padding: 24px;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.kredit-sidebar h2 {
  color: #1b75bc;
  margin-top: 0;
  margin-bottom: 8px;
  font-size: 22px;
  font-weight: 700;
}
.kredit-sidebar .subtitle {
  font-size: 13px;
  color: #666;
  margin-bottom: 24px;
  line-height: 1.4;
}
.input-group {
  margin-bottom: 16px;
}
.input-group label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 6px;
  color: #333;
}
.input-group input, .input-group select {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
  box-sizing: border-box;
}
.input-group input:focus, .input-group select:focus {
  outline: none;
  border-color: #1b75bc;
}
.btn-hitung {
  width: 100%;
  background: #1b75bc;
  color: white;
  border: none;
  padding: 12px;
  font-size: 14px;
  font-weight: 600;
  border-radius: 6px;
  cursor: pointer;
  margin-top: 10px;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
}
.btn-hitung:hover {
  background: #092c75;
}
.disclaimer {
  font-size: 11px;
  color: #888;
  margin-top: 12px;
}
.kredit-main {
  flex: 2.5;
  display: flex;
  flex-direction: column;
  gap: 15px;
}
.kredit-tabs {
  display: flex;
  background: #fff;
  border-radius: 6px;
  padding: 4px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.tab-btn {
  flex: 1;
  background: none;
  border: none;
  padding: 12px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  border-radius: 6px;
  transition: all 0.2s;
  color: #555;
}
.tab-btn.active {
  background: #1b75bc;
  color: white;
  font-weight: 600;
}
.kredit-content {
  background: white;
  padding: 24px;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.kredit-content h3 {
  color: #1b75bc;
  margin: 0;
  font-size: 16px;
  font-weight: 700;
}
.kredit-content .desc {
  font-size: 13px;
  color: #666;
  margin: 0 0 8px 0;
}
.results-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}
.card {
  border: 1px solid #edf2f7;
  padding: 12px;
  border-radius: 6px;
  display: flex;
  flex-direction: column;
  gap: 4px;
  background: #fafafa;
}
.card-label {
  font-size: 11px;
  color: #777;
}
.card-value {
  font-size: 14px;
  font-weight: 600;
  color: #111;
}
.card-value.bold {
  color: #000;
}
.summary-row {
  display: grid;
  grid-template-columns: 1.5fr 1fr;
  gap: 12px;
}
.total-pay {
  justify-content: center;
}
.estimasi-box {
  background: #eff6ff;
  border: 1px solid #bfdbfe;
  justify-content: center;
}
.blue-text {
  color: #1e40af;
  font-weight: 600;
}
.big-blue {
  font-size: 22px;
  font-weight: 700;
  color: #1b75bc;
}
.notes {
  font-size: 11px;
  color: #666;
  border-top: 1px solid #eee;
  padding-top: 12px;
}
.notes ul {
  margin: 4px 0 0 0;
  padding-left: 16px;
  color: #888;
}
/* Responsif untuk HP / Tablet */
@media (max-width: 768px) {
  .kredit-container {
    flex-direction: column;
  }
  .kredit-tabs {
    flex-wrap: wrap;
  }
  .tab-btn {
    flex: unset;
    width: 50%;
  }
  .results-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .summary-row {
    grid-template-columns: 1fr;
  }
} </style>@endverbatim
          @verbatim<script> let currentTab = 'flat';
const tabInfo = {
  flat: {
    title: "Perhitungan Flat (Bunga Flat)",
    desc: "Bunga dihitung dari pokok pinjaman awal dan tetap selama jangka waktu kredit."
  },
  anuitas: {
    title: "Perhitungan Anuitas (Bunga Anuitas)",
    desc: "Angsuran bulanan tetap, komposisi bunga mengecil dan pokok membesar seiring berjalannya waktu."
  },
  sliding: {
    title: "Perhitungan Sliding (Bunga Efektif/Menurun)",
    desc: "Angsuran pokok tetap, tetapi bunga dihitung dari sisa pinjaman sehingga total angsuran menurun tiap bulan."
  },
  floating: {
    title: "Perhitungan Floating (Bunga Mengambang)",
    desc: "Suku bunga dapat berubah-ubah mengikuti perkembangan suku bunga pasar/BI rate."
  }
};
function formatRupiah(input) {
  let value = input.value.replace(/[^0-9]/g, '');
  if (value === "") {
    input.value = "";
    return;
  }
  input.value = new Intl.NumberFormat('id-ID').format(value);
}
function parseRupiah(string) {
  return parseInt(string.replace(/\./g, '')) || 0;
}
function switchTab(element, type) {
  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  element.classList.add('active');
  
  currentTab = type;
  document.getElementById('tipeBungaTitle').innerText = tabInfo[type].title;
  document.getElementById('tipeBungaDesc').innerText = tabInfo[type].desc;
  
  hitungKredit();
}
function hitungKredit() {
  const pokok = parseRupiah(document.getElementById('jumlahPinjaman').value);
  const tenor = parseInt(document.getElementById('jangkaWaktu').value);
  const bungaTahunan = parseFloat(document.getElementById('sukuBunga').value) || 0;
  
  if (pokok <= 0 || tenor <= 0) return;
  
  // Render Ringkasan Awal
  document.getElementById('resPinjaman').innerText = "Rp " + new Intl.NumberFormat('id-ID').format(pokok);
  document.getElementById('resTenor').innerText = tenor + " Bulan";
  document.getElementById('resBungaPersen').innerText = bungaTahunan.toFixed(2).replace('.', ',') + "% per tahun";
  
  let totalBunga = 0;
  let totalBayar = 0;
  let angsuranPerBulan = 0;
  
  const bungaBulanan = (bungaTahunan / 100) / 12;
  if (currentTab === 'flat') {
    // RUMUS FLAT (Sesuai Gambar User)
    totalBunga = pokok * (bungaTahunan / 100) * (tenor / 12);
    totalBayar = pokok + totalBunga;
    angsuranPerBulan = totalBayar / tenor;
    
  } else if (currentTab === 'anuitas') {
    // RUMUS ANUITAS
    if (bungaBulanan > 0) {
      angsuranPerBulan = pokok * (bungaBulanan * Math.pow(1 + bungaBulanan, tenor)) / (Math.pow(1 + bungaBulanan, tenor) - 1);
    } else {
      angsuranPerBulan = pokok / tenor;
    }
    totalBayar = angsuranPerBulan * tenor;
    totalBunga = totalBayar - pokok;
    
  } else if (currentTab === 'sliding' || currentTab === 'floating') {
    // RUMUS SLIDING / MENURUN (Mengambil rata-rata/bulan pertama sebagai estimasi awal)
    let sisaPokok = pokok;
    let angsuranPokok = pokok / tenor;
    let totalBungaSliding = 0;
    
    // Hitung akumulasi bunga
    for (let i = 0; i < tenor; i++) {
      let bungaBulanIni = sisaPokok * bungaBulanan;
      totalBungaSliding += bungaBulanIni;
      sisaPokok -= angsuranPokok;
    }
    
    totalBunga = totalBungaSliding;
    totalBayar = pokok + totalBunga;
    angsuranPerBulan = totalBayar / tenor; // Rata-rata angsuran
  }
  // Tampilkan Hasil Ke UI
  document.getElementById('resTotalBunga').innerText = "Rp " + new Intl.NumberFormat('id-ID').format(Math.round(totalBunga));
  document.getElementById('resTotalBayar').innerText = "Rp " + new Intl.NumberFormat('id-ID').format(Math.round(totalBayar));
  document.getElementById('resAngsuran').innerText = "↓ Rp " + new Intl.NumberFormat('id-ID').format(Math.round(angsuranPerBulan));
}
// Jalankan kalkulasi pertama kali saat widget termuat
window.onload = function() {
  hitungKredit();
}; </script>@endverbatim
        </div>
      </div>
    </section>