<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

if (isset($_POST['submit_form'])){
    $size=$_POST['name'];
    $font=$_POST['email'];
    $fontcolor=$_POST['phone'];
    $backgroundcolor=$_POST['theme'];
    $allignment=$_POST['department_id'];

    header("Location: ");

    exit;

    setcookie("site_preferences_size",$size, time()+3600);
    setcookie("site_preferences_font",$font, time()+3600);
    setcookie("site_preferences_fontcolor",$fontcolor, time()+3600);
    setcookie("site_preferences_bacgroundcolor",$backgroundcolor, time()+3600);
    setcookie("site_preferences_allignment",$allignment, time()+3600);
}
?>
<h2>Enter application</h2>
<form method="POST">
<input type="text" name="size" placeholder="Imya" require>
<input type="text" name="font" placeholder="Imya" require>
<input type="text" name="fontcolor">
<input type="text" name="backgroundcolor">
<input type="text" name="allignment">
<button type="submit" name="submit_form">Submit</button>
</form>
<br>
<? echo "font: " . $font; 
?>
</body>
</html>