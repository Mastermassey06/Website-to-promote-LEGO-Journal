let reviews = [];

fetch('/websiteassignmentv2/data/reviews.json')  //using fetch to recieve the JSON file data
    .then(response => response.json())
    .then(data => {
        reviews = data;
        displayRandomFiveStarReview();
        calculateAverageRating();
    });

function displayRandomFiveStarReview() {
    const fiveStarReviews = reviews.filter(review => review.stars === 5);      //filters the reviews to make sure only 5 star reviews are shown
    const randomReview = fiveStarReviews[Math.floor(Math.random() * fiveStarReviews.length)]; //randomises the review shown
    const featuredReview = document.getElementById('featured-review');
    
    //adding the elements to show the featured review
    featuredReview.innerHTML = `
        <h3>${randomReview.review_title}</h3>
        <p>${randomReview.review_content || 'No content provided.'}</p>
        <p><strong>- ${randomReview.user.name || 'Anonymous'}</strong> (${randomReview.user.location || 'Unknown'})</p>
    `;

    //fade-in animation
    featuredReview.classList.remove('fade-in');
    void featuredReview.offsetWidth; 
    featuredReview.classList.add('fade-in');
    
    //5 second timer, then new review
    setTimeout(displayRandomFiveStarReview, 5000);
}

// calculates the average rating from all reviews
function calculateAverageRating() {
    const totalStars = reviews.reduce((sum, review) => sum + review.stars, 0);
    const average = (totalStars / reviews.length).toFixed(2);
    document.getElementById('average-rating').textContent = average;
}

//adding reviews to different "dictionairies" and displaying them in groups

function showGroupedReviews() {
    const grouped = {
        5: [],
        4: [],
        3: [],
        2: [],
        1: []
    };
//loops through each review and pushes review into disctionairy if it exists
    reviews.forEach(review => {
        if (grouped[review.stars]) {
            grouped[review.stars].push(review);
        }
    });

//generating html to show on the webpage
    let output = '';
    for (let star = 5; star >= 1; star--) {
        output += `<h3>${star} Stars (${grouped[star].length} reviews)</h3>`;
        grouped[star].forEach(review => {
            output += `
                <div class="review">
                    <strong>${review.review_title}</strong> - ${review.stars} ⭐<br>
                    <em>${review.user.name || 'Anonymous'} (${review.user.location || 'Unknown'})</em><br>
                    <p>${review.review_content || 'No content provided.'}</p>
                </div>
            `;
        });
    }

    document.getElementById('grouped-reviews').innerHTML = output;
}
