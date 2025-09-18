<head><?php
require '../header.php';
require 'connect.php';?>
<style>
    /* ここにCSSを書く */
    .th0, .th1, .td0, .td1, .td2 {
      display: inline-block;  /* 横並びにする */
      margin-right: 10px;     /* 余白 */
      vertical-align: middle; /* 高さをそろえる */
    }

    form {
      margin-bottom: 5px;     /* 行間を空ける */
    }
    </style>
    </head>
<body>
<div class="th0">商品番号</div> <div class="th1">商品名</div> <div class="th1">価格</div>
<?php
// $pdo=new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');
	$sql = "SELECT * FROM product";
	foreach ($pdo->query($sql) as $row) {
?>
	<form action="update-output.php" method="post">
		<input type="hidden" name="id" value="<?=$row['id']?>">
		<div class="td0"> <?=$row['id']?> </div>

		<div class="td1">
			<input type="text" name="name" value="<?=$row['name']?>" >
		</div>

		<div class="td1">
			<input type="text" name="price" value="<?=$row['price']?>" >
		</div>

		<div class="td2"><input type="submit" value="更新"></div>
	</form>
  
<?php }
require '../footer.php' ;?>
</body>