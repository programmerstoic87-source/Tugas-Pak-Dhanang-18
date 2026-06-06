<?php include "koneksi.php";
$id=$_GET['id']??$_POST['id']??0;
$row=$conn->query("SELECT * FROM news WHERE id=$id")->fetch_assoc();
if(!$row){ echo "Data tidak ditemukan!"; exit(); }
if(isset($_POST['submit'])){
    $title=$_POST['title']; $content=$_POST['content']; $author=$_POST['author'];
    if(!empty($_FILES['image']['name'])){
        $img=$_FILES['image']['name'];
        $baru=time().'_'.basename($img);
        $ext=strtolower(pathinfo($img,PATHINFO_EXTENSION));
        if(!in_array($ext,['jpg','jpeg','png','gif'])) die("Format tidak valid!");
        if(move_uploaded_file($_FILES['image']['tmp_name'],"upload/".$baru)){
            if(file_exists("upload/".$row['image'])) unlink("upload/".$row['image']);
        }
    } else { $baru=$row['image']; }
    $sql="UPDATE news SET title='$title',content='$content',author='$author',image='$baru' WHERE id=$id";
    $conn->query($sql) ? header("Location: tampil.php") : die("Gagal update!");
}
?>
<!DOCTYPE html><html lang="id"><head><title>Edit Berita</title>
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
<nav class="navbar-glass px-4 py-3 mb-5">
  <span class="navbar-brand"><i class="bi bi-newspaper me-2" style="color:var(--accent)"></i>Portal Berita</span>
</nav>
<div class="container pb-5" style="max-width:660px">
  <a href="tampil.php" class="back-link d-inline-flex align-items-center gap-1 mb-4">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
  <div class="glass p-4">
    <div class="page-title mb-4"><i class="bi bi-pencil me-2" style="color:#f59e0b"></i>Edit Berita</div>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $id ?>">
      <div class="mb-3">
        <label class="form-label">JUDUL</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">KONTEN</label>
        <textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($row['content']) ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">AUTHOR</label>
        <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($row['author']) ?>" required>
      </div>
      <div class="mb-4">
        <label class="form-label">GAMBAR SAAT INI</label><br>
        <img src="upload/<?= $row['image'] ?>" id="preview" style="max-height:200px;border-radius:8px;max-width:100%"><br>
        <label class="form-label mt-3">GANTI GAMBAR <span style="color:var(--muted)">(opsional)</span></label>
        <input type="file" name="image" class="form-control" accept="image/*" onchange="prev(this)">
      </div>
      <button type="submit" name="submit" class="btn btn-accent w-100 py-2">
        <i class="bi bi-save me-2"></i>Simpan Perubahan
      </button>
    </form>
  </div>
</div>
<script>function prev(i){if(i.files[0])document.getElementById('preview').src=URL.createObjectURL(i.files[0]);}</script>
</body></html>
