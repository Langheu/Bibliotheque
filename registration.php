<?php
include "connexion.php";
 include "navbar.php";
?>
<!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Inscription</title>
 <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
   
    <link rel="stylesheet" href="styles.css">
      <style type="text/css">
    section
    {
      margin-top: -20px;
       height: 600px;
        width: 1350px;
        background-image: url("images/d.jpg");
        background-repeat: no-repeat;

    }
    .box{
  height: 400px;
	width: 450px;
	background-color: #030002;
	margin: 0px auto;
	opacity: .8;
	color: white;
	padding: 20px ;
  padding-top: 150px;
    }
    label{
      font-size: 15px;
      font-weight: 600px;
    }
   
  </style> 
</head>
<body>

    <section><br><br><br><br><br><br>
      
        <div class="box">
                  <form  name="signup" action="" method="post">
                            <b><p style="padding-left: 50px; font-size: 15px; font-weight: 700;">Inscrivez-vous sous :</p></b>
                            <br>
                            
                            <input style="margin-left: 50px; width: 18px;" type="radio" name="user" id="admin" value="admin">
                            <label for="admin" >Admin</label>
                            <input style="margin-left: 50px; width: 18px;" type="radio" name="user" id="lecteurs" value="lecteurs" checked="">
                            <label for="lecteurs" >Lecteur</label> &nbsp;&nbsp;
                            

                            <button class="btn btn-default" type="submit" name="submit1" style="color: #030002; font-weight: 700;weight: 70px height: 30px;" >Ok</button>
                  </form>

        </div>
      

    </section>

    <?php
    if(isset($_POST["submit1"])) {
       if($_POST['user']=='admin')
          {
            ?>
          <script type="text/javascript">
            window.location="admis/registration.php"
          </script>
        <?php

      }
      
      else
     { 
       ?>
          <script type="text/javascript">
            window.location="lecteurs/registration.php"
          </script>
        <?php
     }
    }


      ?>
</body>
</html>