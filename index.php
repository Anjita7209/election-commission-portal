<?php include("header.php"); ?>

<main class="home-page">
    <section class="home-hero">
        <div class="hero-slider">
            <div class="slide active" style="background-image:url('<?php echo htmlspecialchars(asset_url("home_banner", "https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=1600&q=80")); ?>');">
                <div class="slide-overlay"></div>
                <div class="slide-caption"><?php echo t("hero_1"); ?></div>
            </div>
            <div class="slide" style="background-image:url('<?php echo htmlspecialchars(asset_url("home_banner_2", "https://images.unsplash.com/photo-1464037866556-6812c9d1c72e?auto=format&fit=crop&w=1600&q=80")); ?>');">
                <div class="slide-overlay"></div>
                <div class="slide-caption"><?php echo t("hero_2"); ?></div>
            </div>
            <div class="slide" style="background-image:url('<?php echo htmlspecialchars(asset_url("home_banner_3", "https://images.unsplash.com/photo-1529101091764-c3526daf38fe?auto=format&fit=crop&w=1600&q=80")); ?>');">
                <div class="slide-overlay"></div>
                <div class="slide-caption"><?php echo t("hero_3"); ?></div>
            </div>
            <button class="hero-arrow hero-arrow-left" type="button" aria-label="Previous slide">&#10094;</button>
            <button class="hero-arrow hero-arrow-right" type="button" aria-label="Next slide">&#10095;</button>
            <div class="hero-dots">
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
        </div>
    </section>

    <section class="home-news">
        <h2><?php echo t("latest_news"); ?></h2>
        <?php
        include("db.php");
        if ($conn) {
            $result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC LIMIT 6");
        } else {
            $result = false;
        }
        if ($result) {
            while($row = mysqli_fetch_array($result)){
                echo "<article class='news-item'>";
                echo "<h4>" . htmlspecialchars($row["title"]) . "</h4>";
                echo "<p>" . nl2br(htmlspecialchars($row["description"])) . "</p>";
                echo "</article>";
            }
            if (mysqli_num_rows($result) === 0) {
                echo "<p>" . t("no_news") . "</p>";
            }
        } else {
            echo "<p>" . t("news_error") . "</p>";
        }
        ?>
    </section>
</main>

<?php include("footer.php"); ?>
