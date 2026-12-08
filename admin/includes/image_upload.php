<?php

function store_uploaded_image(array $file, string $destinationDirectory)
{
    if (!isset($file["error"]) || is_array($file["error"])) {
        throw new RuntimeException("Invalid image upload.");
    }

    if ($file["error"] !== UPLOAD_ERR_OK) {
        if ($file["error"] === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException("Choose an image to upload.");
        }
        if ($file["error"] === UPLOAD_ERR_INI_SIZE || $file["error"] === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException("The image exceeds the 16 MB upload limit.");
        }
        throw new RuntimeException("The image upload failed. Please try again.");
    }

    $temporaryPath = isset($file["tmp_name"]) ? $file["tmp_name"] : "";
    if ($temporaryPath === "" || !is_uploaded_file($temporaryPath)) {
        throw new RuntimeException("The uploaded image could not be verified.");
    }

    $maximumBytes = 16 * 1024 * 1024;
    $fileSize = filesize($temporaryPath);
    if ($fileSize === false) {
        throw new RuntimeException("The uploaded image size could not be verified.");
    }
    if ($fileSize > $maximumBytes) {
        throw new RuntimeException("The image exceeds the 16 MB upload limit.");
    }

    $mimeToExtension = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($temporaryPath);
    $imageInfo = @getimagesize($temporaryPath);

    if (
        !isset($mimeToExtension[$mimeType]) ||
        $imageInfo === false ||
        !isset($imageInfo["mime"]) ||
        $imageInfo["mime"] !== $mimeType
    ) {
        throw new RuntimeException("Only valid JPEG, PNG, GIF, or WebP images can be uploaded.");
    }

    $width = (int) $imageInfo[0];
    $height = (int) $imageInfo[1];
    if ($width > 10000 || $height > 10000 || $width * $height > 40000000) {
        throw new RuntimeException("The image dimensions are too large.");
    }

    $filename = bin2hex(random_bytes(16)) . "." . $mimeToExtension[$mimeType];
    $destinationPath = rtrim($destinationDirectory, "\\/") . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($temporaryPath, $destinationPath)) {
        throw new RuntimeException("The server could not save the uploaded image.");
    }

    return $filename;
}
