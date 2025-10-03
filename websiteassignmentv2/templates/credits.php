<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Little Brick Emporium - Credits</title>
  <link rel="stylesheet" href="/websiteassignmentv2/css/style.css">
  
  
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="review-body">

<?php 
  include "../includes/headernav.php"; 
  include "../includes/creditsbody.php";
  include "../includes/footer.php";   //including all the components needed for the webpage

?>

<?php
  echo render_header(); 
  echo render_credits_body();
  echo render_footer(); 
?>
   

   <script src="../javascript/reviews.js?v=1.0.1"></script>

</body>
</html>
