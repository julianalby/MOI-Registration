<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Pelanggan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
    <style>
        * {
            box-sizing:border-box;
        }

        html {
            color-scheme: light;
            scrollbar-color: #cbd5e1 transparent;
            zoom: 0.9;
        }

        body {
            margin:0;
            background:#f8fafc;
            color:#1e293b;
            font:14px Inter,system-ui,sans-serif;
        }

        main {
            max-width:920px;
            margin:auto;
            padding:46px 0;
        }

        header {
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            padding:0 4px;
            margin-bottom:26px;
        }

        h1 {
            font-size:24px;
            margin:0 0 12px;
            color:#0f172a;
        }

        header p,.head p {
            margin:0;
            color:#64748b;
        }

        .badge {
            background:#eff6ff;
            border:1px solid #bfdbfe;
            color:#2563eb;
            border-radius:99px;
            padding:8px 14px;
            font-weight:600;
            font-size:13px;
        }

        form {
            background:#fff;
            border:1px solid #e2e8f0;
            border-top:4px solid #2563eb;
            border-radius:14px;
            padding:36px;
            box-shadow:0 10px 30px #0f172a0d;
        }

        section {
            border:1px solid #e2e8f0;
            border-radius:14px;
            padding:27px;
            margin-bottom:27px;
        }

        .head {
            display:flex;
            gap:14px;
            margin-bottom:30px;
        }

        .head i {
            width:31px;
            height:31px;
            border-radius:50%;
            background:#eff6ff;
            color:#2563eb;
            display:grid;
            place-items:center;
            font-style:normal;
            font-weight:700;
        }

        h2 {
            font-size:16px;
            margin:0 0 7px;
            color:#0f172a;
        }

        .head p {
            font-size:12.5px;
        }

        .grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px 18px;
        }

        .full {
            grid-column:1/-1;
        }

        label {
            display:block;
            font-weight:600;
            margin-bottom:10px;
        }

        label b {
            color:#ef4444;
        }

        label small {
            font-weight:400;
            color:#94a3b8;
            margin-left:8px;
        }

        input,select,textarea {
            width:100%;
            height:47px;
            border:1px solid #cbd5e1;
            border-radius:9px;
            padding:0 16px;
            font:inherit;
            font-size:15px;
            background-color:#fff;
            color:#0f172a;
        }

        textarea {
            height:60px;
            padding-top:10px;
            resize:vertical;
        }

        ::placeholder {
            color:#94a3b8;
        }

        :focus {
            outline:3px solid #dbeafe;
            border-color:#2563eb;
        }

        .phone {
            display:flex;
        }

        .phone span {
            display:grid;
            place-items:center;
            width:59px;
            flex:none;
            background:#f8fafc;
            border:1px solid #cbd5e1;
            border-right:0;
            border-radius:9px 0 0 9px;
            font-weight:600;
        }

        .phone input {
            border-radius:0 9px 9px 0;
        }

        .info {
            border:1px dashed #cbd5e1;
            background:#f8fafc;
            border-radius:9px;
            padding:30px;
            text-align:center;
            color:#64748b;
        }

        .actions {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:18px;
            margin:36px 4px 0;
        }

        .actions button {
            height:52px;
            border-radius:9px;
            border:1px solid #cbd5e1;
            background:#fff;
            font:700 15px Inter,sans-serif;
            cursor:pointer;
            color:#1e293b;
        }

        .actions button[type=submit] {
            background:#2563eb;
            border-color:#2563eb;
            color:#fff;
            box-shadow:0 6px 14px #2563eb26;
        }

        .note {
            text-align:center;
            color:#94a3b8;
            font-size:12.5px;
            margin:18px 0 0;
        }

        .msg {
            padding:12px 16px;
            border-radius:9px;
            margin-bottom:20px;
            background:#f0fdf4;
            color:#166534;
        }

        .err {
            background:#fef2f2;
            color:#991b1b;
        }

        @media(max-width:960px) {
            main {
                padding:24px 12px;
            }
            form {
                padding:14px;
            }
            section {
                padding:18px;
            }
        }
        @media(max-width:600px) {
            .grid,.actions {
                grid-template-columns:1fr;
            }
            .badge {
                display:none;
            }
        }
        .manual {
            margin-top: 12px;
        }
    </style>
</head>
<body>
<main>
    <header>
        <div>
            <h1>Registrasi Pelanggan</h1>
            <p>Lengkapi data berikut untuk proses pendaftaran layanan internet.</p>
        </div>
        <span class="badge">● Customer Registration</span>
    </header>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        @if (session('success'))
            <div class="msg">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="msg err">{{ $errors->first() }}</div>
        @endif

        {{-- 1. Identitas & Kontak --}}
        <section>
            <div class="head">
                <i>1</i>
                <div>
                    <h2>Identitas &amp; Kontak</h2>
                    <p>Silahkan isi data dengan benar</p>
                </div>
            </div>

            <div class="grid">
                <div>
                    <label for="first_name">First Name <b>*</b></label>
                    <input id="first_name" name="first_name" type="text"
                           placeholder="Nama Depan" value="{{ old('first_name') }}" required>
                </div>
                <div>
                    <label for="last_name">Last Name <b>*</b></label>
                    <input id="last_name" name="last_name" type="text"
                           placeholder="Nama Belakang" value="{{ old('last_name') }}" required>
                </div>
                <div class="full">
                    <label for="email">Email <b>*</b></label>
                    <input id="email" name="email" type="email"
                           placeholder="Masukkan alamat email" value="{{ old('email') }}" required>
                </div>

                <div>
                    <label for="id_type">Jenis Identitas <b>*</b></label>
                    <select id="id_type" name="id_type" required>
                        <option value="">- pilih -</option>
                        @foreach (['KTP', 'Passport', 'Tax_id (NPWP)', 'Kitas'] as $type)
                            <option @selected(old('id_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="id_number">Nomor Identitas <b>*</b></label>
                    <input id="id_number" name="id_number" type="text"
                           placeholder="Masukkan nomor identitas" value="{{ old('id_number') }}" required>
                </div>

                @foreach ([
                    'phone' => ['Nomor Seluler Utama', '81234567890'],
                    'phone_alt' => ['Nomor Cadangan (Opsional)', '83164747713'],
                ] as $name => [$label, $example])
                    <div>
                        <label for="{{ $name }}">{{ $label }}</label>
                        <div class="phone">
                            <span>+62</span>
                            <input id="{{ $name }}" name="{{ $name }}" type="tel"
                                   placeholder="contoh: {{ $example }}" value="{{ old($name) }}">
                        </div>
                    </div>
                @endforeach

                <div class="full">
                    <label for="affiliator">Afiliator (Opsional)</label>
                    <select id="affiliator" name="affiliator">
                        <option value="">- Tanpa Afiliator -</option>
                        <option value="other" @selected(old('affiliator') === 'other')>Lainnya (Ketik Manual)</option>
                    </select>
                    <input id="affiliator_name" name="affiliator_name" class="manual"
                           aria-label="Nama afiliator" placeholder="Masukkan nama afiliator secara manual"
                           value="{{ old('affiliator_name') }}" hidden>
                </div>
            </div>
        </section>

        {{-- 2. Alamat --}}
        <section>
            <div class="head">
                <i>2</i>
                <div>
                    <h2>Alamat (Wajib)</h2>
                    <p>Masukkan alamat pemasangan layanan internet secara lengkap</p>
                </div>
            </div>

            <div class="grid">
                <div class="full">
                    <label for="apartment">Apartemen <b>*</b></label>
                    <select id="apartment" name="apartment" required>
                        <option value="">- pilih apartemen -</option>
                        @foreach ($apartments as $apartment)
                            <option @selected(old('apartment') === $apartment)>{{ $apartment }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tower">Tower <b>*</b></label>
                    <input id="tower" name="tower" type="text"
                           placeholder="San Francisco Bay" value="{{ old('tower') }}" required>
                </div>
                <div>
                    <label for="floor">Lantai <b>*</b></label>
                    <input id="floor" name="floor" type="text"
                           placeholder="Masukkan lantai" value="{{ old('floor') }}" required>
                </div>
                <div class="full">
                    <label for="unit">Nomor Unit <b>*</b></label>
                    <input id="unit" name="unit" type="text"
                           placeholder="Masukkan nomor unit" value="{{ old('unit') }}" required>
                </div>
            </div>
        </section>

        {{-- 3. Paket Internet --}}
        <section>
            <div class="head">
                <i>3</i>
                <div>
                    <h2>Paket Internet</h2>
                    <p>Pilihan paket internet yang dipasang</p>
                </div>
            </div>

            <div class="grid">
                <div class="full">
                    <label for="package">Pilih Paket Internet <b>*</b></label>
                    <select id="package" name="package" required>
                        <option value="">- pilih paket -</option>
                        @foreach ($packages as $key => $package)
                            <option value="{{ $key }}" @selected(old('package') === $key)>{{ $package }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="full info" id="info"></div>

                <div class="full">
                    <label for="notes">Catatan <small>(Opsional)</small></label>
                    <textarea id="notes" name="notes"
                              placeholder="Contoh: Pasang modem di lantai 2, hubungi via WA sebelum ke lokasi, dll.">{{ old('notes') }}</textarea>
                </div>
            </div>
        </section>

        <div class="actions">
            <button type="reset">Batal</button>
            <button type="submit">Kirim Registrasi</button>
        </div>
        <p class="note">Pastikan data yang Anda input sudah benar sebelum mengirim.</p>
    </form>
</main>

<script>
    const affiliator = document.getElementById('affiliator');
    const affiliatorName = document.getElementById('affiliator_name');
    const packageSelect = document.getElementById('package');
    const packageInfo = document.getElementById('info');

    function toggleAffiliatorName() {
        const isOther = affiliator.value === 'other';

        affiliatorName.hidden = !isOther;
        affiliatorName.disabled = !isOther;
        affiliatorName.required = isOther;
    }

    function showPackageInfo() {
        packageInfo.textContent = packageSelect.value
            ? packageSelect.selectedOptions[0].text
            : 'Silakan pilih paket internet terlebih dahulu.';
    }

    function refresh() {
        toggleAffiliatorName();
        showPackageInfo();
    }

    affiliator.addEventListener('change', toggleAffiliatorName);
    packageSelect.addEventListener('change', showPackageInfo);
    affiliator.form.addEventListener('reset', () => setTimeout(refresh));

    refresh();
</script>
</body>
</html>
