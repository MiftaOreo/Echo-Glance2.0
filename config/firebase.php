<?php
/**
 * ECHO-GLANCE — Firebase Configuration (Server-Side)
 * 
 * PENTING: Jangan commit file ini ke Git!
 * Tambahkan ke .gitignore
 */

// Firebase Realtime Database URL
define('FIREBASE_DB_URL', 'https://YOUR-PROJECT-ID.firebaseio.com');

// Firebase Web API Key
define('FIREBASE_API_KEY', 'YOUR_API_KEY_HERE');

// Firebase Project Configuration
define('FIREBASE_PROJECT_ID', 'YOUR_PROJECT_ID');
define('FIREBASE_AUTH_DOMAIN', 'YOUR_PROJECT_ID.firebaseapp.com');
define('FIREBASE_STORAGE_BUCKET', 'YOUR_PROJECT_ID.appspot.com');
define('FIREBASE_MESSAGING_SENDER_ID', 'YOUR_SENDER_ID');
define('FIREBASE_APP_ID', 'YOUR_APP_ID');

/**
 * Fetch data from Firebase Realtime Database via REST API
 * 
 * @param string $path Firebase node path (e.g., 'notifications/latest')
 * @return array|null Decoded JSON data
 */
function fetchFirebaseData($path) {
    $url = FIREBASE_DB_URL . '/' . $path . '.json';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $response) {
        return json_decode($response, true);
    }
    
    return null;
}
