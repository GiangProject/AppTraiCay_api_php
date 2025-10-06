<?php
include "connect.php";

//header('Content-Type: application/json');

$query = "SELECT * FROM loaisanpham";
$data = mysqli_query($conn, $query);

// if (!$data) {
//     die("Lỗi truy vấn: " . mysqli_error($conn));
// }

$mangloaisp = array();

class Loaisp {
    public $id;
    public $tenloaisp;
    public $hinhanhloaisp;

    function __construct($id, $tenloaisp, $hinhanhloaisp) {
        $this->id = $id;
        $this->tenloaisp = $tenloaisp;
        $this->hinhanhloaisp = $hinhanhloaisp;
    }
}

while ($row = mysqli_fetch_assoc($data)) {
    array_push($mangloaisp, new Loaisp(
        $row['id_loaisanpham'],
        $row['tenloaisanpham'],
        $row['hinhanhloaisanpham']
    ));
}

echo json_encode($mangloaisp);
?>
