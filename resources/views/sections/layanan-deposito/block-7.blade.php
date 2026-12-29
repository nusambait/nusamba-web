<section class="cms-clearfix cms-section-4" id="block-7">
      <div class="cms-clearfix cms-sheet cms-sheet-1">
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
        .header-section {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        .icon-calc {
            background-color: #1b75bc;
            color: white;
            border-radius: 8px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 12px;
        }
        .title-area h2 {
            color: #1b75bc;
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }
        .title-area .subtitle {
            color: #666;
            font-size: 13px;
            margin-top: 2px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #555;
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
            background: #002db3;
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
        .disclaimer {
            font-size: 11px;
            color: #888;
            margin-top: 10px;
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
            color: #555;
        }
        .result-value {
            font-weight: 600;
            color: #222;
        }
        .divider {
            height: 1px;
            background-color: #eee;
            margin: 15px 0;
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
        /* Responsif untuk paparan telefon pintar */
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
              <div class="header-section">
                <div class="icon-calc">{{ $s->text('t1') }}</div>
                <div class="title-area">
                  <h2>{{ $s->text('t2') }}</h2>
                  <div class="subtitle">{{ $s->text('t3') }}</div>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">{{ $s->text('t4') }}</label>
                <div class="input-wrapper">
                  <select id="productSelect">
                    <option value="Nusamba">{{ $s->text('t5') }}</option>
                    <option value="Utama">{{ $s->text('t6') }}</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">{{ $s->text('t7') }}</label>
                <div class="input-wrapper">
                  <input type="text" id="amountInput" value="{{ $s->text('n1') }}">
                </div>
                <div class="slider-container"><span>{{ $s->text('t8') }}</span>
                  <input type="range" id="amountSlider" min="1000000" max="10000000000" step="1000000" value="{{ $s->text('n2') }}" class="slider"><span>{{ $s->text('t9') }}</span>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">{{ $s->text('t10') }}</label>
                <div class="input-wrapper">
                  <select id="periodSelect">
                    <option value="1">{{ $s->text('t11') }}</option>
                    <option value="3" selected="">{{ $s->text('t12') }}</option>
                    <option value="6">{{ $s->text('t13') }}</option>
                    <option value="12">{{ $s->text('t14') }}</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">{{ $s->text('t15') }}</label>
                <div class="input-wrapper">
                  <input type="text" id="interestInput" value="{{ $s->text('n3') }}" style="width: calc(100% - 20px);"><span class="input-suffix">{{ $s->text('t16') }}</span>
                </div>
              </div>
              <div class="disclaimer">{{ $s->text('t17') }}</div>
            </div>
            <div class="simulator-column-right">
              <div class="result-card">
                <div class="result-title">{{ $s->text('t18') }}</div>
                <div class="result-row"><span>{{ $s->text('t19') }}</span><span class="result-value" id="resPlacement">{{ $s->text('t20') }}</span>
                </div>
                <div class="result-row"><span>{{ $s->text('t21') }}</span><span class="result-value" id="resPeriod">{{ $s->text('t22') }}</span>
                </div>
                <div class="result-row"><span>{{ $s->text('t23') }}</span><span class="result-value" id="resInterestRate">{{ $s->text('t24') }}</span>
                </div>
                <div class="divider"></div>
                <div class="result-row"><span style="color: #555;">{{ $s->text('t25') }}</span><span class="result-value" id="resTotalInterest">{{ $s->text('t26') }}</span>
                </div>
                <div class="total-box">
                  <div class="total-label">{{ $s->text('t27') }}</div>
                  <div class="total-amount" id="resFinalTotal">{{ $s->text('t28') }}</div>
                </div>
              </div>
            </div>
          </div>
          @verbatim<script> const amountSlider = document.getElementById('amountSlider');
    const amountInput = document.getElementById('amountInput');
    const periodSelect = document.getElementById('periodSelect');
    const interestInput = document.getElementById('interestInput');
    const resPlacement = document.getElementById('resPlacement');
    const resPeriod = document.getElementById('resPeriod');
    const resInterestRate = document.getElementById('resInterestRate');
    const resTotalInterest = document.getElementById('resTotalInterest');
    const resFinalTotal = document.getElementById('resFinalTotal');
    function formatRupiah(value) {
        return "Rp " + Math.round(value).toLocaleString('id-ID');
    }
    function parseRupiah(str) {
        let val = str.replace(/[^0-9]/g, '');
        return parseInt(val) || 0;
    }
    function formatPercent(value) {
        return parseFloat(value).toFixed(2).replace('.', ',');
    }
    function calculate() {
        let P = parseRupiah(amountInput.value);
        if (P < 1000000) P = 1000000;
        
        const months = parseInt(periodSelect.value);
        let rateStr = interestInput.value.replace(',', '.');
        let annualRate = parseFloat(rateStr) || 0;
        
        // Rumus Bunga Deposito Standard: P * Rate * (Bulan / 12)
        let totalInterest = P * (annualRate / 100) * (months / 12);
        let finalTotal = P + totalInterest;
        
        resPlacement.innerText = formatRupiah(P);
        resPeriod.innerText = months + " Bulan";
        resInterestRate.innerText = formatPercent(annualRate) + "% p.a";
        resTotalInterest.innerText = formatRupiah(totalInterest);
        resFinalTotal.innerText = formatRupiah(finalTotal);
    }
    amountSlider.addEventListener('input', (e) => {
        amountInput.value = formatRupiah(e.target.value);
        calculate();
    });
    amountInput.addEventListener('blur', () => {
        let val = parseRupiah(amountInput.value);
        if(val > 10000000000) val = 10000000000; // Maksimum 10 Milyar
        if(val < 1000000) val = 1000000;
        amountInput.value = formatRupiah(val);
        amountSlider.value = val; 
        calculate();
    });
 calculate();</script>@endverbatim
        </div>
      </div>
    </section>