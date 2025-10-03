<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/websiteassignmentv2/css/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Little Brick Emporium</title>
</head>
<body>
    
    <?php 
        include "../includes/headernav.php"; 
        include "../includes/homebody.php";
        include "../includes/footer.php";   //including all the components needed for the webpage

        echo render_header(); 
        echo render_home_body();
        echo render_footer();
      ?>

   
   
   

   
    
    
    <script src="../javascript/search.js"></script>
</body>

