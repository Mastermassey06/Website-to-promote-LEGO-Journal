<?php
function render_home_body() {
    return <<<EOT

            <main>
            

        <!-- Screenshots and download section -->
        <section class="cloud-section">
            <div class="cloud-feature-row">
            <figure class="cloud-img">
                <img src="../images/main_page.png" alt="Main Page">
            </figure>
            <figure class="cloud-img">
                <img src="../images/journal_page.png" alt="Journal Page">
            </figure>
            <figure class="cloud-img">
                <img src="../images/settings_page.png" alt="Settings Page">
            </figure>

            <div class="download-btn-wrapper">
                <a href="https://w23012928.nuwebspace.co.uk/assignmentmobile/assignment/" target="_blank">
                <button class="download-btn">Download</button>
                </a>
            </div>
            </div>
        </section>

        <div class="spacer"></div><div class="spacer"></div>

        <!-- App overview section -->
        <section class="middle">
            <figure class="left-image">
            <img src="../images/little_brick_emporium.png" alt="The journal app screenshot">
            </figure>

            <article class="right-content">
            <div class="text-container">
                <h1>Make Journaling GREAT</h1>
                <p>Our journaling app is designed for every LEGO® enthusiast — from young builders to seasoned collectors.</p>
                <p>With each entry, you can track your progress, share your thoughts, and create a personal diary of your LEGO® adventures.</p>
                <p>Simple, colorful, and easy to use, our app is made for everyone — because building memories should be as fun as building bricks.</p>
                <p>1. Navigate to the home page. This is where you can journal your LEGO® builds. Type in the set you want to add!</p>
                <p>2. You can view your journal entries, update and delete them.</p>
                <p>3. The settings page allows you to change your background, colour mode, adult mode and reset to default settings.</p>
                <h2>Start your next set. Record your story. Grow your collection.</h2>
            </div>
            </article>
        </section>

        <div class="spacer"></div><div class="spacer"></div>

        <!-- Step-by-step intro cards -->
        <section class="card-container">
            <article class="card">
            <img src="../images/downloadiconready-removebg-preview.png" alt="A download icon">
            <div class="card-content">
                <h3>Step 1: Download</h3>
                <p>Get started by downloading our LEGO® Journal App. It's quick, free, and ready to help you capture every brick of your journey!</p>
            </div>
            </article>

            <article class="card">
            <img src="../images/jounraliconready-removebg-preview.png" alt="A journal icon">
            <div class="card-content">
                <h3>Step 2: Journal</h3>
                <p>Record your thoughts, building progress, and favorite moments as you work through each LEGO® set. Your personal LEGO story starts here!</p>
            </div>
            </article>

            <article class="card">
            <img src="../images/shariconready-removebg-preview.png" alt="A share icon">
            <div class="card-content">
                <h3>Step 3: Share</h3>
                <p>Finished a set? Share your journal entries with friends, family, or the LEGO community and inspire others with your creations!</p>
                <div class="spacer"></div>
            </div>
            </article>
        </section>

        <!-- Feature section -->
        <section class="cloud-section">
            <div class="features-section">
            <h2>Features</h2>
            <div class="spacer"></div>

            <div class="containerforimages">
                <article class="image-option">
                <h3>Change the background of your app</h3>
                <img src="../images/select_background.png" alt="Change Background">
                </article>
                <article class="image-option">
                <h3>Change colour mode</h3>
                <img src="../images/select_colour.png" alt="Colour Mode">
                </article>
                <article class="image-option">
                <h3>Change to adult mode</h3>
                <img src="../images/select_adultmode.png" alt="Adult Mode">
                </article>
            </div>
            </div>
        </section>

        <!-- Search section -->
        <section class="containers">
            <h1>LEGO sets available on our application:</h1>
            <input type="text" id="searchInput" placeholder="Enter LEGO set name...">
            <button onclick="searchSet()">Search</button>
            <div id="results"></div>
        </section>

        </main>

     
 
EOT;
}
?>
