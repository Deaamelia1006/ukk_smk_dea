<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary: #6c5ce7;
            --accent: #00d4ff;
            --bg: #0f1220;
            --card: #15182a;
            --text: #e6e9f0;
        }
        body{
            min-height:100vh;
            background:
                radial-gradient(900px 400px at 10% 10%, rgba(108,92,231,.25), transparent 60%),
                radial-gradient(900px 400px at 90% 90%, rgba(0,212,255,.25), transparent 60%),
                linear-gradient(135deg, #0b1020 0%, #0f1220 60%, #0b1020 100%);
            display:flex;align-items:center;justify-content:center;color:var(--text);
        }
        .login-wrap {
            display:grid;grid-template-columns:1.2fr 1fr;gap:0;max-width:980px;width:100%;
            border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.45);
        }
        .hero {
            background:
                radial-gradient(800px 300px at 20% 30%, rgba(108,92,231,.35), transparent 60%),
                radial-gradient(800px 300px at 80% 70%, rgba(0,212,255,.35), transparent 60%),
                linear-gradient(160deg, #121633 0%, #1a2044 50%, #121633 100%);
            padding:48px;position:relative;
        }
        .hero .badge {
            display:inline-block;background:rgba(0,212,255,.12);color:#a7eaff;border:1px solid rgba(0,212,255,.35);
            padding:6px 12px;border-radius:999px;font-size:.8rem;letter-spacing:.4px;
        }
        .hero h1{font-weight:700;margin:18px 0 10px;font-size:2.1rem;}
        .hero p{opacity:.85}
        .glow{
            position:absolute;inset:auto -80px -80px auto;width:240px;height:240px;border-radius:50%;
            background:radial-gradient(circle, rgba(108,92,231,.8) 0, transparent 70%);
            filter:blur(60px);opacity:.35;pointer-events:none;
        }
        .card-side{
            background:var(--card);padding:36px 34px;
        }
        .brand{display:flex;align-items:center;gap:10px;margin-bottom:10px}
        .brand i{color:var(--accent)}
        .title{font-weight:600;margin-bottom:24px}
        .form-control{
            background:#0f1428;border:1px solid #262d45;color:var(--text);
        }
        .form-control:focus{border-color:var(--accent);box-shadow:0 0 0 0.2rem rgba(0,212,255,.15)}
        .btn-primary{
            background:linear-gradient(135deg, var(--primary), #4e43b9);border:none;
            box-shadow:0 12px 24px rgba(108,92,231,.35);
        }
        .btn-primary:hover{filter:brightness(1.05)}
        .small-note{opacity:.75;font-size:.9rem;margin-top:10px}
        @media (max-width: 768px){
            .login-wrap{grid-template-columns:1fr}
            .hero{display:none}
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="hero">
            <span class="badge">Perpustakaan Cerdas</span>
            <h1>Baca buku favorit, kapan saja</h1>
            <p>Login untuk akses koleksi, favorit, rating & ulasan, dan rekomendasi personal.</p>
            <div class="glow"></div>
        </div>
        <div class="card-side">
            <div class="brand">
                <i class="fas fa-book-open fa-lg"></i>
                <div>
                    <div>Perpustakaan</div>
                    <small class="text-muted">Digital</small>
                </div>
            </div>
            <h5 class="title">Masuk Akun</h5>
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger mb-3">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>
            <form action="<?= site_url('auth/process_login') ?>" method="post" autocomplete="on">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required autofocus placeholder="nama pengguna">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                <div class="small-note">Belum punya akun? Hubungi admin.</div>
            </form>
        </div>
    </div>
</body>
</html>
