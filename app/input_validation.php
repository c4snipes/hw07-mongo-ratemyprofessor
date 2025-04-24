<?php
/**
 * Validates if the provided email is in the correct format.
 */
function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Ensures that the input is not empty after trimming.
 */
function isNotEmpty(string $input): bool {
    return trim($input) !== '';
}

/**
 * Checks if the input's length is between a minimum and maximum value.
 */
function isWithinLength(string $input, int $min, int $max): bool {
    $length = mb_strlen(trim($input));
    return $length >= $min && $length <= $max;
}

/**
 * Checks if the provided rating is an integer between 1 and 5.
 */
function isValidRating($rating): bool {
    return is_numeric($rating) && $rating >= 1 && $rating <= 5 && intval($rating) == $rating;
}

/**
 * Sanitizes a string input.
 */
function sanitizeInput(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>
