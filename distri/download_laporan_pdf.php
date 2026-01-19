<?php
// Panggil library FPDF dan file koneksi database
require('lib/fpdf186/fpdf.php');
include 'config/database.php';


// Keamanan: Pastikan hanya user yang berhak yang bisa download
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Sales Manager') {
    die("Akses ditolak.");
}

// Ambil data yang sama persis seperti di halaman laporan
// ... (Salin seluruh blok kode PHP untuk query data dari sm_sales_reports.php ke sini) ...
$filter_distributor_id = $_GET['distributor_id'] ?? '';
$filter_start_date = $_GET['start_date'] ?? '';
$filter_end_date = $_GET['end_date'] ?? '';

$sql = "SELECT s.Sales_ID, s.Sales_Date, u.Name AS DistributorName, p.Name AS ProductName, s.Quantity, (s.Quantity * p.Price) AS Revenue FROM SalesData_Table s JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID JOIN Users_Table u ON d.User_ID = u.User_ID JOIN Product_Table p ON s.Product_ID = p.Product_ID WHERE 1=1";
$params = []; $types = "";
if (!empty($filter_distributor_id)) { $sql .= " AND s.Distributor_ID = ?"; $params[] = $filter_distributor_id; $types .= "i"; }
if (!empty($filter_start_date)) { $sql .= " AND s.Sales_Date >= ?"; $params[] = $filter_start_date; $types .= "s"; }
if (!empty($filter_end_date)) { $sql .= " AND s.Sales_Date <= ?"; $params[] = $filter_end_date; $types .= "s"; }
$sql .= " ORDER BY s.Sales_Date DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();
$sales_reports = [];
while($row = $result->fetch_assoc()) { $sales_reports[] = $row; }
$stmt->close();


// Mulai membuat PDF
class PDF extends FPDF {
    // Header halaman
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Laporan Penjualan Rinci',0,1,'C');
        $this->SetFont('Arial','',10);
        $this->Cell(0,7,'Periode: ' . ($_GET['start_date'] ?? 'Semua') . ' - ' . ($_GET['end_date'] ?? 'Semua'),0,1,'C');
        $this->Ln(5);

        // Header Tabel
        $this->SetFont('Arial','B',9);
        $this->SetFillColor(230,230,230);
        $this->Cell(25,10,'ID Transaksi',1,0,'C',true);
        $this->Cell(25,10,'Tanggal',1,0,'C',true);
        $this->Cell(50,10,'Distributor',1,0,'C',true);
        $this->Cell(60,10,'Produk',1,0,'C',true);
        $this->Cell(20,10,'Jumlah',1,0,'C',true);
        $this->Cell(35,10,'Pendapatan (Rp)',1,1,'C',true);
    }

    // Footer halaman
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF('L','mm','A4'); // L = Landscape
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',9);

// Isi tabel dengan data
foreach ($sales_reports as $report) {
    $pdf->Cell(25,8, "TRX-".str_pad($report['Sales_ID'], 4, '0', STR_PAD_LEFT), 1);
    $pdf->Cell(25,8, date("d M Y", strtotime($report['Sales_Date'])), 1);
    $pdf->Cell(50,8, $report['DistributorName'], 1);
    $pdf->Cell(60,8, $report['ProductName'], 1);
    $pdf->Cell(20,8, $report['Quantity'], 1,0,'C');
    $pdf->Cell(35,8, number_format($report['Revenue'], 0, ',', '.'), 1,1,'R');
}

// 'D' berarti download, 'I' berarti tampilkan di browser
$pdf->Output('D', 'Laporan-Penjualan-'.date('Ymd').'.pdf');
?>