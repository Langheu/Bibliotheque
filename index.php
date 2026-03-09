<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque en ligne</title>
    <link rel="stylesheet" href="styles.css">
    <style type="text/css">
	nav
	{
		float: right;
		word-spacing: 30px;
		padding: 20px;
	}
	nav li 
	{
		display: inline-block;
		line-height: 80px;
	}
    .logo img{
        width: 90px;
        height: 100px;
    }
   h2  {
        color: white;
        text-align: center;
        padding-top: 62px;
        font-size: 25px;
    }
    .foot{
     color: white;
        text-align: center;   
        font-size: 19px;
    }
</style>
</head>
<body>
<div class="wrapper">
		<header>
		<div class="logo">
			<img src="images/logo.jpg" alt="logo">
			<h1 style="color: white;">SYSTÈME DE GESTION DE BIBLIOTHÈQUE EN LIGNE</h1>
		</div>
        <?php

        if(isset($_SESSION["login_user"]))
            { ?>
                	<nav>
				<ul>
					<li><a href="index.php">ACCUEIL</a></li>
					<li><a href="books.php">LIVRES</a></li>
					<li><a href="feedback.php">SUGGESTIONS</a></li>
					<li><a href="logout.php">DÉCONNEXION</a></li>
				</ul>
			</nav>
            <?php
            }else
            {
                ?>

            <nav>
				<ul>
					<li><a href="index.php">ACCUEIL</a></li>
					<li><a href="books.php">LIVRES</a></li>
					<li><a href="login.php">CONNEXION</a></li>
					<li><a href="registration.php">INSCRIPTION</a></li>
					<li><a href="feedback.php">SUGGESTIONS</a></li>
				</ul>
			</nav>
                <?php

                
            }

        ?>

			
		</header>

            <section>
                <div class="sec_img">   
                <br><br><br>
                    <div class="box">
                            <h2>Bienvenue à la bibliothèque <br><br>
                                 Ouvre à : 7h :00  
                                 <br><br> Ferme à : 17:00 <br><br>
                           </h2>
                 </div>
                </div>
            </section>
       	<?php  

		include "footer.php";
	?>
    </div>
</body>
</html>