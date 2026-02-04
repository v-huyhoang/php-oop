<?php

class Person
{
    public function introduce()
    {
        echo "Đây là class person";
    }
}

class Student extends Person
{
    public function introduce()
    {
        parent::introduce();
        echo '<br>';
        echo "Đây là class student";
    }
}

$student = new Student();
$student->introduce();
