<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../classes/StegoRandomLSB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_FILES['file'], $_POST['key'])) {

    $file = $_FILES['file'];
    $key = $_POST['key'];

    $allowed = ['image/png', 'image/bmp'];
    if (!in_array($file['type'], $allowed)) {
        header("Location: ../extract.php?error=" . urlencode("Unsupported file type. Only PNG and BMP allowed."));
        exit();
    }

    try {
        $stego = new StegoRandomLSB($file['tmp_name'], $key);
        $message = $stego->extractMessage();

        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="extracted_message.txt"');
        echo $message;
        exit;

    } catch (Exception $e) {
        header("Location: ../extract.php?error=" . urlencode("Failed to extract: " . $e->getMessage()));
        exit();
    }
} else {
    header("Location: ../extract.php?error=" . urlencode("Invalid request. Please upload an image and enter the key."));
    exit();
}