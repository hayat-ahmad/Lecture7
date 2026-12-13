<?php
namespace School;
class Teacher{
    public function teacher(){
        return "school teacher class";
    }
}
namespace SchoolStudent;
class Teacher{
    
    public function teacher()
    {
        return "school studetn class";
    }
         
    }


$teacher1=new \School\Teacher();
echo $teacher1->teacher();
?>



<!DOCTYPE html>
<html>
    <body>
        
    </body>
</html>