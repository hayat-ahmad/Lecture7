<?php

abstract class Humans{
    abstract public function name();
    public function ability(){
        return "this ability method relate with abstract human class";
    }
}
interface eating{
    public function eating();
}
class Student extends Humans implements eating{
    public function name()
    {
        return "this name function is overriden in students class";
    }
    public function eating()
    {
        return "all human eat";
    }
}
$student=new Student();
echo $student->eating();
echo "<br>";
echo $student->name();






?>