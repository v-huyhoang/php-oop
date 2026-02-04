<?php

trait ConHeo
{
    public function __construct()
    {
        echo "Oink oink Con Heo";
    }
}

trait ConLon
{
    public function __construct()
    {
        echo "Oink oink Con Lon";
    }
}

class Animal
{
    public function speak()
    {
        echo "Alo alo";
    }
}

class Dog extends Animal
{
    public function speak()
    {
        echo 'Gâu gâu';
    }
}

class Cat extends Animal
{
    use ConHeo, ConLon {
        ConHeo::__construct insteadof ConLon;
        ConLon::__construct as lonConstruct;
    }

    public function __construct()
    {

        $this->lonConstruct();
    }

    public function speak()
    {
        echo 'Meo meo';
    }
}


$cat = new Cat();
$cat->speak();
