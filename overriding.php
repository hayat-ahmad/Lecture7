<?php
class Humans{
    public function describe(){
        return "Humans";
    }
}
class Students extends Humans{
    #[Override]
    public function describe()
    {
        return parent::describe()."/Students";
    }
}
$human=new Humans();
echo $human->describe();
$student1=new Students();
echo $student1->describe();



?>