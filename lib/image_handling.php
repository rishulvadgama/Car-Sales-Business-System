<?php

/*
 * image_handling.php
 *
 * This PHP file contains functions for handling image uploads and deletions.
 */

/**
 * Upload an image file to a target directory.
 *
 * This function takes a reference to the uploaded file, the target directory path,
 * and an optional existing filename. It validates the file type, size, and other constraints
 * before moving the file to the target directory. If an existing filename is provided, it
 * uses that filename; otherwise, it generates a unique filename. If the upload is successful,
 * it returns the filename; otherwise, it returns null.
 *
 * @param string $reference The reference to the uploaded file in the $_FILES array.
 * @param string $targetDirectory The directory path where the file will be uploaded.
 * @param string|null $existingFileName (Optional) An existing filename to use.
 * @return string|null The filename if upload is successful, otherwise null.
 */
function upload_image($reference, $targetDirectory, $existingFileName = null) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Get the file extension of the uploaded image
        // Strtolower function reference: Php.net. (2024). PHP: strtolower - Manual. [online] Available at: https://www.php.net/manual/en/function.strtolower.php [Accessed 21 May 2024].
        // Pathinfo function reference: Php.net. (2024). PHP: pathinfo - Manual. [online] Available at: https://www.php.net/manual/en/function.pathinfo.php [Accessed 21 May 2024].
        $imageFileType = strtolower(pathinfo($_FILES[$reference]["name"], PATHINFO_EXTENSION));
        
        // Define the allowed file extensions
        $allowedExtensions = array("jpg", "jpeg", "png");

        // Validate if the file extension is allowed
        if (!in_array($imageFileType, $allowedExtensions)) {
            throw new Exception;
        }

        // Check if there is no upload error
        if (!empty($_FILES[$reference]["error"])) {
            throw new Exception;
        }

        // Check if the file size exceeds the maximum limit (5MB)
        if ($_FILES[$reference]["size"] > 5242880) {
            throw new Exception;
        }

        // Generate a unique filename if an existing filename is not provided
        if ($existingFileName) {
            $fileName = $existingFileName;
        } else {
            // Uniqid function reference: Php.net. (2024). PHP: uniqid - Manual. [online] Available at: https://www.php.net/manual/en/function.uniqid.php [Accessed 21 May 2024].
            $fileName = uniqid() . "." . $imageFileType;
        }

        // Construct the full path of the target directory
        $root = $targetDirectory . $fileName;

        // Move the uploaded file to the target directory
        // Move uploaded file function reference: Php.net. (2024). PHP: move_uploaded_file - Manual. [online] Available at: https://www.php.net/manual/en/function.move-uploaded-file.php [Accessed 21 May 2024].
        if (move_uploaded_file($_FILES[$reference]["tmp_name"], $root)) {
            // Remove the temporary file if it still exists
            if (file_exists($_FILES[$reference]["tmp_name"])) {
                // Unlink function reference: Php.net. (2024). PHP: unlink - Manual. [online] Available at: https://www.php.net/manual/en/function.unlink.php [Accessed 21 May 2024].
                unlink($_FILES[$reference]["tmp_name"]);
            }

            // Return the filename upon successful upload
            return $fileName;
        }
    } catch (Exception) {
        // Do nothing if an exception occurs
    }

    // Return null if upload fails
    return null;
}

/**
 * Delete an image file from the target directory.
 *
 * This function takes the target directory path and the filename of the image to be deleted.
 * It checks if the file exists and is readable before attempting to delete it.
 *
 * @param string $targetDirectory The directory path where the image is located.
 * @param string $fileName The filename of the image to be deleted.
 * @return void
 */
function delete_image($targetDirectory, $fileName) {
    // Construct the full path of the image file
    $root = $targetDirectory . $fileName;

    // Check if the file exists and is readable
    if (file_exists($root) && is_readable($root)) {
        // Delete the image file
        // Unlink function reference: Php.net. (2024). PHP: unlink - Manual. [online] Available at: https://www.php.net/manual/en/function.unlink.php [Accessed 21 May 2024].
        unlink($root);
    }
}

?>
