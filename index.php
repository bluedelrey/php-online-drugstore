


<?php
include("includes/header.php");
?>
<?php
$connect=mysqli_connect("localhost", "root", "", "shop_db");
if (mysqli_connect_errno())
{
	exit("خطایی با شرح زیر رخ داده است :".mysqli_connect_error());
}
$query="SELECT * FROM products";
$result=mysqli_query($connect,$query);

?>

<table style="width:100%; border=1px; background: linear-gradient(0deg, rgba(0, 47, 255, 0.8),rgba(73, 106, 255, 0.8) ),url(images/products/6.jpg);  background-size: cover;   background-position: center; display: flex;  justify-content: center;  align-items: center;  "> 
<tr>
<?php
$counter=0;
while($row=mysqli_fetch_array($result))
{
	$counter++;
?>

<td style="border-style:dotted dashed; vertical-align:top; width:33%">
<h4 style="color:brown"><?php echo($row['pro_name']) ?> </h4>
<a href="product_detail.php?id= <?php echo($row['pro_code']) ?> ">
<img src="images/products/<?php echo($row['pro_image'])?>" width="250px" height="150px" />
</a>

<br>
قیمت : <?php echo($row['pro_price']) ?> &nbsp; ریال

<br>
تعداد موجودی : <span style="color:red"> <?php echo($row['pro_qty']) ?> </span>

<br>
توضیحات :<b> <span style="color:white"> <?php echo(substr($row['pro_detail'],0,120)); ?><span>...</span> </span></b>

<br><br>

<b><a href="product_detail.php?id= <?php echo($row['pro_code']) ?> " style="text-decoration:none; color:#4B0082">توضیحات تکمیلی و خرید</a></b>
</td>

<?php
if ($counter % 3 ==0)
	echo("</tr><tr>");
}

if ($counter % 3 !=0)
	echo("</tr>");
?>

</table>



<?php
include("includes/footer.php");
?>