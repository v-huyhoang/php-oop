<?php

class Car
{
    public $color;
    public $brand;

    public function info($color, $brand)
    {
        $this->color = $color;
        $this->brand = $brand;
        $this->run();
    }

    public function run()
    {
        echo "Hãng xe $this->brand, màu sắc $this->color";
    }
}

$car1 = new Car();
$car1->info('Đỏ', 'Toyota');
