<?php
include __DIR__ . '/../config/database.php';

$data = $conn->query("SELECT * FROM orders WHERE bukti_pembayaran IS NOT NULL ORDER BY id_order DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Verifikasi Pembayaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{ background:#fff7f2; font-family:'Inter', sans-serif; }
.sidebar{ height:100vh; background: linear-gradient(180deg,#ff6a3d,#ff3d2e); color:white; padding:30px 20px; position:fixed; width:250px; }
.sidebar h4{ margin-bottom:40px; font-weight:700; }
.sidebar a{ display:flex; align-items:center; gap:12px; color:#ffe5dc; text-decoration:none; margin-bottom:10px; padding:12px; border-radius:12px; transition:.3s; }
.sidebar a:hover{ background:rgba(255,255,255,.2); color:white; }
.content{ margin-left:270px; padding:40px; }
.card{ border:none; border-radius:20px; background:white; box-shadow:0 10px 30px rgba(255,100,50,.08); }
.header-title{ font-weight:700; color:#ff4d2d; }
.table thead{ background:linear-gradient(135deg,#ff7a4d,#ff3d2e); color:white; }
.table tbody tr:hover{ background:#fff1eb; transform:scale(1.01); }
.bukti-img{ width:70px; border-radius:10px; cursor:pointer; }
.badge{ font-size:12px; padding:6px 10px; }
.btn i{ margin-right:4px; }

/* Smooth zoom + pan */
.zoom-wrap{ position:relative; overflow:hidden; cursor:grab; }
.zoom-wrap.grabbing{ cursor:grabbing; }
.zoom-img{ will-change: transform; transform-origin: 0 0; user-select:none; }

.controls{ position:absolute; right:12px; bottom:12px; display:flex; gap:8px; }
.controls .btn{ background:rgba(0,0,0,.6); color:#fff; border:none; }
</style>
</head>

<body>
<div class="sidebar">
<h4><i class="fa-solid fa-store"></i> Admin Panel</h4>
<a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="products.php"><i class="fa-solid fa-box"></i> Produk</a>
<a href="customers.php"><i class="fa-solid fa-users"></i> Customer</a>
<a href="payments.php"><i class="fa-solid fa-credit-card"></i> Pembayaran</a>
<a href="orders.php"><i class="fa-solid fa-file-invoice"></i> Orders</a>
<a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="content">
<div class="card p-4">
<h4 class="header-title mb-4"><i class="fa-solid fa-credit-card"></i> Verifikasi Pembayaran</h4>

<table class="table table-hover align-middle">
<thead>
<tr><th>Order</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
</thead>
<tbody>
<?php if($data && $data->num_rows > 0){ ?>
<?php while($row = $data->fetch_assoc()){ ?>
<tr>
<td>#<?= $row['id_order'] ?></td>
<td>
<div class="d-flex align-items-center gap-2">
<img src="../uploads/<?= $row['bukti_pembayaran'] ?>" class="bukti-img" onclick="lihatGambar('../uploads/<?= $row['bukti_pembayaran'] ?>')">
<button class="btn btn-dark btn-sm" onclick="lihatGambar('../uploads/<?= $row['bukti_pembayaran'] ?>')"><i class="fa-solid fa-eye"></i></button>
</div>
</td>
<td>
<?php
$status = strtolower($row['status']);
if($status == 'menunggu verifikasi') echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
elseif($status == 'diproses') echo "<span class='badge bg-primary'>Diproses</span>";
elseif($status == 'ditolak') echo "<span class='badge bg-danger'>Ditolak</span>";
else echo "<span class='badge bg-secondary'>$status</span>";
?>
</td>
<td>
<a href="setujui.php?id=<?= $row['id_order'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Setujui pembayaran?')"><i class="fa-solid fa-check"></i></a>
<a href="tolak.php?id=<?= $row['id_order'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tolak pembayaran?')"><i class="fa-solid fa-xmark"></i></a>
</td>
</tr>
<?php } ?>
<?php } else { ?>
<tr><td colspan="4" class="text-center text-muted">Belum ada pembayaran</td></tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

<!-- MODAL -->
<div class="modal fade" id="viewImageModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bukti Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="zoom-wrap" id="zoomWrap">
          <img id="modalImage" class="img-fluid rounded zoom-img" src="" draggable="false">
          <div class="controls">
            <button class="btn btn-sm" onclick="zoomBy(0.2)"><i class="fa-solid fa-plus"></i></button>
            <button class="btn btn-sm" onclick="zoomBy(-0.2)"><i class="fa-solid fa-minus"></i></button>
            <button class="btn btn-sm" onclick="resetZoom()"><i class="fa-solid fa-rotate"></i></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Smooth zoom + pan with pointer events
let scale = 1, minScale = 1, maxScale = 6;
let tx = 0, ty = 0; // translate
let isDown = false, lastX = 0, lastY = 0;

const wrap = document.getElementById('zoomWrap');
const img = document.getElementById('modalImage');

function apply(){
  img.style.transform = `translate3d(${tx}px, ${ty}px, 0) scale(${scale})`;
}

function resetZoom(){
  scale = 1; tx = 0; ty = 0; apply();
}

function zoomBy(delta){
  const rect = wrap.getBoundingClientRect();
  const cx = rect.width/2, cy = rect.height/2; // zoom to center (fast feel)
  const prev = scale;
  scale = Math.min(maxScale, Math.max(minScale, scale + delta));
  const k = scale/prev;
  // keep center stable
  tx = (tx - cx) * k + cx;
  ty = (ty - cy) * k + cy;
  apply();
}

function zoomAt(x, y, delta){
  const rect = wrap.getBoundingClientRect();
  const cx = x - rect.left;
  const cy = y - rect.top;
  const prev = scale;
  scale = Math.min(maxScale, Math.max(minScale, scale + delta));
  const k = scale/prev;
  tx = (tx - cx) * k + cx;
  ty = (ty - cy) * k + cy;
  apply();
}

function lihatGambar(src){
  img.src = src;
  resetZoom();
  new bootstrap.Modal(document.getElementById('viewImageModal')).show();
}

// Wheel zoom (fast & smooth)
wrap.addEventListener('wheel', (e)=>{
  e.preventDefault();
  const delta = -e.deltaY * 0.002; // faster than before
  zoomAt(e.clientX, e.clientY, delta);
}, { passive:false });

// Pointer events for smooth pan (works mouse & touch)
wrap.addEventListener('pointerdown', (e)=>{
  isDown = true; lastX = e.clientX; lastY = e.clientY; wrap.classList.add('grabbing');
  wrap.setPointerCapture(e.pointerId);
});

wrap.addEventListener('pointermove', (e)=>{
  if(!isDown) return;
  const dx = (e.clientX - lastX);
  const dy = (e.clientY - lastY);
  lastX = e.clientX; lastY = e.clientY;
  // adjust by scale so movement feels natural
  tx += dx;
  ty += dy;
  apply();
});

wrap.addEventListener('pointerup', (e)=>{
  isDown = false; wrap.classList.remove('grabbing');
  try{ wrap.releasePointerCapture(e.pointerId); }catch{}
});

wrap.addEventListener('pointercancel', ()=>{ isDown = false; wrap.classList.remove('grabbing'); });

// Double click to quick zoom
wrap.addEventListener('dblclick', (e)=>{
  zoomAt(e.clientX, e.clientY, 0.6);
});

</script>

</body>
</html>
