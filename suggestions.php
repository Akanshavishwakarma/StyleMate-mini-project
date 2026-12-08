<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

$gender = trim($_GET["gender"] ?? "Any");
$occasion = trim($_GET["occasion"] ?? "");
$season = trim($_GET["season"] ?? "");
$style = trim($_GET["style"] ?? "Any Style");

$allowedOccasions = ["College", "Office", "Party", "Wedding", "Casual", "Date"];
$allowedSeasons = ["Summer", "Winter", "Rainy", "All Season"];
$allowedStyles = ["Western", "Traditional", "Formal", "Indo-Western", "Any Style"];
$allowedGenders = ["Any", "Women", "Men"];

if (!in_array($gender, $allowedGenders, true) ||
    !in_array($occasion, $allowedOccasions, true) ||
    !in_array($season, $allowedSeasons, true) ||
    !in_array($style, $allowedStyles, true)) {
    http_response_code(400);
    echo json_encode(["error" => "Please select valid filters."]);
    exit;
}

$sql = "SELECT id, title, gender, occasion, season, style, description, color, image_url
        FROM outfits
        WHERE occasion = ?
          AND (season = ? OR season = 'All Season')
          AND (gender = ? OR ? = 'Any')
          AND (style = ? OR ? = 'Any Style')
        ORDER BY title";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $occasion, $season, $gender, $gender, $style, $style);
$stmt->execute();
$result = $stmt->get_result();
$outfits = [];
while ($row = $result->fetch_assoc()) {
    $outfits[] = $row;
}
echo json_encode($outfits);
$stmt->close();
$conn->close();
