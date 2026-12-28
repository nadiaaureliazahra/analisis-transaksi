<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Analisis Transaksi</title>

<style>
:root{--ink:#19172b;--muted:#858398;--purple:#7654e8;--line:#e9e7f0}
*{margin:0;padding:0;box-sizing:border-box}
html,body{min-height:100%;font-family:Arial,Helvetica,sans-serif;color:var(--ink)}
.auth-page{min-height:100vh;min-height:100svh;display:grid;grid-template-columns:minmax(0,1.04fr) minmax(430px,.96fr);background:#f7f7fb}
/* BRAND SIDE: visual identity built around product relationships and association rules */
.auth-brand{position:relative;isolation:isolate;min-width:0;min-height:100vh;overflow:hidden;padding:clamp(28px,4.1vw,64px);display:flex;flex-direction:column;justify-content:space-between;color:#fff;background:linear-gradient(145deg,#17152e 0%,#211747 54%,#17162c 100%)}
.auth-brand:before{content:"";position:absolute;z-index:-1;width:min(57vw,760px);aspect-ratio:1;right:-34%;top:12%;border:1px solid rgba(174,151,255,.13);border-radius:50%;box-shadow:0 0 0 70px rgba(142,113,255,.025),0 0 0 140px rgba(142,113,255,.018)}
.auth-brand:after{content:"";position:absolute;z-index:-1;inset:0;background:radial-gradient(ellipse at 78% 56%,rgba(111,74,231,.24),transparent 44%),linear-gradient(115deg,rgba(255,255,255,.025),transparent 40%);pointer-events:none}
.brand-top{display:flex;align-items:center;gap:12px;position:relative;z-index:2}
.brand-mark{width:41px;height:41px;display:grid;place-items:center;border:1px solid rgba(255,255,255,.2);border-radius:13px;background:linear-gradient(145deg,#8d6cf5,#5c3cc4);font-size:20px;color:#fff;box-shadow:0 8px 25px rgba(96,62,202,.3)}
.brand-logo-name{font-size:14px;font-weight:700;letter-spacing:.15px}
.brand-content{position:relative;z-index:2;width:min(100%,650px);margin:clamp(34px,5.5vh,72px) 0 clamp(28px,4vh,54px)}
.brand-kicker{display:flex;align-items:center;gap:10px;margin-bottom:22px;color:#c2b5f4;font-size:10px;font-weight:700;letter-spacing:2.1px;text-transform:uppercase}
.brand-kicker:before{content:"";width:25px;height:2px;background:#a88aff;border-radius:4px}
.brand-title{max-width:640px;margin:0 0 18px;font-size:clamp(40px,5.1vw,70px);line-height:1.01;letter-spacing:-3.4px;font-weight:750}
.brand-title span{color:#b39aff}
.brand-description{max-width:425px;color:#c0bdd3;font-size:clamp(12px,1.02vw,14px);line-height:1.85}
/* Relationship map: nodes and links represent products frequently appearing together. */
.brand-visual{position:relative;width:min(100%,570px);height:clamp(190px,26vh,270px);margin-top:clamp(25px,4vh,44px);border:1px solid rgba(196,181,255,.17);border-radius:22px;overflow:hidden;background:linear-gradient(135deg,rgba(255,255,255,.075),rgba(255,255,255,.025));box-shadow:0 22px 60px rgba(5,4,22,.18)}
.brand-visual:before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);background-size:28px 28px;mask-image:linear-gradient(90deg,#000,transparent 92%)}
.visual-caption{position:absolute;left:20px;top:17px;color:#aaa1cf;font-size:9px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase}
.visual-tag{position:absolute;right:17px;top:14px;padding:6px 9px;border:1px solid rgba(179,154,255,.25);border-radius:20px;color:#c8b9ff;background:rgba(117,82,224,.15);font-size:9px;letter-spacing:.3px}
.visual-links{position:absolute;inset:0;width:100%;height:100%;pointer-events:none}
.visual-links path{fill:none;stroke:#9a7cf2;stroke-width:1.5;stroke-dasharray:4 5;opacity:.75}
.visual-node{position:absolute;display:flex;align-items:center;gap:9px;padding:9px 12px;border:1px solid rgba(204,193,255,.22);border-radius:13px;background:rgba(36,31,69,.93);box-shadow:0 9px 24px rgba(7,5,25,.2);color:#f4f0ff;font-size:11px;font-weight:700;white-space:nowrap}
.visual-node .node-icon{width:29px;height:29px;display:grid;place-items:center;border-radius:9px;background:rgba(145,111,245,.2);font-size:15px}
.visual-node.primary{left:7%;top:43%;border-color:rgba(180,151,255,.55);background:linear-gradient(135deg,#7654d9,#4b369b);box-shadow:0 10px 30px rgba(105,74,215,.28)}
.visual-node.secondary.one{right:8%;top:25%}.visual-node.secondary.two{right:8%;bottom:18%}
.visual-node.secondary .node-icon{background:rgba(255,255,255,.09)}
.visual-metric{position:absolute;left:7%;bottom:13%;display:flex;gap:7px;align-items:center;color:#aaa4c4;font-size:9px;letter-spacing:.2px}
.visual-metric strong{color:#b8a3ff;font-size:11px}
.visual-dot{width:5px;height:5px;border-radius:50%;background:#9d7cf5;box-shadow:0 0 9px #9d7cf5}
.brand-bottom{position:relative;z-index:2;display:flex;align-items:center;justify-content:space-between;gap:15px;color:#89849f;font-size:10px;letter-spacing:.35px}
.brand-bottom .brand-index{color:#b4a5e6;letter-spacing:1.4px}
/* LOGIN SIDE */
.auth-content{min-width:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:clamp(28px,5vw,76px);background:#f8f8fb;overflow-y:auto}
.auth-card{width:100%;max-width:410px;padding:clamp(27px,3.1vw,43px);border:1px solid #eeedf3;border-radius:22px;background:#fff;box-shadow:0 22px 70px rgba(31,26,68,.065)}
.auth-heading{margin-bottom:30px}.auth-heading h2{margin-bottom:9px;color:#211f35;font-size:clamp(25px,2.2vw,30px);font-weight:700;letter-spacing:-.8px}.auth-heading p{color:var(--muted);font-size:13px;line-height:1.65}
.auth-status{padding:11px 13px;margin-bottom:19px;border-radius:9px;background:#ecfdf3;color:#16834a;font-size:12px}
.auth-field{margin-bottom:19px}.auth-field label{display:block;margin-bottom:8px;color:#48445e;font-size:12px;font-weight:600}
.auth-input{width:100%;height:49px;padding:0 14px;border:1px solid #e5e3ee;border-radius:11px;outline:none;background:#fff;color:#302c46;font-size:13px;transition:border-color .2s,box-shadow .2s}.auth-input:focus{border-color:#8068e8;box-shadow:0 0 0 4px rgba(112,87,207,.10)}.auth-input::placeholder{color:#b0adbd}.password-wrap{position:relative}.password-wrap .auth-input{padding-right:52px}.password-toggle{position:absolute;top:50%;right:13px;transform:translateY(-50%);display:grid;place-items:center;width:29px;height:29px;padding:0;border:0;border-radius:7px;background:transparent;color:#858398;cursor:pointer;transition:color .2s,background .2s}.password-toggle:hover{color:#7057cf;background:#f3f0ff}.password-toggle:focus-visible{outline:2px solid #8068e8;outline-offset:2px}.password-toggle svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.auth-error{margin-top:6px;color:#dc3545;font-size:11px}
.auth-options{display:flex;justify-content:flex-end;align-items:center;gap:12px;margin:4px 0 23px;font-size:12px}.auth-link{color:#7057cf;text-decoration:none;font-weight:600}.auth-link:hover{text-decoration:underline}
.auth-submit{width:100%;height:49px;border:0;border-radius:11px;background:linear-gradient(100deg,#7654e8,#6246d0);color:#fff;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 9px 20px rgba(89,64,181,.2);transition:transform .2s,filter .2s,box-shadow .2s}.auth-submit:hover{transform:translateY(-2px);filter:brightness(1.05);box-shadow:0 12px 24px rgba(89,64,181,.26)}
.auth-footer{padding-top:23px;margin-top:25px;border-top:1px solid #f0eff5;color:#858296;text-align:center;font-size:12px}
@media(max-width:900px){.auth-page{grid-template-columns:minmax(0,1fr) minmax(360px,.9fr)}.auth-brand{padding:32px}.brand-title{font-size:clamp(38px,5.2vw,57px);letter-spacing:-2.6px}.auth-content{padding:30px}.brand-visual{height:205px}.visual-node{font-size:10px;padding:8px 9px}}
@media(max-width:720px){.auth-page{display:flex;flex-direction:column;min-height:100vh}.auth-brand{min-height:390px;padding:27px 25px 22px}.brand-content{margin:34px 0 20px}.brand-title{font-size:clamp(38px,8vw,54px);letter-spacing:-2px}.brand-description{max-width:470px}.brand-visual{height:175px;margin-top:22px}.brand-bottom{font-size:9px}.auth-content{min-height:auto;flex:1;padding:28px 20px 38px}.auth-card{max-width:470px;padding:30px 27px}}
@media(max-width:420px){.auth-brand{min-height:365px;padding:23px 21px 18px}.brand-content{margin:29px 0 17px}.brand-kicker{font-size:9px;margin-bottom:17px}.brand-title{font-size:37px;line-height:1.02}.brand-description{font-size:12px}.brand-visual{height:155px;margin-top:18px;border-radius:17px}.visual-node{gap:6px;padding:7px 8px;font-size:9px}.visual-node .node-icon{width:24px;height:24px;font-size:12px}.visual-node.primary{left:5%}.visual-node.secondary.one,.visual-node.secondary.two{right:4%}.visual-caption{left:13px;top:13px;font-size:8px}.visual-tag{right:11px;top:10px;font-size:8px}.visual-metric{left:5%;bottom:10%;font-size:8px}.auth-content{padding:22px 15px 30px}.auth-card{padding:26px 21px;border-radius:17px}.auth-heading{margin-bottom:25px}.auth-options{font-size:11px}}
@media(max-height:700px) and (min-width:721px){.auth-brand{padding-top:24px;padding-bottom:24px}.brand-content{margin:22px 0}.brand-title{font-size:clamp(37px,4.4vw,57px)}.brand-visual{height:165px;margin-top:18px}.auth-content{padding-top:18px;padding-bottom:18px}.auth-card{padding-top:25px;padding-bottom:25px}.auth-heading{margin-bottom:22px}.auth-field{margin-bottom:14px}}

/* Registration form: same visual language as the login reference */
.auth-card.register-card{max-width:510px;padding:clamp(22px,2.35vw,34px)}
.register-card .auth-heading{margin-bottom:20px}
.register-card .auth-field{margin-bottom:12px}
.register-card .auth-field label{margin-bottom:7px}
.register-card .auth-input,.register-card .auth-select{
 width:100%;height:43px;padding:0 13px;border:1px solid #e5e3ee;border-radius:11px;
 outline:none;background:#fff;color:#302c46;font-family:inherit;font-size:12px;
 transition:border-color .2s,box-shadow .2s
}
.register-card .auth-input:focus,.register-card .auth-select:focus{
 border-color:#8068e8;box-shadow:0 0 0 4px rgba(112,87,207,.10)
}
.register-card .auth-input::placeholder{color:#b0adbd}
.register-card .auth-hint{display:block;margin-top:5px;color:#9290a2;font-size:10px;line-height:1.45}
.register-card .auth-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 12px}
.register-card .auth-divider{height:1px;margin:9px 0;background:#efedf5}
.register-card .auth-submit{margin-top:2px}
.register-card .auth-footer{padding-top:17px;margin-top:17px}
@media(max-height:760px) and (min-width:721px){
 .auth-content{align-items:flex-start;padding-top:18px;padding-bottom:18px}
 .auth-card.register-card{margin:auto 0;padding-top:20px;padding-bottom:20px}
 .register-card .auth-heading{margin-bottom:14px}
 .register-card .auth-field{margin-bottom:8px}
 .register-card .auth-input,.register-card .auth-select{height:37px}
 .register-card .auth-divider{margin:6px 0}
 .register-card .auth-footer{padding-top:12px;margin-top:12px}
}
@media(max-width:520px){
 .register-card .auth-grid{grid-template-columns:1fr;gap:0}
 .auth-card.register-card{padding:24px 20px}
}

</style>
</head>
<body>
<div class="auth-page">

    <section class="auth-brand">
        <div class="brand-top">
            <div class="brand-mark">◈</div>
            <div class="brand-logo-name">Analisis Transaksi</div>
        </div>

        <div class="brand-content">
            <div class="brand-kicker">Mulai gunakan aplikasi</div>
            <h1 class="brand-title">Mulai kelola.<br><span>Pahami pola bisnis.</span></h1>
            <p class="brand-description">
                Pahami hubungan antarproduk dari data transaksi, temukan pola pembelian,
                dan gunakan insight untuk mendukung keputusan bisnis.
            </p>

            <div class="brand-visual" aria-label="Ilustrasi hubungan antarproduk dalam analisis pola pembelian">
                <div class="visual-caption">Peta hubungan produk</div>
                <div class="visual-tag">ASSOCIATION RULES</div>
                <svg class="visual-links" viewBox="0 0 570 250" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M155 126 C220 126 235 78 340 78" />
                    <path d="M155 126 C220 126 235 177 340 177" />
                    <path d="M155 126 C245 126 280 126 340 126" />
                    <circle cx="155" cy="126" r="4" fill="#c2aaff" />
                    <circle cx="340" cy="78" r="3" fill="#a98bff" />
                    <circle cx="340" cy="126" r="3" fill="#a98bff" />
                    <circle cx="340" cy="177" r="3" fill="#a98bff" />
                </svg>
                <div class="visual-node primary">
                    <span class="node-icon">☕</span>
                    <span>Kopi</span>
                </div>
                <div class="visual-node secondary one">
                    <span class="node-icon">🥐</span>
                    <span>Roti</span>
                </div>
                <div class="visual-node secondary two">
                    <span class="node-icon">🥛</span>
                    <span>Susu</span>
                </div>
                <div class="visual-metric"><span class="visual-dot"></span> Contoh relasi produk <strong>→</strong> pola pembelian
                </div>
            </div>
        </div>

        <div class="brand-bottom">
            <span>© {{ date('Y') }} Analisis Transaksi</span>
        </div>
    </section>

    <main class="auth-content">
        <div class="auth-card register-card">

            <div class="auth-heading">
                <h2>Buat Akun Baru</h2>
                <p>Lengkapi informasi berikut untuk mulai menggunakan aplikasi.</p>
            </div>

<form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- JENIS PENDAFTARAN -->
                <div class="auth-field">
                    <label for="registration_type">Jenis Pendaftaran</label>

                    <select
                        id="registration_type"
                        name="registration_type"
                        class="auth-select"
                        required
                        onchange="toggleRegistrationFields()"
                    >
                        <option value="create_store"
                            {{ old('registration_type', 'create_store') === 'create_store' ? 'selected' : '' }}>
                            Membuat Toko Baru
                        </option>

                        <option value="join_store"
                            {{ old('registration_type') === 'join_store' ? 'selected' : '' }}>
                            Bergabung dengan Toko
                        </option>
                    </select>

                    @error('registration_type')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- MEMBUAT TOKO -->
                <div id="store_name_field" class="auth-field">
                    <label for="store_name">Nama Toko</label>

                    <input
                        id="store_name"
                        class="auth-input"
                        type="text"
                        name="store_name"
                        value="{{ old('store_name') }}"
                        placeholder="Masukkan nama toko"
                    >

                    <small class="auth-hint">
                        Nama toko yang akan digunakan untuk mengelola data bisnis.
                    </small>

                    @error('store_name')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- BERGABUNG DENGAN TOKO -->
                <div id="invitation_code_field" class="auth-field" style="display:none;">
                    <label for="invitation_code">Kode Undangan</label>

                    <input
                        id="invitation_code"
                        class="auth-input"
                        type="text"
                        name="invitation_code"
                        value="{{ old('invitation_code') }}"
                        placeholder="Masukkan kode undangan toko"
                    >

                    <small class="auth-hint">
                        Masukkan kode undangan yang diberikan oleh Admin toko.
                    </small>

                    @error('invitation_code')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-divider"></div>

                <!-- NAMA DAN EMAIL -->
                <div class="auth-grid">
                    <div class="auth-field">
                        <label for="name">Nama Lengkap</label>

                        <input
                            id="name"
                            class="auth-input"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap"
                            required
                            autocomplete="name"
                        >

                        @error('name')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="email">Alamat Email</label>

                        <input
                            id="email"
                            class="auth-input"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            autocomplete="username"
                        >

                        @error('email')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="auth-grid">
                    <div class="auth-field">
                        <label for="password">Kata Sandi</label>

                        <input
                            id="password"
                            class="auth-input"
                            type="password"
                            name="password"
                            placeholder="Buat kata sandi"
                            required
                            autocomplete="new-password"
                        >

                        @error('password')
                            <div class="auth-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>

                        <input
                            id="password_confirmation"
                            class="auth-input"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            required
                            autocomplete="new-password"
                        >
                    </div>
                </div>

                <button type="submit" class="auth-submit">
                    Buat Akun
                </button>
            </form>

<div class="auth-footer">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="auth-link">
                    Masuk di sini
                </a>
            </div>

        </div>
    </main>

</div>

<script>
    function toggleRegistrationFields() {
        const registrationType = document.getElementById('registration_type').value;

        const storeField = document.getElementById('store_name_field');
        const invitationField = document.getElementById('invitation_code_field');

        const storeInput = document.getElementById('store_name');
        const invitationInput = document.getElementById('invitation_code');

        if (registrationType === 'create_store') {
            storeField.style.display = 'block';
            invitationField.style.display = 'none';

            storeInput.required = true;
            storeInput.disabled = false;

            invitationInput.required = false;
            invitationInput.disabled = true;
        } else {
            storeField.style.display = 'none';
            invitationField.style.display = 'block';

            storeInput.required = false;
            storeInput.disabled = true;

            invitationInput.required = true;
            invitationInput.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleRegistrationFields();
    });
</script>
</body>
</html>
