<?php
require '../header.php';
require 'connect.php'; ?>
<table>
<tr><th>商品番号</th><th>商品名</th><th>価格</th><th></th></tr>
<?php
// $pdo=new PDO('mysql:host=localhost;dbname=shop;charset=utf8','staff', 'password');
$sql = "select * from product";
foreach ($pdo->query($sql) as $row) {
?>	<tr>
		<td><?=$row['id']?></td>
		<td><?=$row['name']?></td>
		<td><?=$row['price']?></td>
		<td>
		<a href="delete-output.php?id=<?= $row['id']?>">削除</a>
		</td>
		</tr>
<?php }
?>
</table>
<?php require '../footer.php' ;?>