<?php
$site_assets = [
    "logo" => "logo.png",
    "logo_right" => "logo.png",
    "home_banner" => "el.jpg",
    "home_banner_2" => "l.jpg",
    "home_banner_3" => "R.jpg",
    "about_image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80",
];

function asset_url(string $key, string $fallback): string {
    global $site_assets;
    $value = $site_assets[$key] ?? "";
    if ($value === "") {
        return $fallback;
    }

    // Keep remote URLs as-is.
    if (preg_match('/^https?:\/\//i', $value)) {
        return $value;
    }

    // Use local file only if it exists, otherwise fallback.
    $local_path = __DIR__ . DIRECTORY_SEPARATOR . $value;
    if (file_exists($local_path)) {
        return $value;
    }

    return $fallback;
}
?>
