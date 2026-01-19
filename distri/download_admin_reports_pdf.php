<?php
require('lib/fpdf186/fpdf.php');
include 'config/database.php';


// Keamanan: Pastikan hanya Admin yang bisa mengakses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    die("Akses ditolak.");
}

// --- Ambil data laporan sesuai filter ---
// Kode ini sama persis dengan yang ada di admin_all_reports.php
$filter_start_date = $_GET['start_date'] ?? '';
$filter_end_date = $_GET['end_date'] ?? '';
$filter_status = $_GET['status'] ?? '';

$sql = "SELECT 
            CONCAT('REP-', d.Distributor_ID, '-', DATE_FORMAT(s.Sales_Date, '%Y%m%d')) as ReportID,
            u.Name AS DistributorName,
            s.Sales_Date,
            s.Status,
            SUM(p.Price * s.Quantity) as TotalSales
        FROM SalesData_Table s
        JOIN Distributor_Table d ON s.Distributor_ID = d.Distributor_ID
        JOIN Users_Table u ON d.User_ID = u.User_ID
        JOIN Product_Table p ON s.Product_ID = p.Product_ID
        WHERE 1=1";

$params = []; $types = "";
if (!empty($filter_start_date)) { $sql .= " AND s.Sales_Date >= ?"; $params[] = $filter_start_date; $types .= "s"; }
if (!empty($filter_end_date)) { $sql .= " AND s.Sales_Date <= ?"; $params[] = $filter_end_date; $types .= "s"; }
// 3. Filter status
if (!empty($filter_status)) {
    $sql .= " AND LOWER(s.Status) = ?";
    $params[] = strtolower($filter_status);
    $types .= "s";
}
$sql .= " GROUP BY s.Sales_Date, d.Distributor_ID, u.Name, s.Status ORDER BY s.Sales_Date DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();
$reports = [];
while($row = $result->fetch_assoc()) { $reports[] = $row; }
$stmt->close();


// --- Mulai membuat PDF ---
class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Laporan Penjualan Keseluruhan',0,1,'C');
        $this->Ln(5);

        $this->SetFont('Arial','B',9);
        $this->SetFillColor(230,230,230);
        $this->Cell(40,10,'ID Laporan',1,0,'C',true);
        $this->Cell(60,10,'Nama Distributor',1,0,'C',true);
        $this->Cell(30,10,'Tanggal',1,0,'C',true);
        $this->Cell(45,10,'Total Penjualan (Rp)',1,0,'C',true);
        $this->Cell(30,10,'Status',1,1,'C',true);
    }
    function Footer() {
        $this->SetY(-15); $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',9);

if (!empty($reports)) {
    foreach ($reports as $report) {
        $pdf->Cell(40,8, $report['ReportID'], 1);
        $pdf->Cell(60,8, $report['DistributorName'], 1);
        $pdf->Cell(30,8, date("d M Y", strtotime($report['Sales_Date'])), 1);
        $pdf->Cell(45,8, number_format($report['TotalSales'], 0, ',', '.'), 1, 0, 'R');
        $pdf->Cell(30,8, $report['Status'], 1, 1, 'C');
    }
} else {
    $pdf->Cell(0,10,'Tidak ada data yang cocok dengan filter yang dipilih.',1,1,'C');
}

$pdf->Output('D', 'Semua-Laporan-'.date('Ymd').'.pdf');
?>