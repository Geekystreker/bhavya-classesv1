<?php
if (!isset($pageTitle)) {
    $pageTitle = "Bhavya Classes | Coaching Institute in Jodhpur";
}
if (!isset($metaDescription)) {
    $metaDescription = "Bhavya Classes in Jodhpur offers Mathematics coaching for Class 6 to 10 with small batches, regular tests, and board exam preparation.";
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <meta name="keywords" content="Bhavya Classes, Jodhpur coaching, Class 6 to 10, Maths tuition, board exam coaching">
    <meta name="author" content="Bhavya Classes">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWix+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkR4eA1Q0zQ5Ej4A4R+q8+v+5Q1JY8Y+f4nA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
