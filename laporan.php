<?php 
include 'header.php'; 
include 'koneksi.php';

$where = "WHERE 1=1";
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-t');
$filter_outlet = isset($_GET['id_outlet']) ? $_GET['id_outlet'] : (isset($_SESSION['id_outlet']) ? $_SESSION['id_outlet'] : '');

if($tgl_awal != '' && $tgl_akhir != ''){
    $where .= " AND DATE(t.tgl) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

if($filter_outlet != ''){
    $where .= " AND t.id_outlet = '$filter_outlet'";
    $id_outlet = $filter_outlet;
} else {
    $id_outlet = 0;
}

// Hitung total data
$q_transaksi = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_transaksi t $where");
$t_transaksi = mysqli_fetch_assoc($q_transaksi)['total'];

// Ambil data outlet
$q_outlet = mysqli_query($conn, "SELECT nama, alamat FROM tb_outlet WHERE id='$id_outlet'");
$outlet_data = mysqli_fetch_assoc($q_outlet);
$nama_outlet = $outlet_data ? $outlet_data['nama'] : 'Semua Outlet';
$alamat_outlet = $outlet_data ? $outlet_data['alamat'] : '';

// Ambil data laporan dan hitung grand total
$grand_total = 0;
$laporan_data = [];
$query_laporan = mysqli_query($conn, "SELECT t.*, m.nama as nama_member FROM tb_transaksi t LEFT JOIN tb_member m ON t.id_member = m.id $where ORDER BY t.tgl DESC");
while($data = mysqli_fetch_array($query_laporan)){
    $subtotal = 0;
    $q_item = mysqli_query($conn, "SELECT dt.qty, p.harga FROM tb_detail_transaksi dt JOIN tb_paket p ON dt.id_paket = p.id WHERE dt.id_transaksi = '".$data['id']."'");
    while($item = mysqli_fetch_array($q_item)){
        $subtotal += ($item['qty'] * $item['harga']);
    }
    $diskon = ($subtotal * $data['diskon']) / 100;
    $pajak = ($subtotal * $data['pajak']) / 100;
    $total = $subtotal - $diskon + $data['biaya_tambahan'] + $pajak;
    
    $grand_total += $total;
    $data['total_calculated'] = $total;
    $laporan_data[] = $data;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-normal text-secondary mb-0"><i class="bi bi-file-earmark-text text-secondary me-2"></i> Laporan Layanan Laundry</h3>
    <div>
        <a href="laporan.php?tgl_awal=&tgl_akhir=&id_outlet=" class="btn btn-outline-primary fw-medium px-3 py-2 d-print-none me-2" style="border-radius: 6px; font-size: 14px; background: white;"><i class="bi bi-list-ul me-1"></i> Semua Transaksi</a>
        <button class="btn btn-outline-secondary fw-medium px-3 py-2 d-print-none" onclick="window.print()" style="border-radius: 6px; font-size: 14px; background: white;"><i class="bi bi-printer me-1"></i> Cetak Laporan</button>
    </div>
</div>

<form method="GET" class="mb-4 d-print-none">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small fw-bold">Dari Tanggal</label>
            <input type="date" class="form-control" name="tgl_awal" value="<?php echo $tgl_awal; ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Sampai Tanggal</label>
            <input type="date" class="form-control" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Outlet</label>
            <select class="form-select" name="id_outlet">
                <option value="">Semua Outlet</option>
                <?php
                $outlets = mysqli_query($conn, "SELECT * FROM tb_outlet");
                while($o = mysqli_fetch_array($outlets)){
                    $selected = ($filter_outlet == $o['id']) ? 'selected' : '';
                    echo "<option value='".$o['id']."' $selected>".$o['nama']."</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100" style="background-color: #5c59e8; border: none;"><i class="bi bi-funnel me-1"></i> Filter</button>
        </div>
    </div>
</form>

<style>
@media print {
    .d-print-none { display: none !important; }
    #sidebar, .topbar { display: none !important; }
    #content-wrapper { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
    body { background-color: white !important; }
    .card { border: none !important; box-shadow: none !important; margin-bottom: 20px !important; }
    /* Fix table cut off issue during printing */
    .table-responsive { overflow: visible !important; }
    .table { width: 100% !important; max-width: 100% !important; }
    th, td { white-space: normal !important; word-wrap: break-word; }
}
</style>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 8px;">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-6">
                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 1px;">Outlet</p>
                <h5 class="fw-bold text-dark mb-1"><?php echo $nama_outlet; ?></h5>
                <p class="text-muted mb-0" style="font-size: 14px;"><?php echo $alamat_outlet; ?></p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 1px;">Tanggal Cetak</p>
                <h6 class="fw-bold text-dark mb-0"><?php echo date('d F Y'); ?></h6>
                <p class="text-muted mb-0" style="font-size: 14px;"><?php echo date('H:i'); ?> WIB</p>
            </div>
        </div>
    </div>
</div>

<div class="row gx-3 mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="card border-0 h-100 position-relative overflow-hidden" style="background-color: #5c59e8; color: white; border-radius: 8px;">
            <div class="card-body p-4">
                <p class="mb-1" style="font-size: 13px; font-weight: 500;">Total Transaksi</p>
                <h2 class="fw-bold mb-0"><?php echo $t_transaksi; ?> Transaksi</h2>
                <i class="bi bi-file-earmark-text position-absolute opacity-25" style="font-size: 4rem; right: 20px; bottom: 5px;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="card border-0 h-100 position-relative overflow-hidden" style="background-color: #10b981; color: white; border-radius: 8px;">
            <div class="card-body p-4">
                <p class="mb-1" style="font-size: 13px; font-weight: 500;">Total Pendapatan</p>
                <h2 class="fw-bold mb-0">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></h2>
                <i class="bi bi-cash-stack position-absolute opacity-25" style="font-size: 4rem; right: 20px; bottom: 5px;"></i>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4 mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
        <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-text text-primary me-2"></i> Laporan Data Transaksi</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode Invoice</th>
                        <th width="20%">Member</th>
                        <th width="15%">Tanggal</th>
                        <th width="15%">Status</th>
                        <th width="15%">Pembayaran</th>
                        <th width="15%">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($laporan_data as $data){
                        $total = $data['total_calculated'];
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $data['kode_invoice']; ?></td>
                        <td><?php echo $data['nama_member']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($data['tgl'])); ?></td>
                        <td><span class="badge bg-secondary"><?php echo ucfirst($data['status']); ?></span></td>
                        <td><span class="badge <?php echo $data['dibayar'] == 'dibayar' ? 'bg-success' : 'bg-danger'; ?>"><?php echo $data['dibayar'] == 'dibayar' ? 'Sudah Dibayar' : 'Belum Dibayar'; ?></span></td>
                        <td>Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-end fw-bold py-3" style="font-size: 15px;">Total Keseluruhan</td>
                        <td class="fw-bold py-3 text-dark" style="font-size: 15px;">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
