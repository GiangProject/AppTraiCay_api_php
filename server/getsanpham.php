<?php
include "connect.php";

$page  = $_GET['page'];
//$idsp = 1;
$idsp  = $_POST['id_loaisanpham'];
$space = 8;
$limit = ($page - 1) * $space;

$mangsanpham = array();

$query = "SELECT * FROM sanpham WHERE id_loaisanpham = $idsp LIMIT $limit, $space";
$data = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($data)) {
    array_push($mangsanpham, new Sanpham(
        $row['id_sanpham'],
        $row['tensanpham'],
        $row['giasanpham'],
        $row['hinhanhsanpham'],
        $row['motasanpham'],
        $row['id_loaisanpham']
    ));
}

echo json_encode($mangsanpham);

class Sanpham {
    public $id;
    public $tensp;
    public $giasp;
    public $hinhanhsp;
    public $motasp;
    public $idsanpham;

    function __construct($id, $tensp, $giasp, $hinhanhsp, $motasp, $idsanpham) {
        $this->id = $id;
        $this->tensp = $tensp;
        $this->giasp = $giasp;
        $this->hinhanhsp = $hinhanhsp;
        $this->motasp = $motasp;
        $this->idsanpham = $idsanpham;
    }
}
?>
