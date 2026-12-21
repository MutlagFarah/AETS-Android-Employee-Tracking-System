<?php
error_reporting(0);
ini_set("display_errors", "0");

function getBearerToken() {
    $authHeader = '';

    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        if (isset($headers['Authorization'])) {
            $authHeader = $headers['Authorization'];
        } elseif (isset($headers['authorization'])) {
            $authHeader = $headers['authorization'];
        }
    }

    if (empty($authHeader) && isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
    }

    if (empty($authHeader) && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    }

    if (empty($authHeader) && function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) {
            if (strtolower($name) === 'authorization') {
                $authHeader = $value;
                break;
            }
        }
    }

    if (empty($authHeader)) {
        return '';
    }

    return trim(str_replace('Bearer', '', $authHeader));
}

/**
 * Resolves the caller from the bearer token.
 * Returns the user row (id, name, role), or null when the token is missing or unknown.
 * Endpoints use this instead of trusting a user_id sent by the client.
 */
function requireAuthUser($pdo) {
    $token = getBearerToken();
    if ($token === '') {
        return null;
    }
    $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE api_token = :token LIMIT 1");
    $stmt->execute([':token' => $token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
}
