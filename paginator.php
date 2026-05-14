<?php
$info=array (
      array("Priyanka",23,7779996756,"JH","CSA"),
      array("Priya",21,524156432541,"BR","CSA"),
      array("Priyu",22,456213875697,"GJ","IM"),
      array("Prisha",25, 564789464,"Mh","IM"),
      array("Ravi",26,2546843689,"Dhanbad","DMM"),
      array("Riya",27,1245679535,"Kumardubhi","DMM"),
      array("Prisha",12,777996756,"Kanpur","RODA"),
      array("Pritha",22,8210181223,"Patna","RODA"),
      array("Preeti", 25, 9798074879,"Dhanbad","WELDER"),
      array("Pankaj", 26,9638527410, "Jhakhand","WELDER"),
      array("Tulsi",24, 7879064521, "Jamshedpur","WELDER"),
      array("Anisha", 26, 7418529631,"Maango","MRAC"),
      array("Richa", 24, 8529634562,"Bihar","MRAC"),
      array("Anjali", 26, 9517534562,"Sitamarhi","MACHINIST"),
      array("Kajal", 21,7894561230,"Godda","MACHINIST"),
      array("Dhananjay", 25,9333222440,"Rajmahal","SHEET METAL"),
      array("Aman", 22, 7419638520, "Jehanabad","SHEET METAL"),
      array("Jyoti", 27, 9637418520, "Bihar","AVTS"),
      array("Gungun", 26, 7894561230, "Gaya","RODA"),
      array("Ritwik", 56, 654987130, "Nalanda","RODA"));
      
      $records=isset($_GET ['records'])? $_GET['records']:1;
      $ppage=5;
      $tp=ceil(count($info)/$ppage);
      $p=($records-1)*$ppage;
      $idk=array_slice($info, $p, $ppage);
      ?>
      <table border="14">
            <tr>
            <th>NAME</th>
            <th>AGE</th>
            <th>MOBILENO</th>
            <th>ADDRESS</th>
            <th>TRADE</th>
</tr>
<?php
foreach ($idk as $m):
?>

<tr align="middle">
<td> <?php echo $m[0] ?> </td>
<td> <?php echo $m[1] ?> </td>
<td> <?php echo $m[2] ?> </td>
<td> <?php echo $m[3] ?> </td>
<td> <?php echo $m[4] ?> </td>
</tr>
<?php 
endforeach;
?>
</table>
<center>
      <div>
      <?php
      for ($i=1; $i<=$tp; $i++):
      ?>
      <?php
       if ($i== $records): 
            ?>
            <strong>
            <?php
            echo $i;
            ?>
            </strong>
            <?php
            else :
            ?>
            <a href="?records=<?php echo $i?>">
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


            

   
