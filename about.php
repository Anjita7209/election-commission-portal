<?php include("header.php"); ?>

<div class="main-container">
    <?php include("sidebar.php"); ?>
    <div class="content">
        <h2><?php echo t("about_title"); ?></h2>
        <img class="content-image" src="<?php echo htmlspecialchars(asset_url("about_image", "https://via.placeholder.com/1200x500?text=About+Election+Commission")); ?>" alt="About Election Commission">
        <p><?php echo t("about_p1"); ?></p>
        <p><?php echo t("about_p2"); ?></p>
    </div>
</div>

<?php include("footer.php"); ?>
