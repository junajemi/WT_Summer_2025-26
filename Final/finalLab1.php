<!DOCTYPE html>
<html>
    <head>
        <title> PHP Validation</title>
    </head>
<body>
    This is the PHP validation part
</body>
<?php
$name="";
$age="";
$course="";
$nameerr="";
$ageerro="";
if ($_SERVER["REQUEST_METHOD"]=="POST")
    {
        if(empty($_POST["name"]))
            {
                $nameerr="Please fill the form";
            }
        else
            {
                 $name=$_POST["name"];    
            }
 
if(empty($_POST["age"]))
            {
                $ageerro="Please fill the form";
            }
        else
            {
                 $age=$_POST["age"];    
            }
 
    }

    if(empty($_POST["course"]))
            {
                $courseerro="Please fill the form";
            }
        else
            {
                 $age=$_POST["course"];    
            }
 
    
 
?>
 
 
<form method="post" action="">
   
 
    Name:
    <input type="text" name="name" value=" <?php echo $name?>">
    <?php echo $nameerr ?>
    <br><br>
 
    Age:
    <input type="text" name="age" value="<?php echo $age?>">
    <?php echo $ageerro ?>
    <br><br>

    Course:
    <input type="text" name="course" value="<?php echo $course?>">
    <?php echo $courseerro ?>
    <br><br>
    
    <input type="submit" name="submit" value="Submit">
 
</form>
 
<?php
if ($_SERVER["REQUEST_METHOD"]=="POST" && empty($nameerr) && empty($ageerro))
    {
echo"The input is <br>";
echo "The name :  $name <br>";
echo "The age is : $age <br>";
echo "The course is : $course <br>";

 
    }
 
?>
 
</html>
 
 
see less
Reply
has context menu
Post in channel