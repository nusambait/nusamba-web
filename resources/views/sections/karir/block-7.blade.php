@pushOnce('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endPushOnce
<section class="cms-clearfix cms-gradient cms-section-5" id="block-7">
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <div class="cms-clearfix cms-custom-html cms-expanded-width cms-custom-html-1">
          
          
          
          
          
          
          
          @verbatim<style> /* CSS Reset & Base Style */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'DM Sans', sans-serif;
        }
        :root {
            --primary-color: #1B75BC;
            --primary-hover: #155d96;
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --border-color: #E2E8F0;
            --bg-light: #F8FAFC;
        }
        body {
            background-color: #F1F5F9;
            color: var(--text-dark);
            padding: 20px 10px;
        }
        .application-section {
            max-width: 1140px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 32px;
        }
        /* --- LEFT SIDE CARD --- */
        .left-card {
            display: flex;
            flex-direction: column;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(27, 117, 188, 0.12);
        }
        .card-image-wrapper {
            height: 200px;
            width: 100%;
            overflow: hidden;
            position: relative;
        }
        .card-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .card-content {
            background-color: var(--primary-color);
            color: #ffffff;
            padding: 28px 22px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }
        .card-header-icon {
            background: rgba(255, 255, 255, 0.2);
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .card-title {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.2;
        }
        .card-desc {
            font-size: 13.5px;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 22px;
        }
        .prep-title {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #ffffff;
        }
        .prep-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .prep-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.95);
        }
        .prep-list li i {
            font-size: 15px;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            padding: 2px;
            flex-shrink: 0;
        }
        /* --- RIGHT SIDE FORM --- */
        .right-form {
            display: flex;
            flex-direction: column;
        }
        .form-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 6px;
        }
        .title-line {
            width: 28px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 2px;
            margin-bottom: 22px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px 20px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group.full-width {
            grid-column: span 2;
        }
        .form-group label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
        }
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 10px 14px;
            font-size: 13.5px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: #ffffff;
            color: var(--text-dark);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input::placeholder, .form-textarea::placeholder {
            color: #94A3B8;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(27, 117, 188, 0.1);
        }
        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%3C94A3B8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 36px;
            cursor: pointer;
        }
        .input-icon {
            position: absolute;
            right: 12px;
            color: #94A3B8;
            font-size: 15px;
            pointer-events: none;
        }
        .form-textarea {
            resize: vertical;
            min-height: 90px;
        }
        /* --- UPLOAD CONTAINER --- */
        .upload-section {
            margin-top: 18px;
            margin-bottom: 16px;
        }
        .upload-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
            display: block;
        }
        .upload-label span {
            font-weight: 400;
            color: #94A3B8;
        }
        .upload-box {
            border: 1.5px dashed #CBD5E1;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            background-color: #FAFCFF;
            cursor: pointer;
            transition: background-color 0.2s, border-color 0.2s;
        }
        .upload-box:hover {
            border-color: var(--primary-color);
            background-color: #F0F7FF;
        }
        .upload-box-icon {
            font-size: 28px;
            color: var(--primary-color);
            margin-bottom: 6px;
        }
        .upload-box-text {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 2px;
        }
        .upload-box-subtext {
            font-size: 11px;
            color: #94A3B8;
        }
        .file-input-hidden {
            display: none;
        }
        /* --- CHECKBOX & SUBMIT --- */
        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            cursor: pointer;
            user-select: none;
        }
        .checkbox-container input {
            cursor: pointer;
            width: 16px;
            height: 16px;
            accent-color: var(--primary-color);
            border-radius: 4px;
        }
        .checkbox-text {
            font-size: 13px;
            color: var(--text-dark);
        }
        .btn-submit {
            width: 100%;
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            font-size: 14.5px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background-color 0.2s, transform 0.1s;
            box-shadow: 0 4px 12px rgba(27, 117, 188, 0.25);
        }
        .btn-submit:hover {
            background-color: var(--primary-hover);
        }
        .btn-submit:active {
            transform: scale(0.99);
        }
        /* Responsive Layout Adjustments */
        @media (max-width: 900px) {
            .application-section {
                grid-template-columns: 1fr;
                gap: 24px;
                padding: 20px;
            }
            .left-card {
                max-width: 100%;
            }
            .card-image-wrapper {
                height: 180px;
            }
        }
        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-group.full-width {
                grid-column: span 1;
            }
            .application-section {
                padding: 16px;
            }
        } </style>@endverbatim
          <section class="application-section">
            <div class="left-card" id="lamar">
              <div class="card-image-wrapper">
                <img loading="lazy" src="{{ $s->img('i1', 'images/NUSAMBA-karir.jpg') }}" alt="{{ $s->alt('i1', "Resume / Lamaran Kerja") }}">
              </div>
              <div class="card-content">
                <div class="card-header">
                  <div class="card-header-icon"><i class="fa-file-signature fa-solid"></i>
                  </div>
                  <h3 class="card-title">{{ $s->text('t1') }}</h3>
                </div>
                <p class="card-desc"> {{ $s->text('t2') }} </p>
                <div class="prep-title">{{ $s->text('t3') }}</div>
                <ul class="prep-list">
                  <li><i class="fa-circle-check fa-regular"></i> {{ $s->text('t4') }}
                  </li>
                  <li><i class="fa-circle-check fa-regular"></i> {{ $s->text('t5') }}
                  </li>
                  <li><i class="fa-circle-check fa-regular"></i> {{ $s->text('t6') }}
                  </li>
                  <li><i class="fa-circle-check fa-regular"></i> {{ $s->text('t7') }}
                  </li>
                  <li><i class="fa-circle-check fa-regular"></i> {{ $s->text('t8') }}
                  </li>
                </ul>
              </div>
            </div>
            <div class="right-form">
              <h2 class="form-title">{{ $s->text('t9') }}</h2>
              <div class="title-line"></div>
              <form id="form-lamaran" action="{{ route('jobs.apply') }}" method="POST" enctype="multipart/form-data">@csrf @include('sections.special.form-status')
                <div class="form-grid">
                  <div class="form-group">
                    <label for="fullName">{{ $s->text('t10') }}</label>
                    <input type="text" id="fullName" name="full_name" value="{{ old('full_name') }}" class="form-input" placeholder="Masukkan nama lengkap Anda" required="">
                  </div>
                  <div class="form-group">
                    <label for="birthDate">{{ $s->text('t11') }}</label>
                    <div class="input-wrapper">
                      <input type="text" id="birthDate" name="birth_info" value="{{ old('birth_info') }}" class="form-input" placeholder="Contoh: Kendal, 17 Agustus 1995"><i class="fa-calendar fa-regular input-icon"></i>
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="email">{{ $s->text('t12') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="Masukkan email Anda" required="">
                  </div>
                  <div class="form-group">
                    <label for="phone">{{ $s->text('t13') }}</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-input" placeholder="Masukkan nomor telepon Anda" required="">
                  </div>
                  <div class="form-group">
                    <label for="position">{{ $s->text('t14') }}</label>
                    <select id="position" name="job_posting_id" class="form-select" required="">
                      <option value="" disabled="" selected="" hidden="">{{ $s->text('t15') }}</option>@foreach($jobs as $job)<option value="{{ $job->id }}" @selected(old('job_posting_id') == $job->id)>{{ $job->title }}</option>@endforeach</select>
                  </div>
                  <div class="form-group">
                    <label for="location">{{ $s->text('t16') }}</label>
                    <select id="location" name="location" class="form-select">
                      <option value="" disabled="" selected="" hidden="">{{ $s->text('t17') }}</option>@foreach($jobs->pluck('location')->unique() as $loc)<option value="{{ $loc }}" @selected(old('location') == $loc)>{{ $loc }}</option>@endforeach</select>
                  </div>
                  <div class="form-group">
                    <label for="education">{{ $s->text('t18') }}</label>
                    <select id="education" name="education" class="form-select">
                      <option value="" disabled="" selected="" hidden="">{{ $s->text('t19') }}</option>
                      <option value="sma">{{ $s->text('t20') }}</option>
                      <option value="d3">{{ $s->text('t21') }}</option>
                      <option value="s1">{{ $s->text('t22') }}</option>
                      <option value="s2">{{ $s->text('t23') }}</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="experience">{{ $s->text('t24') }}</label>
                    <select id="experience" name="experience" class="form-select">
                      <option value="" disabled="" selected="" hidden="">{{ $s->text('t25') }}</option>
                      <option value="fresh">{{ $s->text('t26') }}</option>
                      <option value="1-2">{{ $s->text('t27') }}</option>
                      <option value="3-5">{{ $s->text('t28') }}</option>
                      <option value="5+">{{ $s->text('t29') }}</option>
                    </select>
                  </div>
                  <div class="form-group full-width">
                    <label for="about">{{ $s->text('t30') }}</label>
                    <textarea id="about" name="about" class="form-textarea" placeholder="Ceritakan tentang diri Anda...">{{ old('about') }}</textarea>
                  </div>
                </div>
                <div class="upload-section">
                  <label class="upload-label">{{ $s->text('t31') }} <span>{{ $s->text('t32') }}</span>
                  </label>
                  <div class="upload-box" onclick="document.getElementById('fileUpload').click();"><i class="fa-cloud-arrow-up fa-solid upload-box-icon"></i>
                    <div class="upload-box-text">{{ $s->text('t33') }}</div>
                    <div class="upload-box-subtext">{{ $s->text('t34') }}</div>
                    <input type="file" id="fileUpload" name="documents[]" class="file-input-hidden" multiple="" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                  </div>
                </div>
                <label class="checkbox-container">
                  <input type="checkbox" name="consent" value="1" required=""><span class="checkbox-text">{{ $s->text('t35') }}</span>
                </label>
                <button type="submit" class="btn-submit"> {{ $s->text('t36') }} <i class="fa-paper-plane fa-solid"></i>
                </button>
              <div class="cms-hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div></form>
            </div>
          </section>
        </div>
      </div>
    </section>