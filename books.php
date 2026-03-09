<?php 
include "connexion.php";
include "navbar.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Document</title>
    <style type="text/css">
        .srch{
            padding-left: 900px;
        }
      body {
  font-family: "Lato", sans-serif;
  transition: background-color .5s;
}

.sidenav {
  height: 100%;
  margin-top: 50px;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #222;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
}

.sidenav a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}
.img-circle{
  margin-left: 60px;
}

#main {
  transition: margin-left .5s;
  padding: 16px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}
.h:hover
{
  color: white;
  width: 300px;
  height: 50px;
  background-color: steelblue;
}

        
        table tr {
            transition: all 0.3s ease-in-out;
        }
        table tr:hover {
            background-color: #e3f2fd; 
            transform: scale(1.01); 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
            z-index: 10;
            position: relative;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                         <div style="color: white; margin-left: 40px; font-size: 20px;">

                            <?php
                            if(isset($_SESSION["login_user"]))
                            {
                             echo "<img class='img-circle profile_img' height=110 width=110 src='images/". $_SESSION['image'] ."'>" ;
                             echo "<br>";
                             echo " Bienvenue ".$_SESSION["login_user"] ;
                            }
                             ?>
                        </div> <br><br>
                        
                        <div class="h"> <a href="books.php"> Livres</a></div>
                        <div class="h"> <a href="request.php">Demandes de livres</a></div>
                      
                        <div class="h"> <a href="expired.php">Retards</a></div>
                       
                        
</div>

<div id="main">
 
  <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776; open</span>


<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "300px";
  document.getElementById("main").style.marginLeft = "300px";
  document.body.style.backgroundColor = "rgba(0, 0, 0, 0.4)";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";
  document.body.style.backgroundColor = "white";
}
</script>

        <div class="srch">
        <form class="navbar-form" action="" method="post" name="form1">

        
            <input class="form-control" type="text" name="search" placeholder="Rechercher un livre.. " required="">
            <button style="background-color: dodgerblue" type="submit" name="submit" class="btn btn-default">
            <span class="glyphicon glyphicon-search"></span>
            </button>
        

        </form>

        </div>

         <div class="srch">
        <form class="navbar-form" action="" method="post" name="form1">

        
            <input class="form-control" type="text" name="id" placeholder="Rechercher l'ID du livre.. " required="">
            <button style="background-color: dodgerblue" type="submit" name="submit1" class="btn btn-default">
             Demande 
            </button>
        

        </form>

        </div>


    <h2>Liste des livres </h2>
    <?php
    if(isset($_POST["submit"])) {
       
        $sql = "SELECT * FROM livres WHERE titre LIKE ?";
        $stmt = mysqli_prepare($db, $sql);
        $searchTerm = "%" . $_POST['search'] . "%";
        mysqli_stmt_bind_param($stmt, "s", $searchTerm);
        mysqli_stmt_execute($stmt);
        $q = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($q)==0) 
            {  echo" Aucun livre trouvé. Recherchez à nouveau. ";
    } else {
          echo "<table class='table table-bordered table-hover' > ";
    echo"<tr style='background-color: dodgerblue;'> ";
    echo "<th>" ;   echo"ID";    echo"</th>";
    echo "<th>";  echo "Titre"; echo "</th>";
    echo "<th>";  echo "Auteur"; echo "</th>";
    echo "<th>";  echo "Description"; echo "</th>";
    echo "<th>";  echo "Maison d'édition"; echo "</th>";
    echo "<th>";  echo "Nombre d'exemplaires"; echo "</th>";
    echo "<th>";  echo "Image"; echo "</th>";
    echo "</tr>";
    while ($row=mysqli_fetch_assoc($q))
    {
        echo "<tr>";
        
        echo "<td>";  echo htmlspecialchars($row['id']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['titre']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['auteur']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['description']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['maison_edition']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['nombre_exemplair']);  echo "</td>";
        echo "<td>"; echo "<img src='images/".$row['image_url']."' height='100' width='100'>"; echo "</td>";

        echo "</tr>";
    }
     echo "</table>";
    
    }
    }   
        else{
                $res=mysqli_query($db,"SELECT * FROM `livres` ORDER BY `livres`.`titre` ASC ;");

    echo "<table class='table table-bordered table-hover' > ";
    echo"<tr style='background-color: dodgerblue;'> ";
    echo "<th>" ;   echo"ID";    echo"</th>";
    echo "<th>";  echo "Titre"; echo "</th>";
    echo "<th>";  echo "Auteur"; echo "</th>";
    echo "<th>";  echo "Description"; echo "</th>";
    echo "<th>";  echo "Maison d'édition"; echo "</th>";
    echo "<th>";  echo "Nombre d'exemplaires"; echo "</th>";
    echo "<th>";  echo "Image"; echo "</th>";
    echo "</tr>";
    while ($row=mysqli_fetch_array($res))
    {
        echo "<tr>";
        echo "<td>";  echo htmlspecialchars($row['id']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['titre']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['auteur']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['description']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['maison_edition']);  echo "</td>";
        echo "<td>";  echo htmlspecialchars($row['nombre_exemplair']);  echo "</td>";
        echo "<td>"; echo "<img src='images/".$row['image_url']."' height='100' width='100'>"; echo "</td>";

        echo "</tr>";
    }
     echo "</table>";
        }
        if(isset($_POST["submit1"]))
            {
                if(isset($_SESSION["login_user"]))
                    {
                        try {
                            $sql = "INSERT INTO demande_livre VALUES (?, ?, '', '', '')";
                            $stmt = mysqli_prepare($db, $sql);
                            mysqli_stmt_bind_param($stmt, "ss", $_POST['id'], $_SESSION['login_user']);
                            mysqli_stmt_execute($stmt);
                            ?>
                            <script type="text/javascript">
                              window.location="request.php"
                            </script>
                            <?php
                        } catch (mysqli_sql_exception $e) {
                            if ($e->getCode() == 1062) { // Code erreur pour Duplicate entry
                                ?>
                                <script type="text/javascript">
                                    alert("Ce livre a déjà été demandé.");
                                </script>
                                <?php
                            } else {
                                throw $e; // Relancer les autres erreurs
                            }
                        }
                    }
                    else
                    {
                        ?>
                        <script type="text/javascript">
                            alert("Connectez-vous d'abord.");
                        </script>
                        <?php


                    }

        }


    ?>
</body>
</html>