<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagination Program</title>
</head>
<body>
    <?php
     $data=array(
        array("1","SATYAM RAJ","25","Pass","JH"),
        array("2","Priyanka Kumari","22","Pass","MH"),
        array("3","Raja Ray","23","Fail","JK"),
        array("4","Abhishek Kumar","24","Fail","BR"),
        array("5","Karan Ray","28","Pass","GJ"),
        array("6","Dolly Kumari","25","Pass","HR"),
        array("7","Kanchan Kumari","24","Fail","DK"),
        array("8","Rinky Kumari","21","Pass","GODDA"),
        array("9","Rupesh Kumar","27","Pass","BOKARO"),
        array("10","Jhantu Gorai","24","Fail","DHANBAD"),
        array("11","Mantu Gorai","22","Pass","PATNA"),
        array("12","Aman Kumar","23","Fail","HAJIPUR"),
        array("13","Rohit Kumar","25","Pass","JH"),
        array("14","Suman Kumari","25","Pass","JH"),
        array("15","Kusum Kumari","25","Pass","JH"),
        array("16","Lakshmi Kumari","25","Pass","JH"),
        array("17","Rahul Kumar","25","Pass","JH"),
 );
   $collect=isset($_GET['records'])? $_GET['records']:1;
   $ppage=10;
   $tw=ceil(count($data)/*ppage);








     
</body>
</html>