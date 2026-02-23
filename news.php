<?php include("header.php"); ?>

<div class="main-container">
    <?php include("sidebar.php"); ?>
    <div class="content">
        <h2><?php echo t("all_news"); ?></h2>
        <?php
        include("db.php");
        if ($conn) {
            $result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");
        } else {
            $result = false;
        }

        if ($result) {
            if (mysqli_num_rows($result) === 0) {
                echo "<p>" . t("no_news") . "</p>";
            } else {
                while($row = mysqli_fetch_array($result)) {
                    echo "<div class='news-item'>";
                    echo "<h4>" . htmlspecialchars($row['title']) . "</h4>";
                    echo "<p>" . nl2br(htmlspecialchars($row['description'])) . "</p>";
                    echo "</div>";
                }
            }
        } else {
            echo "<p>" . t("news_error") . "</p>";
        }
        ?>
    </div>
</div>

<?php include("footer.php"); ?>
