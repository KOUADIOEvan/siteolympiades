<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"/>
    <title>Site Olympiades</title>
    <link rel="stylesheet" href="css/style.css" type="text/css"/>
</head>
<body>


<!--Entête-->

    <header id="menu">
        <?php
        include "include/menu.php";
        ?>
    
    </header>

<!--CONTENEUR CENTRAL-->

    <div id="container">
        <?php
            if(isset($_GET['page'])){
                include "include/".$_GET['page'].".php";
            }
            else {
                include "include/accueil.php";
            }
        ?>
    
    </div>

<!--PIED DE PAGE--> 
    <footer id="pied">
        <?php
        include "include/pied.php";
        ?>
    </div>


</body>



</html>