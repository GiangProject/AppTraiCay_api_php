<?php
include "connect.php";

$query = "SELECT * FROM sanpham ORDER BY id_sanpham DESC LIMIT 6";
$data = mysqli_query($conn, $query);

// if (!$data) {
//     die("Lỗi truy vấn: " . mysqli_error($conn));
// }

$mangspmoinhat = array();

class Sanphammoinhat {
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

while ($row = mysqli_fetch_assoc($data)) {
    array_push($mangspmoinhat, new Sanphammoinhat(
        $row['id_sanpham'],
        $row['tensanpham'],
        $row['giasanpham'],
        $row['hinhanhsanpham'],
        $row['motasanpham'],
        $row['id_loaisanpham']
    ));
}

echo json_encode($mangspmoinhat);
?>