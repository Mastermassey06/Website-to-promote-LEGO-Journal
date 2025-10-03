<?php
function render_header() {
    return <<<EOT
<div class="hero">
    <img src="../images/feather.png" alt="Feather Background" class="feather-bg">
    <div class="nav-card">
        <img src="../images/logobrick.jpg" alt="Logo" class="logo">
        <nav class="right-nav">
          <ul>
            <li><a href="../templates/index.php">Home</a></li>
            <li><a href="../templates/review.php">Reviews</a></li>
            <li><a href="../templates/credits.php">Credits</a></li>
            
          </ul>
        </nav>
    </div>
    <div class="hero-text">
      <h1>
        <span class="top-word">LITTLE</span><br>
        <span class="bottom-word">BRICK EMPORIUM</span>
      </h1>
      <p>build your story<br>brick by brick</p>
    </div>
</div>
EOT;
}
?>
