<section class="cms-clearfix cms-section-4" id="block-7">
      <div class="cms-clearfix cms-sheet cms-valign-middle-xxl cms-sheet-1">
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-20 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-layout">
            <div class="cms-layout-row">
              <div class="cms-container-style cms-layout-cell cms-size-60 cms-layout-cell-1">
                <div class="cms-container-layout cms-container-layout-1">
                  <div class="cms-clearfix cms-custom-html cms-expanded-width cms-custom-html-1">
                    
                    
                    
                    @verbatim<style> * {
            box-sizing: border-box;
            font-family: 'DM Sans', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            margin: 0;
            padding: 15px;
            background-color: transparent;
        }
        .simulator-container {
            background-color: #f7f9fc;
            border-radius: 16px;
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
            display: table;
            width: 100%;
        }
        .simulator-column-left {
            display: table-cell;
            width: 60%;
            padding-right: 35px;
            vertical-align: top;
        }
        .simulator-column-right {
            display: table-cell;
            width: 40%;
            vertical-align: top;
        }
        h2 {
            color: #1b75bc;
            margin-top: 0;
            margin-bottom: 5px;
            font-size: 22px;
            font-weight: 700;
        }
        .subtitle {
            color: #666;
            font-size: 13px;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .input-wrapper {
            position: relative;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
        }
        .input-wrapper input[type="text"], .input-wrapper select {
            border: none;
            outline: none;
            width: 100%;
            font-size: 15px;
            font-weight: 600;
            color: #333;
            background: transparent;
        }
        .input-suffix {
            color: #888;
            font-weight: 600;
            font-size: 14px;
        }
        .slider-container {
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            color: #999;
        }
        .slider {
            -webkit-appearance: none;
            width: 100%;
            height: 5px;
            border-radius: 5px;
            background: #e0e0e0;
            outline: none;
            margin: 0 10px;
        }
        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #1b75bc;
            cursor: pointer;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .slider::-moz-range-thumb {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #1b75bc;
            cursor: pointer;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        /* Right Box Styling */
        .result-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            height: 100%;
        }
        .result-title {
            font-size: 16px;
            font-weight: 700;
            color: #1b75bc;
            margin-top: 0;
            margin-bottom: 20px;
        }
        .result-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 14px;
            color: #444;
        }
        .result-value {
            font-weight: 600;
            color: #222;
        }
        .total-box {
            background-color: #f0f4ff;
            border-radius: 8px;
            padding: 20px;
            margin-top: 25px;
        }
        .total-label {
            font-size: 13px;
            font-weight: 700;
            color: #1b75bc;
            margin-bottom: 10px;
        }
        .total-amount {
            font-size: 26px;
            font-weight: 800;
            color: #1b75bc;
            text-align: right;
        }
        /* Responsive Breakpoint untuk Mobile */
        @media (max-width: 768px) {
            .simulator-container {
                display: block;
            }
            .simulator-column-left, .simulator-column-right {
                display: block;
                width: 100%;
                padding-right: 0;
            }
            .simulator-column-right {
                margin-top: 25px;
            }
        } </style>@endverbatim
                    <div class="simulator-container">
                      <div class="simulator-column-left">
                        <h2>{{ $s->text('t1') }}</h2>
                        <div class="subtitle">{{ $s->text('t2') }}</div>
                        <div class="form-group">
                          <label class="form-label">{{ $s->text('t3') }}</label>
                          <div class="input-wrapper">
                            <input type="text" id="amountInput" value="{{ $s->text('n1') }}">
                          </div>
                          <div class="slider-container"><span>{{ $s->text('t4') }}</span>
                            <input type="range" id="amountSlider" min="10000" max="50000000" step="10000" value="{{ $s->text('n2') }}" class="slider"><span>{{ $s->text('t5') }}</span>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="form-label">{{ $s->text('t6') }}</label>
                          <div class="input-wrapper">
                            <select id="periodSelect">
                              <option value="1">{{ $s->text('t7') }}</option>
                              <option value="3">{{ $s->text('t8') }}</option>
                              <option value="6">{{ $s->text('t9') }}</option>
                              <option value="12" selected="">{{ $s->text('t10') }}</option>
                              <option value="24">{{ $s->text('t11') }}</option>
                              <option value="36">{{ $s->text('t12') }}</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="form-label">{{ $s->text('t13') }}</label>
                          <div class="input-wrapper">
                            <input type="text" id="interestInput" value="{{ $s->text('n3') }}" style="width: calc(100% - 20px);"><span class="input-suffix">{{ $s->text('t14') }}</span>
                          </div>
                          <div class="slider-container"><span>{{ $s->text('t15') }}</span>
                            <input type="range" id="interestSlider" min="0.1" max="10" step="0.05" value="{{ $s->text('n4') }}" class="slider"><span>{{ $s->text('t16') }}</span>
                          </div>
                        </div>
                      </div>
                      <div class="simulator-column-right">
                        <div class="result-card">
                          <div class="result-title">{{ $s->text('t17') }}</div>
                          <div class="result-row"><span>{{ $s->text('t18') }}</span><span class="result-value" id="resTotalDeposit">{{ $s->text('t19') }}</span>
                          </div>
                          <div class="result-row"><span>{{ $s->text('t20') }}</span><span class="result-value" id="resTotalInterest">{{ $s->text('t21') }}</span>
                          </div>
                          <div class="total-box">
                            <div class="total-label">{{ $s->text('t22') }}</div>
                            <div class="total-amount" id="resFinalTotal">{{ $s->text('t23') }}</div>
                          </div>
                        </div>
                      </div>
                    </div>
                    @verbatim<script> const amountSlider = document.getElementById('amountSlider');
    const amountInput = document.getElementById('amountInput');
    const periodSelect = document.getElementById('periodSelect');
    const interestSlider = document.getElementById('interestSlider');
    const interestInput = document.getElementById('interestInput');
    const resTotalDeposit = document.getElementById('resTotalDeposit');
    const resTotalInterest = document.getElementById('resTotalInterest');
    const resFinalTotal = document.getElementById('resFinalTotal');
    function formatRupiah(value) {
        return "Rp " + Math.round(value).toLocaleString('id-ID');
    }
    function formatPercent(value) {
        return parseFloat(value).toFixed(2).replace('.', ',');
    }
    function calculate() {
        const P = parseFloat(amountSlider.value);
        const months = parseInt(periodSelect.value);
        const annualRate = parseFloat(interestSlider.value) / 100;
        const monthlyRate = annualRate / 12;
        let totalDeposit = P * months;
        let finalTotal = 0;
        // Formula simpanan berulang bulanan (recurring deposit compound)
        for(let i = 1; i <= months; i++) {
            finalTotal += P * Math.pow(1 + monthlyRate, months - i + 1);
        }
        
        let totalInterest = finalTotal - totalDeposit;
        if(totalInterest < 0) totalInterest = 0;
        
        resTotalDeposit.innerText = formatRupiah(totalDeposit);
        resTotalInterest.innerText = formatRupiah(totalInterest);
        resFinalTotal.innerText = formatRupiah(finalTotal);
    }
    // Event listener untuk Slider Jumlah Setoran
    amountSlider.addEventListener('input', (e) => {
        amountInput.value = formatRupiah(e.target.value);
        calculate();
    });
    amountInput.addEventListener('blur', () => {
        let val = amountInput.value.replace(/[^0-9]/g, '');
        val = Math.max(10000, Math.min(50000000, parseInt(val) || 10000));
        amountSlider.value = val;
        amountInput.value = formatRupiah(val);
        calculate();
    });
    // Event listener untuk Slider Suku Bunga
    interestSlider.addEventListener('input', (e) => {
        interestInput.value = formatPercent(e.target.value);
        calculate();
    });
    interestInput.addEventListener('blur', () => {
        let val = interestInput.value.replace(',', '.').replace(/[^0-9.]/g, '');
        val = Math.max(0.1, Math.min(10, parseFloat(val) || 0.1));
        interestSlider.value = val;
        interestInput.value = formatPercent(val);
        calculate();
    });
    // Event listener untuk Pilihan Jangka Waktu
    periodSelect.addEventListener('change', calculate);
    // Pengiraan pertama semasa halaman dimuatkan
    calculate(); </script>@endverbatim
                    @verbatim<style></style>@endverbatim
                    <p></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>