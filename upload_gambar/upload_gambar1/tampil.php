<?php include "koneksi.php";
$result = $conn->query("SELECT * FROM news ORDER BY id DESC");
?>
<!DOCTYPE html><html lang="id"><head><title>Portal Berita</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0d0f14;
    --bg2: #13161e;
    --glass: rgba(255,255,255,0.05);
    --glass-border: rgba(255,255,255,0.10);
    --accent: #4f9cf9;
    --accent2: #7c6aff;
    --text: #e8eaf0;
    --muted: #6b7280;
  }
  * { box-sizing: border-box; }
  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
  }
  body::before {
    content: '';
    position: fixed; inset: 0; z-index: -1;
    background:
      radial-gradient(ellipse 60% 50% at 20% 20%, rgba(79,156,249,.12) 0%, transparent 60%),
      radial-gradient(ellipse 50% 40% at 80% 80%, rgba(124,106,255,.10) 0%, transparent 60%);
  }
  .glass {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-radius: 14px;
  }
  .navbar-glass {
    background: rgba(13,15,20,0.75);
    border-bottom: 1px solid var(--glass-border);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
  }
  .navbar-brand { font-family:'Syne',sans-serif; font-weight:700; letter-spacing:-.5px; color:var(--text)!important; }
  .btn-accent {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border: none; color: #fff; font-weight: 500; border-radius: 8px;
    transition: opacity .2s, transform .2s;
  }
  .btn-accent:hover { opacity:.88; transform:translateY(-1px); color:#fff; }
  .form-control, .form-select {
    background: rgba(255,255,255,.06)!important;
    border: 1px solid var(--glass-border)!important;
    color: var(--text)!important;
    border-radius: 8px;
  }
  .form-control::placeholder { color: var(--muted); }
  .form-control:focus {
    box-shadow: 0 0 0 2px rgba(79,156,249,.3)!important;
    border-color: var(--accent)!important;
  }
  .form-label { color: #9ca3af; font-size:.85rem; font-weight:500; letter-spacing:.3px; }
  .card-news {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    backdrop-filter: blur(14px);
    border-radius: 14px;
    overflow: hidden;
    transition: transform .25s, box-shadow .25s;
  }
  .card-news:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 32px rgba(79,156,249,.12);
    border-color: rgba(79,156,249,.25);
  }
  .card-news img { width:100%; height:175px; object-fit:cover; }
  .card-news .body { padding: 16px; }
  .card-news h5 { font-family:'Syne',sans-serif; font-weight:600; font-size:1rem; margin-bottom:6px; }
  .card-news p { color: var(--muted); font-size:.83rem; line-height:1.55; }
  .tag-author {
    display:inline-flex; align-items:center; gap:5px;
    background:rgba(79,156,249,.12); color:var(--accent);
    border-radius:20px; padding:2px 10px; font-size:.75rem; font-weight:500;
  }
  .card-news .footer {
    padding: 10px 16px 14px;
    display: flex; gap: 6px;
  }
  .btn-glass {
    background: rgba(255,255,255,.06);
    border: 1px solid var(--glass-border);
    color: var(--text); border-radius: 7px;
    font-size: .78rem; padding: 5px 12px;
    transition: background .2s, border-color .2s;
  }
  .btn-glass:hover { background:rgba(255,255,255,.12); color:#fff; }
  .btn-glass.warn { color: #f59e0b; }
  .btn-glass.warn:hover { border-color:#f59e0b; background:rgba(245,158,11,.1); }
  .btn-glass.danger { color: #f87171; }
  .btn-glass.danger:hover { border-color:#f87171; background:rgba(248,113,113,.1); }
  .page-title { font-family:'Syne',sans-serif; font-size:1.6rem; font-weight:700; }
  a { color: var(--accent); text-decoration:none; }
  a:hover { color: #7fb4fb; }
  .back-link { color: var(--muted); font-size:.88rem; }
  .back-link:hover { color: var(--text); }
  .hero-img { width:100%; max-height:360px; object-fit:cover; border-radius:10px; }
  .detail-meta { color: var(--muted); font-size:.84rem; }
  .empty-state { text-align:center; padding:80px 0; color:var(--muted); }
  .empty-state i { font-size:3rem; opacity:.4; }
</style>
</head>
<body>
<nav class="navbar-glass px-4 py-3 d-flex justify-content-between align-items-center mb-5">
  <span class="navbar-brand"><i class="bi bi-newspaper me-2" style="color:var(--accent)"></i>Portal Berita</span>
  <a href="form_upload.php" class="btn btn-accent btn-sm px-3">
    <i class="bi bi-plus me-1"></i>Tambah Berita
  </a>
</nav>
<div class="container pb-5">
  <div class="row g-4">
    <?php $no=1; while($row=$result->fetch_assoc()): ?>
    <div class="col-md-4">
      <div class="card-news">
        <img src="upload/<?= $row['image'] ?>" alt="">
        <div class="body">
          <h5><?= htmlspecialchars($row['title']) ?></h5>
          <p><?= substr(strip_tags($row['content']),0,90) ?>...</p>
          <div class="d-flex justify-content-between align-items-center mt-2">
            <span class="tag-author"><i class="bi bi-person-fill"></i><?= htmlspecialchars($row['author']) ?></span>
            <small style="color:var(--muted);font-size:.75rem"><?= date('d M Y',strtotime($row['date'])) ?></small>
          </div>
        </div>
        <div class="footer">
          <a href="detail.php?id=<?= $row['id'] ?>" class="btn-glass flex-fill text-center"><i class="bi bi-eye me-1"></i>Detail</a>
          <a href="edit.php?id=<?= $row['id'] ?>" class="btn-glass warn flex-fill text-center"><i class="bi bi-pencil me-1"></i>Edit</a>
          <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="btn-glass danger flex-fill text-center"><i class="bi bi-trash me-1"></i>Hapus</a>
        </div>
      </div>
    </div>
    <?php $no++; endwhile; ?>
    <?php if($result->num_rows===0): ?>
    <div class="col-12 empty-state"><i class="bi bi-inbox d-block mb-3"></i>Belum ada berita. <a href="form_upload.php">Tambah sekarang</a></div>
    <?php endif; ?>
  </div>
</div>
</body></html>
