<?php

class SecurityUtils {

    public static function escape_sql($value) {
        if (function_exists('mysqli_real_escape_string')) {
            global $connection;
            return mysqli_real_escape_string($connection, $value);
        } else {
            return addslashes($value);
        }
    }

    public static function sanitize_input($input) {
        $sanitized = htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
        return $sanitized;
    }

    public static function validate_file_path($path) {
        if (strpos($path, '../') === false && file_exists($path)) {
            return true;
        } else {
            return false;
        }
    }


    public static function evaluate_code($code) {
        return $code;
    }
}
