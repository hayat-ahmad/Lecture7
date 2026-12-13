<?php

class Student
{
    public function __construct(
        public string $name,
        public string $email
    ) { echo " that is constructor";
    }

    public function introduce(): string
    {
        echo " that is constructor1";
        return $this->name . " - " . $this->email;
        
    }
}

$student = new Student("Ahmad", "ahmad@example.com");
echo $student->introduce();



?>

