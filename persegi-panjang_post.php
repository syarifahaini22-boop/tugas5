<?php
$p = filter_input(INPUT_POST, 'panjang', FILTER_VALIDATE_FLOAT);
$l = filter_input(INPUT_POST, 'lebar', FILTER_VALIDATE_FLOAT);
$hasil = null;

if ($p !== null && $p !== false && $l !== null && $l !== false) {
    $luas = $p * $l;
    $kel  = 2 * ($p + $l);
    $hasil = ['luas'=>$luas, 'kel'=>$kel];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rumus Persegi Panjang — Tema Mocca</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  :root{
    --bg:#efe6dd;--card:#fffaf7;--accent:#8b5e3c;--accent-dark:#6a4428;
    --muted:#a88f7a;--text:#3b2f2f;--input-border:#e0d3c6;--shadow:rgba(59,47,47,0.08);
  }
  body{margin:0;font-family:"Inter",sans-serif;background:linear-gradient(180deg,var(--bg),#f8f3ef);color:var(--text);
       padding:28px;min-height:100vh;display:flex;align-items:center;justify-content:center}
  .wrap{width:100%;max-width:420px;padding:20px}
  .card{background:var(--card);border-radius:18px;padding:22px;box-shadow:0 10px 30px var(--shadow)}
  header{margin-bottom:12px}
  h2{margin:0;font-size:20px}
  p.lead{margin:6px 0 14px;color:var(--muted);font-size:13px}
  label{display:block;font-size:13px;margin-top:10px}
  input{width:100%;padding:10px 12px;border:1px solid var(--input-border);border-radius:10px;background:#fff}
  input:focus{border-color:var(--accent);outline:none}
  .actions{margin-top:14px;display:flex;gap:10px}
  .btn{padding:10px 16px;border-radius:10px;border:none;cursor:pointer;font-weight:600;
       background:linear-gradient(90deg,var(--accent),var(--accent-dark));color:#fff}
  .result{margin-top:16px;padding:14px;border-radius:12px;background:#f9f6f2;border:1px solid #e0d3c6}
  .result p{margin:6px 0}
</style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <header>
        <h2>Rumus Persegi Panjang</h2>
        <p class="lead">L = p × l · K = 2 × (p + l)</p>
      </header>

      <form method="post" action="">
        <label for="panjang">Panjang (p)</label>
        <input type="number" step="any" name="panjang" id="panjang" value="<?= $p ?? '' ?>" required>

        <label for="lebar">Lebar (l)</label>
        <input type="number" step="any" name="lebar" id="lebar" value="<?= $l ?? '' ?>" required>

        <div class="actions">
          <button type="submit" class="btn">Hitung</button>
        </div>
      </form>

      <?php if ($hasil): ?>
        <div class="result">
          <p>Dengan panjang = <b><?= $p ?></b> dan lebar = <b><?= $l ?></b>:</p>
          <p>➡️ Jadi luas persegi panjang = <b><?= number_format($hasil['luas'],2) ?></b></p>
          <p>➡️ Dan keliling persegi panjang = <b><?= number_format($hasil['kel'],2) ?></b></p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
