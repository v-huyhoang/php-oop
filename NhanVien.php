<?php

// abstract class NhanVien
// {

//     public function diLam()
//     {
//         echo 'Đã đi làm </br>';
//     }

//     abstract public function viecLam();
// }

// class KySu extends NhanVien
// {
//     public function viecLam()
//     {
//         echo 'Làm việc kỹ sư </br>';
//     }
// }

// class ToTruong extends NhanVien
// {
//     public function viecLam()
//     {
//         $this->diLam();
//         echo 'Đang quản lý nhân viên';
//     }
// }

// $kysu = new KySu();
// $kysu->diLam();
// $kysu->viecLam();

// $totruong = new ToTruong();
// $totruong->viecLam();

interface ThanhToan
{
    public function chuyenTien($soTien);
    public function nguoiChuyen($name);
}

class MoMo implements ThanhToan
{
    public function chuyenTien($soTien)
    {
        echo "Chuyển tiền qua MoMo: $soTien </br>";
    }

    public function nguoiChuyen($name)
    {
        echo "Người chuyển tiền qua MoMo: $name </br>";
    }
}
echo '<br>';

$people = new Momo();
$people->chuyenTien(500000);
$people->nguoiChuyen('Nguyễn Văn A');
