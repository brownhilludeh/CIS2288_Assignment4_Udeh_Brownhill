<?php


/**
 * This function validates user input data by trimming, removing slashes, and converting special characters to HTML entities.
 *
 * @param string $data The user input data to be validated.
 *
 * @return string The validated user input data.
 * 
 * @author Brownhill Udeh
 * @version A4
 * @since 2025-10-31
 */
function dataValidator($data, $type = 'string')
{
    // 1. Trim whitespace
    if (is_string($data)) {
        $data = trim($data);
    }

    // 2. Remove slashes
    $data = is_string($data) ? stripslashes($data) : $data;

    // 3. Prevent XSS attacks
    $data = is_string($data) ? htmlspecialchars($data, ENT_QUOTES, 'UTF-8') : $data;

    // 4. Type-based validation
    switch ($type) {
        case 'int':
            return filter_var($data, FILTER_VALIDATE_INT);
        case 'float':
            return filter_var($data, FILTER_VALIDATE_FLOAT);
        case 'email':
            return filter_var($data, FILTER_VALIDATE_EMAIL);
        case 'url':
            return filter_var($data, FILTER_VALIDATE_URL);
        default:
            return $data; // Return the original data
    }
}

?>