<?php
include ("includes/header.php"); 

if (isset($_SESSION["state_login"]) && $_SESSION["state_login"] === true) {
?>
<script type="text/javascript">
<!--
location.replace("index.php");
-->
</script>
<?php
   } 
?>
   <br />
   <form name="login" action="action_login.php"  method="POST" style=" background: linear-gradient(0deg, rgba(0, 47, 255, 0.8),rgba(73, 106, 255, 0.8) ),url(images/products/3.jpg);  height: 100vh;  background-size: cover;   background-position: center; display: flex;  justify-content: center;  align-items: center;  ">
     <table style="width: 50%;" border="0"  style="margin-left: auto;margin-right: auto;"  >
     
      <tr>
         <td><span style="color:white; font-size:20px;"><b>نام كاربري</b> </span></td>
         <td><input type="text" style="text-align: left;  height:30px;border-radius: 30px;border: 0;   margin-bottom: 10px;  width: 100%;  padding: 0px 20px;  box-sizing: border-box; " id="username" name="username"  /></td>
      </tr>
     
      <tr>
         <td><span style="color:white; font-size:20px;"><b>كلمه عبور </b></span></td>
         <td><input type="password" style="text-align: left; height:30px;border-radius: 30px;border: 0;   margin-bottom: 10px;  width: 100%;  padding: 0px 20px;  box-sizing: border-box; " id="password" name="password"  /></td>
      </tr>
     
       <tr>
         <td><br /><br /></td>
         <td><input type="submit" value="ورود" style="border-radius:30px; height:30px; background-color: rgb(29, 29, 61);  border: 0;   color: white; margin-top: 10px;    width: 100%;  "/>&nbsp;&nbsp;&nbsp;<input type="reset" value="جديد" style="border-radius:30px; height:30px; background-color: rgb(29, 29, 61);  border: 0;   color: white; margin-top: 10px;    width: 100%;  " /></td>
      </tr>
     
    </table>
  </form>
                    
                    
<?php
include ("includes/footer.php");
?>
   
