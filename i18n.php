<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supported_languages = ["en", "ne"];

if (isset($_GET["lang"]) && in_array($_GET["lang"], $supported_languages, true)) {
    $_SESSION["lang"] = $_GET["lang"];
}

$current_lang = $_SESSION["lang"] ?? "en";
if (!in_array($current_lang, $supported_languages, true)) {
    $current_lang = "en";
}

$lang_file = __DIR__ . "/lang/" . $current_lang . ".php";
$translations = file_exists($lang_file) ? include $lang_file : [];

function t(string $key): string {
    global $translations;
    return $translations[$key] ?? $key;
}
?>
