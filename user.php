<?php

class User
{
    public $name = 'Hoàng';
    public function __construct($ten)
    {
        $this->name = $ten;
    }

    public function show()
    {
        echo 'Tên người dùng: ' . $this->name;
    }
}

// $user = new User('Nguyễn Văn A');
// $user->show();


class File
{
    private $filename;

    public function __construct($filename)
    {
        $this->filename = $filename;
        echo "File '$this->filename' đã được tạo.<br>";
    }

    public function read()
    {
        echo 'Đã đọc file ' . $this->filename . '<br>';
    }

    public function __destruct()
    {
        echo 'File ' . $this->filename . ' đã được đóng.<br>';
    }
}

// $file = new File('document.txt');
// $file->read();


class HocSinh
{
    public static $soLuong = 5;

    public function __construct()
    {
        self::$soLuong++;
        // echo 'Học sinh mới được tạo. Tổng số học sinh: ' . self::$soLuong . '<br>';
        echo '<br>';
        self::check();
    }

    public static function check()
    {
        echo 'So luong hien tai la: ' . self::$soLuong;
    }
}

$hocsinh = new HocSinh();
$hocsinh2 = new HocSinh();
$hocsinh3 = new HocSinh();

echo 'Số lượng học sinh: ' . HocSinh::$soLuong;
