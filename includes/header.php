<?php
session_start();
?>
<html>
<head>
<meta charset="UTF-8" />
<title>پروژه</title>
</head>

<body bgcolor="gray">
<style type="text/css">
.menu_1 {
        list-style:none;
        direction:rtl;
        font:11px tahoma;
        padding:0;
        margin:10px;
        height:40px;
        border:1px #666 solid;
        background: #7d7e7d;
        background:
url(data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/Pgo8c3ZnIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgdmlld0JveD0iMCAwIDEgMSIgcHJlc2VydmVBc3BlY3RSYXRpbz0ibm9uZSI+CiAgPGxpbmVhckdyYWRpZW50IGlkPSJncmFkLXVjZ2ctZ2VuZXJhdGVkIiBncmFkaWVudFVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgeDE9IjAlIiB5MT0iMCUiIHgyPSIwJSIgeTI9IjEwMCUiPgogICAgPHN0b3Agb2Zmc2V0PSIwJSIgc3RvcC1jb2xvcj0iIzdkN2U3ZCIgc3RvcC1vcGFjaXR5PSIxIi8+CiAgICA8c3RvcCBvZmZzZXQ9IjEwMCUiIHN0b3AtY29sb3I9IiMwZTBlMGUiIHN0b3Atb3BhY2l0eT0iMSIvPgogIDwvbGluZWFyR3JhZGllbnQ+CiAgPHJlY3QgeD0iMCIgeT0iMCIgd2lkdGg9IjEiIGhlaWdodD0iMSIgZmlsbD0idXJsKCNncmFkLXVjZ2ctZ2VuZXJhdGVkKSIgLz4KPC9zdmc+);

        background: -moz-linear-gradient(top, #7d7e7d 0%, #0e0e0e 100%);
        background: -webkit-gradient(linear, left top, left bottom,
color-stop(0%,#7d7e7d), color-stop(100%,#0e0e0e));
        background: -webkit-linear-gradient(top, #7d7e7d 0%,#0e0e0e 100%);
        background: -o-linear-gradient(top, #7d7e7d 0%,#0e0e0e 100%);
        background: -ms-linear-gradient(top, #7d7e7d 0%,#0e0e0e 100%);
        background: linear-gradient(to bottom, #7d7e7d 0%,#0e0e0e 100%);
        filter: progid:DXImageTransform.Microsoft.gradient(
startColorstr='#7d7e7d', endColorstr='#0e0e0e',GradientType=0 );
        color:#FFF;
        border-radius:5px;
        -moz-border-radius:5px;
        -ms-border-radius:5px;
        -webkit-border-radius:5px;
        -o-border-radius:5px;
        -khtml-border-radius:5px;
}
.menu_1 li{
        float:right;
        border-left:1px #666 solid;
}
.menu_1 li:hover{
        background: #6b6b6b;
        background:
url(data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/Pgo8c3ZnIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgdmlld0JveD0iMCAwIDEgMSIgcHJlc2VydmVBc3BlY3RSYXRpbz0ibm9uZSI+CiAgPGxpbmVhckdyYWRpZW50IGlkPSJncmFkLXVjZ2ctZ2VuZXJhdGVkIiBncmFkaWVudFVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgeDE9IjAlIiB5MT0iMCUiIHgyPSIwJSIgeTI9IjEwMCUiPgogICAgPHN0b3Agb2Zmc2V0PSIxJSIgc3RvcC1jb2xvcj0iIzZiNmI2YiIgc3RvcC1vcGFjaXR5PSIxIi8+CiAgICA8c3RvcCBvZmZzZXQ9IjEwMCUiIHN0b3AtY29sb3I9IiMwMDAwMDAiIHN0b3Atb3BhY2l0eT0iMSIvPgogIDwvbGluZWFyR3JhZGllbnQ+CiAgPHJlY3QgeD0iMCIgeT0iMCIgd2lkdGg9IjEiIGhlaWdodD0iMSIgZmlsbD0idXJsKCNncmFkLXVjZ2ctZ2VuZXJhdGVkKSIgLz4KPC9zdmc+);

        background: -moz-linear-gradient(top, #6b6b6b 1%, #000000 100%);
        background: -webkit-gradient(linear, left top, left bottom,
color-stop(1%,#6b6b6b), color-stop(100%,#000000));
        background: -webkit-linear-gradient(top, #6b6b6b 1%,#000000 100%);
        background: -o-linear-gradient(top, #6b6b6b 1%,#000000 100%);
        background: -ms-linear-gradient(top, #6b6b6b 1%,#000000 100%);
        background: linear-gradient(to bottom, #6b6b6b 1%,#000000 100%);
        filter: progid:DXImageTransform.Microsoft.gradient(
startColorstr='#6b6b6b', endColorstr='#000000',GradientType=0 );
}
.menu_1 a{
        font:11px Tahoma;
        direction:rtl;
        color:#FFF;
        display:block;
        text-decoration:none;
        padding:12px;
}
.menu_1 a:hover{
        color:#0CF;
}
	.set_style_link:hover {
		display:block;
     text-decoration: none;
     font-weight: bold; 
	 	background-color:black;
	border-radius:10px;
	display:block;
	color:white;
     }
	 .set_style_link{
		   font-weight: bold;
		   text-decoration: none;
		   color:white;
	 }
	 svg text{
		 stroke:white;
		 font-size:27px;
		 stroke-width:2px;
		 fill: transparent;
		 animation: fade 3s infinite alternate;
	 }
	 @keyframes fade{
		 from{stroke-dasharray: 0 70%;}
		 to {stroke-dasharray: 50% 0;
		 stroke-dashoffset: 10%;}
	 }
	div {
		width:1320px;
		height:700px;
		border-radius:20px;
		display:flex;
		overflow: auto;
		scroll-snap-type: x mandatory;
	}
	div > img {
		scroll-snap-align: start;
		min-width: 100%;
	}
		

</style>
	 <ul class="menu_1">

        <li><a href="call.php"><b>تماس با ما</b></a></li>
        <li><a href="location.php"><b>محل دقیق</b></a></li>
        <li><a href="index.php"><b>صفحه اصلی</b></a></li>
        <li><a href="#"><b>منوی چهارم</b></a></li>
        <li><a href="#"><b>منوی پنجم</b></a></li>
		 <li><a href="#"><b>منوی ششم</b></a></li>
</ul
<table dir="rtl"  style="font-family: tahoma;font-size: 13pt;width: 1024px;margin-left: auto;margin-right: auto;"   >
    <tr>
        <td>
            <table style="width: 100%; height:50%"  border="1">
                <tr style="text-align:center">
	          <td><b><svg><text x="18%" y="65%">اسنپ فود (گیاهان دارویی)</text></svg><div><img src="images/products/barg.jpg"><img src="images/products/giah.jpg"><img src="images/products/1.jpg"><img src="images/products/2.jpg"><img src="images/products/3.jpg"><img src="images/products/4.jpg"><img src="images/products/5.jpg"></div></b></td>
                </tr>
            </table>
            <table style="width: 100%;"  border="1"  >
                <tr style="text-align: center;">
                    <td><a href="index.php" class="set_style_link">صفحه اصلی</a></td>
                    <td><a href="register.php"  class="set_style_link">عضويت در سايت</a></td>
                    <?php
                        if (isset($_SESSION["state_login"]) && $_SESSION["state_login"]===true) 
                         {
                    ?>
                    <td><a href="logout.php"  class="set_style_link">خروج از سایت <?php echo(" ({$_SESSION["realname"]}) ") ?></a></td>
                    <?php
                         } // if  پایان
						 //در صورت عدم ورود کاربر پیوند ورود به سایت نمایش داده می شود
                        else
                         { 
                    ?>
                    <td><a href="login.php"  class="set_style_link">ورود به سايت</a></td>
                    <?php
                         }  //else پایان 
                    ?>
                    <td><a href="#"  class="set_style_link">درباره ما</a></td>
                    <td><a href="contact.php"  class="set_style_link">ارتباط با ما</a></td>
                    
                    <?php
					//درصورتی که کاربر وارد شده به سایت مدیر باشد لینک مدیریت محصولات و مدیریت سفارشات به انتهای منوی بالای سایت اضافه می شود
                        if (isset($_SESSION["state_login"]) && $_SESSION["state_login"]===true && $_SESSION["user_type"]=="admin") 
                         {
                    ?>
                    <td><a href="admin_products.php"  class="set_style_link">پنل مدیریت</a></td>                    
                    <td><a href="admin_manage_order.php"  class="set_style_link">مدیریت سفارشات</a></td>
                    <?php
                         } // if  پایان
                    ?>
                    
                </tr>
            </table>
       
					
					
					
					
					
					
					
					
					
					
					
					