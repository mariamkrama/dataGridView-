<link rel="stylesheet" href="bootstrap.css">
<?php
include "CreateConnection.php";
//create connection ...
$conn=CreateConnection::CreateConnection("northwind");
// select column's names ...
$sql="SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = 'northwind'and TABLE_NAME ='customers'";
$result= $conn->query($sql);
//get column's numbers to use it in for ...
$columns=$result->num_rows;
//var_dump($columns);
?>
<div class="container mt-2">
<table class='table table-hover'>
    <tr>
<?php
//show column's names ...

  while ( $row = $result->fetch_assoc()){
    ?>
    <th><?=$row["COLUMN_NAME"];?></th> 

    <?php
  } 
 ?>
</tr>
 <?php
 // select data ...
  $sql="SELECT * FROM customers";
  $result= $conn->query($sql);
  if ($result->num_rows > 0) {
    $arr=$result->fetch_all();
   // var_dump($arr);
    for( $i=0; $i<count($arr);$i++){ 
    echo"<tr>";
    for( $j=0; $j<$columns;$j++){
        //echo $j;
      ?>
      <td><?=$arr[$i][$j]?></td> 
      <?php
    }
    echo"</tr>";
}
}


?></table></div>