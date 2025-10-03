<?php
function render_review_body() {
    return <<<EOT
    <div class="cloud-section2">

        <div class="review-header">
          <h1>Little Brick Emporium Reviews</h1>
          <p>See what our master builders are saying!</p>
        </div>

        <section class="featured-review-section">
          <h2>Featured 5-Star Reviews</h2>
          <div id="featured-review" class="card"></div>
        </section>

        <section class="average-rating-section">
          <h2>Average Rating: <span id="average-rating"></span> </h2>
        </section>

      <section class="all-reviews-section">
        <h2>All Reviews Grouped by Rating</h2>
        <button onclick="showGroupedReviews()" class="button-primary">View All Reviews Grouped by Rating</button>
        <div id="grouped-reviews"></div>
      </section>



EOT;
}
?>
