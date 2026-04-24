<?php
ini_set('max_execution_time', 30);
ob_start();
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../classes/StegoRandomLSB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_FILES['file'], $_POST['message'], $_POST['key'], $_POST['desiredFilename'])) {

    $file = $_FILES['file'];
    $message = $_POST['message'];
    $key = $_POST['key'];
    $filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['desiredFilename']);

    $allowed = ['image/png', 'image/bmp'];
    if (!in_array($file['type'], $allowed)) {
        ob_end_clean();  
        header("Location: ../hide.php?error=" . urlencode("Unsupported file type. Only PNG and BMP images are allowed."));
        exit();
    }

    try {
        $stego = new StegoRandomLSB($file['tmp_name'], $key);
        list($width, $height) = $stego->getImageSize();
        $availableBits = $width * $height;

        $requiredBits = strlen($message) * 8 + 8;

        if ($requiredBits > $availableBits) {
            ob_end_clean();
            header("Location: ../hide.php?error=" . urlencode("Your message is too long for this image. Please use a larger image or shorten your message."));
            exit();
        }

        if ($requiredBits > $availableBits * 0.9) {
            ob_end_clean();
            header("Location: ../hide.php?error=" . urlencode("Message is too long. It may take forever to hide. Please make it shorter."));
            exit();
        }

        $stego->hideMessage($message);

        ob_end_clean();

        header('Content-Type: ' . $file['type']);
        header('Content-Disposition: attachment; filename="' . $filename . '.' . ($file['type'] === 'image/png' ? 'png' : 'bmp') . '"');

        $stego->saveImage(null, $file['type'] === 'image/png' ? 'png' : 'bmp');

        
        exit;

    } catch (Exception $e) {
        ob_end_clean();
        header("Location: ../hide.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    ob_end_clean();
    header("Location: ../hide.php?error=" . urlencode("Invalid request. Please upload an image and fill in all fields."));
    exit();
}