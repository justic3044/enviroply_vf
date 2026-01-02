<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $processedServices = [];
    if (isset($_POST['services']) && is_array($_POST['services'])) {
        foreach ($_POST['services'] as $svc) {
            $featuresArray = preg_split('/\R/', $svc['features_text'], -1, PREG_SPLIT_NO_EMPTY);
            $featuresArray = array_map('trim', $featuresArray);
            $processedServices[] = [
                "id" => $svc['id'],
                "title" => $svc['title'],
                "short_desc" => $svc['short_desc'],
                "long_desc" => $svc['long_desc'],
                "features" => $featuresArray
            ];
        }
    }
    $newData = [
        "hero" => ["title" => $_POST['hero_title'], "subtitle" => $_POST['hero_subtitle']],
        "about" => ["title" => $_POST['about_title'], "text" => $_POST['about_text']],
        "services" => $processedServices
    ];
    $jsonString = json_encode($newData, JSON_PRETTY_PRINT);
    $file = __DIR__ . '/../data/content.json';
    if (file_put_contents($file, $jsonString)) {
        header("Location: ../index.php?status=saved");
    } else {
        echo "Error: Could not write to content.json. Please check directory permissions.";
    }
}
?>