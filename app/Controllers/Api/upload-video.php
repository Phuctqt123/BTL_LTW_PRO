<?php
/**
 * File: api/upload-video.php
 * Chuc nang: Upload video, cat theo khoang thoi gian tuy chon va doi sang HLS m3u8.
 */

if (!defined('BASE_PATH')) {
    require_once dirname(__DIR__, 3) . '/app/Core/bootstrap.php';
}

ini_set('max_execution_time', '600');
ini_set('max_input_time', '600');
ini_set('memory_limit', '512M');

header('Content-Type: application/json; charset=utf-8');

const MAX_UPLOAD_BYTES = 536870912;
const DEFAULT_CLIP_SECONDS = 30;
const MAX_CLIP_SECONDS = 120;

function upload_video_json($payload, $statusCode = 200)
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function find_ffmpeg_binary($projectRoot)
{
    $candidates = [
        STORAGE_PATH . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'ffmpeg.exe',
        $projectRoot . DIRECTORY_SEPARATOR . 'ffmpeg.exe',
        $projectRoot . DIRECTORY_SEPARATOR . 'tools' . DIRECTORY_SEPARATOR . 'ffmpeg.exe',
        $projectRoot . DIRECTORY_SEPARATOR . 'tools' . DIRECTORY_SEPARATOR . 'ffmpeg' . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'ffmpeg.exe',
        'C:\\ffmpeg\\bin\\ffmpeg.exe',
        'C:\\ProgramData\\chocolatey\\bin\\ffmpeg.exe',
    ];

    $envPath = getenv('FFMPEG_PATH');
    if ($envPath) {
        array_unshift($candidates, $envPath);
    }

    foreach ($candidates as $candidate) {
        if ($candidate && is_file($candidate)) {
            return $candidate;
        }
    }

    $whereOutput = trim((string) shell_exec('where ffmpeg 2>NUL'));
    if ($whereOutput !== '') {
        $paths = preg_split('/\r\n|\r|\n/', $whereOutput);
        foreach ($paths as $path) {
            if ($path && is_file($path)) {
                return $path;
            }
        }
    }

    return '';
}

function command_arg($arg)
{
    $arg = (string) $arg;
    if (DIRECTORY_SEPARATOR !== '\\') {
        return escapeshellarg($arg);
    }

    $arg = str_replace('"', '\\"', $arg);
    return '"' . $arg . '"';
}

$projectRoot = BASE_PATH;

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    upload_video_json(['success' => false, 'message' => 'Phuong thuc khong hop le.'], 405);
}

$contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
if ($contentLength > MAX_UPLOAD_BYTES) {
    upload_video_json(['success' => false, 'message' => 'Video vuot qua gioi han 512MB.'], 413);
}

if (empty($_FILES['video']) || !is_uploaded_file($_FILES['video']['tmp_name'])) {
    upload_video_json(['success' => false, 'message' => 'Chua nhan duoc file video. Hay kiem tra dung luong file va gioi han upload cua server.'], 422);
}

$file = $_FILES['video'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE => 'Video lon hon gioi han upload_max_filesize cua PHP.',
        UPLOAD_ERR_FORM_SIZE => 'Video lon hon gioi han form cho phep.',
        UPLOAD_ERR_PARTIAL => 'Video moi duoc upload mot phan, vui long thu lai.',
        UPLOAD_ERR_NO_FILE => 'Chua chon file video.',
        UPLOAD_ERR_NO_TMP_DIR => 'Server thieu thu muc tam de upload.',
        UPLOAD_ERR_CANT_WRITE => 'Server khong ghi duoc file upload.',
        UPLOAD_ERR_EXTENSION => 'Upload bi chan boi extension PHP.',
    ];
    upload_video_json(['success' => false, 'message' => $uploadErrors[$file['error']] ?? 'Upload video bi loi.'], 422);
}

$allowedExtensions = ['mp4', 'mov', 'm4v', 'webm'];
$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($extension, $allowedExtensions, true)) {
    upload_video_json(['success' => false, 'message' => 'Chi ho tro MP4, MOV, M4V hoac WEBM.'], 422);
}

$allowedMimes = ['video/mp4', 'video/quicktime', 'video/webm', 'video/x-m4v', 'application/octet-stream'];
if (function_exists('finfo_open')) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? (string) finfo_file($finfo, $file['tmp_name']) : '';
    if ($finfo) {
        finfo_close($finfo);
    }
    if ($mime !== '' && !in_array($mime, $allowedMimes, true)) {
        upload_video_json(['success' => false, 'message' => 'File upload khong phai video hop le.'], 422);
    }
}

$startSecond = max(0, (float) ($_POST['start_second'] ?? 0));
$endSecond = max(0, (float) ($_POST['end_second'] ?? 0));
if ($endSecond <= 0) {
    $endSecond = $startSecond + DEFAULT_CLIP_SECONDS;
}
if ($endSecond > 0 && $endSecond <= $startSecond) {
    upload_video_json(['success' => false, 'message' => 'Giay ket thuc phai lon hon giay bat dau.'], 422);
}
$clipSeconds = $endSecond - $startSecond;
if ($clipSeconds > MAX_CLIP_SECONDS) {
    upload_video_json(['success' => false, 'message' => 'Video nen chi nen toi da ' . MAX_CLIP_SECONDS . ' giay. Hay chon khoang cat ngan hon.'], 422);
}

$ffmpeg = find_ffmpeg_binary($projectRoot);
if ($ffmpeg === '') {
    upload_video_json(['success' => false, 'message' => 'Khong tim thay ffmpeg.exe. Hay dat ffmpeg.exe vao storage/bin hoac them vao PATH roi restart Apache.'], 500);
}

$videoDir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'videos' . DIRECTORY_SEPARATOR . 'about';
$rawDir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'video_raw';
if (!is_dir($videoDir) && !mkdir($videoDir, 0775, true)) {
    upload_video_json(['success' => false, 'message' => 'Khong tao duoc thu muc video HLS.'], 500);
}
if (!is_dir($rawDir) && !mkdir($rawDir, 0775, true)) {
    upload_video_json(['success' => false, 'message' => 'Khong tao duoc thu muc video goc.'], 500);
}

$stamp = date('Ymd_His');
$safeBase = 'home-hero-' . $stamp;
$hlsBase = 'about-hero-' . $stamp;
$tempHlsBase = $hlsBase . '-new';
$rawPath = $rawDir . DIRECTORY_SEPARATOR . $safeBase . '.' . $extension;
$playlistPath = $videoDir . DIRECTORY_SEPARATOR . $hlsBase . '.m3u8';
$tempPlaylistPath = $videoDir . DIRECTORY_SEPARATOR . $tempHlsBase . '.m3u8';
$tempSegmentPattern = $videoDir . DIRECTORY_SEPARATOR . $tempHlsBase . '_%03d.ts';
$ffmpegLogPath = STORAGE_PATH . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'ffmpeg-upload.log';

if (!move_uploaded_file($file['tmp_name'], $rawPath)) {
    upload_video_json(['success' => false, 'message' => 'Khong luu duoc file video goc.'], 500);
}

foreach (glob($videoDir . DIRECTORY_SEPARATOR . $tempHlsBase . '_*.ts') ?: [] as $segment) {
    if (is_file($segment)) {
        unlink($segment);
    }
}
if (is_file($tempPlaylistPath)) {
    unlink($tempPlaylistPath);
}

$command = [$ffmpeg, '-y', '-ss', (string) $startSecond, '-i', $rawPath];
$command[] = '-t';
$command[] = (string) $clipSeconds;

$command = array_merge($command, [
    '-vf',
    'scale=1280:-2',
    '-r',
    '30',
    '-c:v',
    'libx264',
    '-preset',
    'veryfast',
    '-crf',
    '23',
    '-c:a',
    'aac',
    '-b:a',
    '128k',
    '-hls_time',
    '3',
    '-hls_playlist_type',
    'vod',
    '-hls_segment_filename',
    $tempSegmentPattern,
    $tempPlaylistPath,
]);

$escapedCommand = implode(' ', array_map('command_arg', $command)) . ' 2>&1';
exec($escapedCommand, $output, $exitCode);
file_put_contents($ffmpegLogPath, implode(PHP_EOL, $output), LOCK_EX);

if ($exitCode !== 0 || !is_file($tempPlaylistPath)) {
    upload_video_json([
        'success' => false,
        'message' => 'ffmpeg khong doi duoc video sang m3u8.',
        'detail' => implode("\n", array_slice($output, -8)),
    ], 500);
}

foreach (glob($videoDir . DIRECTORY_SEPARATOR . $tempHlsBase . '_*.ts') ?: [] as $segment) {
    $target = str_replace($tempHlsBase . '_', $hlsBase . '_', $segment);
    rename($segment, $target);
}
$playlistContent = file_get_contents($tempPlaylistPath);
if ($playlistContent !== false) {
    file_put_contents($tempPlaylistPath, str_replace($tempHlsBase . '_', $hlsBase . '_', $playlistContent), LOCK_EX);
}
rename($tempPlaylistPath, $playlistPath);

$relativePath = 'storage/videos/about/' . $hlsBase . '.m3u8';
$db = getDatabaseConnection();
if ($db) {
    $stmt = $db->prepare("INSERT INTO site_content (content_key, content_group, label, input_type, content_value) VALUES ('about.hero_video', 'Trang gioi thieu', 'Video nen dau trang gioi thieu', 'text', ?) ON DUPLICATE KEY UPDATE content_value = VALUES(content_value), input_type = 'text'");
    $stmt->execute([$relativePath]);
}

upload_video_json([
    'success' => true,
    'message' => 'Da upload va doi video sang m3u8.',
    'path' => $relativePath,
]);
