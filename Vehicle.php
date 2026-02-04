<?php

class Vehicle
{
    public $brand;

    protected function index()
    {
        echo 'Tít tít';
    }

    public function setBrand($brand)
    {
        $this->brand = $brand;
    }

    public function getBrand()
    {
        return $this->brand;
    }
}

class Car extends Vehicle
{
    public $model;

    public function index()
    {
        echo 'Bíp bíp';
    }

    public function setModel($model)
    {
        $this->model = $model;
    }

    public function getInfo()
    {
        echo 'Hãng xe: ' . $this->brand . ', Model: ' . $this->model;
    }

    public function test()
    {
        return $this->index();
    }
}

$mycar = new Car();

$mycar->setBrand('Toyota');
$mycar->setModel('Camry');
$mycar->getInfo();
echo '<br>';
$mycar->index();
