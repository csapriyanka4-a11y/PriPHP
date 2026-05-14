<?php
$jk=array(
    array("EmpID"=>100,"Ename"=>"Priyanka","Salary"=>10000,"M.NO"=>7418529630),
    array("EmpID"=>101,"Ename"=>"Suman","Salary"=>15000,"M.NO"=>9637418520),
    array("EmpID"=>102,"Ename"=>"Lakhi","Salary"=>20000,"M.NO"=>8527419630),
    array("EmpID"=>103,"Ename"=>"Anjali","Salary"=>25000,"M.NO"=>7894563570),
    array("EmpID"=>104,"Ename"=>"Anshu","Salary"=>30000,"M.NO"=>9637411590),
    array("EmpID"=>105,"Ename"=>"Anisha","Salary"=>35000,"M.NO"=>9517538520),
    array("EmpID"=>106,"Ename"=>"Amrita","Salary"=>40000,"M.NO"=>7534568520),
    array("EmpID"=>107,"Ename"=>"Aahaan","Salary"=>45000,"M.NO"=>7539518520),
    array("EmpID"=>108,"Ename"=>"Anish","Salary"=>50000,"M.NO"=>789456123),
    array("EmpID"=>109,"Ename"=>"Manish","Salary"=>55000,"M.NO"=>8527419630),
    array("EmpID"=>110,"Ename"=>"Avantika","Salary"=>40000,"M.NO"=>9634560741),
    array("EmpID"=>111,"Ename"=>"Abhay","Salary"=>56000,"M.NO"=>8527419630),
    array("EmpID"=>112,"Ename"=>"Billu","Salary"=>45000,"M.NO"=>8527419630),
    array("EmpID"=>113,"Ename"=>"Bibha","Salary"=>55000,"M.NO"=> 9517418520),
    array("EmpID"=>114,"Ename"=>"Vina","Salary"=>46000,"M.NO"=>9517536540),
    array("EmpID"=>115,"Ename"=>"Nidhi","Salary"=>56000,"M.NO"=>9637418521),
    array("EmpID"=>116,"Ename"=>"Nisha","Salary"=>56000,"M.NO"=>9637418522),
    array("EmpID"=>117,"Ename"=>"Nitya","Salary"=>56000,"M.NO"=>9637418523),
    array("EmpID"=>118,"Ename"=>"Naman","Salary"=>56000,"M.NO"=>9637418524),
    array("EmpID"=>119,"Ename"=>"Jaya","Salary"=>56000,"M.NO"=>9637418523),
    array("EmpID"=>120,"Ename"=>"Tumpa","Salary"=>56000,"M.NO"=>9637418521),
);
$records=isset($_GET ["records"])?$_GET['records']:1;
$ppage=9.7;
$tp=floor(count($jk)/$ppage);
$r=($records-1)*$ppage;
$pk=array_slice($jk, $r,$ppage);
?>
<table border="6">
<tr>
<th>EmpID</th>
<th>Ename</th>
<th>Salary</th>
<th>M.no</th>
</tr>

<?php
foreach($pk as $tk):
 ?>
<tr align="middle">
<td> <?php echo $tk["EmpID"]; ?></td>
<td> <?php echo $tk["Ename"]; ?></td>
<td> <?php echo $tk["Salary"]; ?></td>
<td> <?php echo $tk["M.NO"];   ?></td>
</tr>

<?php
endforeach;
?>
</table>
<center>
<div>
      <?php
      for ($i=1; $i <= $tp; $i++):
      ?>
      <?php
       if ($i== $records):
            ?>
            <strong> // bold
            <?php
            echo $i;
            ?>
            </strong>
            <?php
            else :
            ?>
            <a href="?records=<?php echo $i?>"> // Pagelink
            <?php echo $i; ?> </a>
            <?php
            endif;
            ?>
            <?php
            endfor;
             ?>
</div>
</body>
</html>

