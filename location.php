<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>پروژه(ثنا احمدی)</title>
    <style type="text/css">
      #map-canvas{
        width: 700px;
        height: 500px;
        margin: 0 auto;
      }
	  
	  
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
    </style>
    <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?v=3.exp&sensor=false"></script>
    <script type="text/javascript">
       function initialize() {
         var myLatlng = new google.maps.LatLng(35.754113, 51.467865);
         var mapOptions = {
           zoom: 15,
           center: myLatlng,
           mapTypeId: google.maps.MapTypeId.ROADMAP
         }
          
         var map = new google.maps.Map(document.getElementById('map-canvas'), mapOptions);
          
         var contentString = '<div style="direction: rtl; text-align: right;font-family: Tahoma;">' +
                                     '<h4>خیابان شهید افشاری , میدان بنی هاشم</h4>' +
                                      '<h5>محصولات دارویی و گیایی احمدی</h5>' +
                                      '</div>';
          
         var infowindow = new google.maps.InfoWindow({
           content: contentString
         });
          
         var marker = new google.maps.Marker({
           position: myLatlng,
           map: map,
           title: 'banihashem'
         });
          
         infowindow.open(map, marker);
         google.maps.event.addListener(marker, 'click', function() {
           infowindow.open(map, marker);
         });
       }
	
    </script>
</head>

<body onload="initialize()" bgcolor="black"></br>	<p style="text-align:center;"><b><svg><text x="0%" y="50%">فروشگاه محصولات دارویی</text></svg></b></p>
    <div id="map-canvas"></div></br></br></br></br></br>
	 <ul class="menu_1">

        <li><a href="call.php"><b>تماس با ما</b></a></li>
        <li><a href="location.php"><b>محل دقیق</b></a></li>
        <li><a href="index.php"><b>صفحه اصلی</b></a></li>
        <li><a href="#"><b>منوی چهارم</b></a></li>
        <li><a href="#"><b>منوی پنجم</b></a></li>
		 <li><a href="#"><b>منوی ششم</b></a></li>
</ul
     <table style="width: 100%; height:50%"  border="1">
                <tr style="text-align:center">
	          </br></br></br><td><img src="images/products/a.jpg" style="height:200px;"/>*******<img src="images/products/b.jpg" style="height:200px;"/>*******<img src="images/products/c.jpg" style="height:200px;"/>*******<img src="images/products/d.jpg" style="height:200px;"/>*******<img src="images/products/e.jpg" style="height:200px;"/>*******<img src="images/products/f.jpg" style="height:200px;"/></td>
                </tr>
            </table>
								
					</td>
                </tr>
            </table>
            <table style="width: 100%;"  border="1"  >
                <tr>
                	<td style="color:white; text-align:center;"><b>کلیه حقوق این وبسایت متعلق به داروخانه آنلاین احمدی میباشد؛انتشار مطالب تنها با ذکر منبع مجاز است</b></br></br></td>
                </tr>
            </table>

        </td>
    </tr>
</table>

</body>
</html>
					
					
