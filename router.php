<?php
/**
 * Local Router for PHP Built-in Web Server
 * Maps /project_cv/ paths to the local root directory
 */

$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Extract the target file path
if (strpos($path, '/project_cv/') === 0) {
    $local_path = substr($path, 12); // Remove "/project_cv/"
} else {
    $local_path = ltrim($path, '/');
}

$file = __DIR__ . '/' . $local_path;

// Serve static assets directly with proper content-type
if (file_exists($file) && !is_dir($file)) {
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    if ($ext === 'css') {
        header("Content-Type: text/css");
        readfile($file);
        exit;
    } elseif ($ext === 'js') {
        header("Content-Type: application/javascript");
        readfile($file);
        exit;
    } elseif (in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'svg', 'ico'])) {
        $mime = 'image/' . ($ext === 'jpg' ? 'jpeg' : ($ext === 'svg' ? 'svg+xml' : ($ext === 'ico' ? 'x-icon' : $ext)));
        header("Content-Type: " . $mime);
        readfile($file);
        exit;
    } elseif ($ext === 'php') {
        // Run PHP files in their own context
        // We set script filename so PHP server executes the correct file
        $_SERVER['SCRIPT_FILENAME'] = $file;
        $_SERVER['SCRIPT_NAME'] = '/' . $local_path;
        $_SERVER['PHP_SELF'] = '/' . $local_path;
        include $file;
        exit;
    }
    return false; // let the built-in server handle other files
}

// Route username URLs to view_cv.php (e.g. /project_cv/username)
if (preg_match('/^[a-zA-Z0-9_]+$/', $local_path)) {
    $_GET['u'] = $local_path;
    $_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/view_cv.php';
    $_SERVER['SCRIPT_NAME'] = '/view_cv.php';
    $_SERVER['PHP_SELF'] = '/view_cv.php';
    include __DIR__ . '/view_cv.php';
    exit;
}

// Redirect base path to index.php
if ($local_path === '' || $local_path === '/') {
    $_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SERVER['PHP_SELF'] = '/index.php';
    include __DIR__ . '/index.php';
    exit;
}

// Return false to let the built-in server return 404
return false;
