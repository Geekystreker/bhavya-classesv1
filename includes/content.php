<?php

const BHAVYA_CONTENT_FILE = __DIR__ . '/../data/content.json';
const BHAVYA_DB_FILE = __DIR__ . '/../data/content.sqlite';

function bhavya_default_content(): array
{
    return [
        'courses' => [
            [
                'class_label' => 'Class 6',
                'title' => 'Class 6 Maths',
                'description' => 'Build number sense, fractions, geometry basics, and problem-solving confidence from the foundation stage.',
                'playlist_url' => 'https://youtu.be/0A00GRMJZY0?si=LcXU6AKs3X8qC-LF',
            ],
            [
                'class_label' => 'Class 8',
                'title' => 'Class 8 Maths',
                'description' => 'Master linear equations, exponents, algebraic expressions, and practical maths techniques for school tests.',
                'playlist_url' => 'https://youtu.be/qQcoNb93hfs?si=Tcx4NS_ycBTUSncx',
            ],
            [
                'class_label' => 'Class 9',
                'title' => 'Class 9 Maths',
                'description' => 'Get complete NCERT-focused support in algebra, coordinate geometry, statistics, and chapter-wise practice.',
                'playlist_url' => 'https://youtu.be/1BL_AppwHMY?si=J4IBFHyC4JhxdXDI',
            ],
            [
                'class_label' => 'Class 10',
                'title' => 'Class 10 Maths',
                'description' => 'Target board exam excellence through concept drills, past-paper practice, and strategic revision plans.',
                'playlist_url' => 'https://youtu.be/5V6NztnJFJg?si=JJRaU8Qrj1ufEis3',
            ],
        ],
        'videos' => [
            ['title' => 'Class 6 Maths Playlist', 'url' => 'https://youtu.be/0A00GRMJZY0?si=LcXU6AKs3X8qC-LF'],
            ['title' => 'Class 8 Maths Playlist', 'url' => 'https://youtu.be/qQcoNb93hfs?si=Tcx4NS_ycBTUSncx'],
            ['title' => 'Class 9 Maths Playlist', 'url' => 'https://youtu.be/1BL_AppwHMY?si=J4IBFHyC4JhxdXDI'],
        ],
    ];
}

function db_enabled(): bool
{
    return class_exists('SQLite3');
}

function db(): ?SQLite3
{
    static $db = null;

    if (!db_enabled()) {
        return null;
    }

    if ($db instanceof SQLite3) {
        return $db;
    }

    $dir = dirname(BHAVYA_DB_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }

    $db = new SQLite3(BHAVYA_DB_FILE);
    $db->exec('PRAGMA journal_mode = WAL;');
    $db->exec('PRAGMA synchronous = NORMAL;');
    $db->busyTimeout(5000);

    initialize_db($db);
    return $db;
}

function initialize_db(SQLite3 $db): void
{
    $db->exec('CREATE TABLE IF NOT EXISTS free_courses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        class_label TEXT NOT NULL,
        title TEXT NOT NULL,
        description TEXT NOT NULL,
        playlist_url TEXT NOT NULL DEFAULT "",
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS paid_courses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        class_label TEXT NOT NULL,
        title TEXT NOT NULL,
        description TEXT NOT NULL,
        price_text TEXT NOT NULL,
        playlist_url TEXT NOT NULL DEFAULT "",
        enquiry_url TEXT NOT NULL DEFAULT "contact.php",
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS notes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        class_label TEXT NOT NULL,
        title TEXT NOT NULL,
        description TEXT NOT NULL,
        file_url TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS videos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        url TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');

    $db->exec('CREATE INDEX IF NOT EXISTS idx_free_courses_class ON free_courses(class_label)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_free_courses_title ON free_courses(title)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_paid_courses_class ON paid_courses(class_label)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_paid_courses_title ON paid_courses(title)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_notes_class ON notes(class_label)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_notes_title ON notes(title)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_videos_title ON videos(title)');

    $freeCount = (int) $db->querySingle('SELECT COUNT(*) FROM free_courses');
    if ($freeCount > 0) {
        return;
    }

    $seed = load_json_fallback();
    if (($seed['courses'] ?? []) === [] && ($seed['videos'] ?? []) === []) {
        $seed = bhavya_default_content();
    }

    foreach ($seed['courses'] as $course) {
        create_free_course(
            sanitize_text((string) ($course['class_label'] ?? ''), 30),
            sanitize_text((string) ($course['title'] ?? ''), 80),
            sanitize_text((string) ($course['description'] ?? ''), 300),
            sanitize_text((string) ($course['playlist_url'] ?? ''), 255)
        );
    }

    foreach ($seed['videos'] as $video) {
        create_video(
            sanitize_text((string) ($video['title'] ?? ''), 90),
            sanitize_text((string) ($video['url'] ?? ''), 255)
        );
    }
}

function load_json_fallback(): array
{
    $default = bhavya_default_content();

    if (!file_exists(BHAVYA_CONTENT_FILE)) {
        return $default;
    }

    $raw = @file_get_contents(BHAVYA_CONTENT_FILE);
    if ($raw === false || trim($raw) === '') {
        return $default;
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return $default;
    }

    return [
        'courses' => isset($decoded['courses']) && is_array($decoded['courses']) ? $decoded['courses'] : [],
        'videos' => isset($decoded['videos']) && is_array($decoded['videos']) ? $decoded['videos'] : [],
    ];
}

function sanitize_text(string $value, int $maxLength = 255): string
{
    $value = trim($value);
    $value = strip_tags($value);
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLength);
    }
    return substr($value, 0, $maxLength);
}

function create_free_course(string $classLabel, string $title, string $description, string $playlistUrl): bool
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return false;
    }

    $stmt = $database->prepare('INSERT INTO free_courses (class_label, title, description, playlist_url) VALUES (:class_label, :title, :description, :playlist_url)');
    if (!$stmt) {
        return false;
    }

    $stmt->bindValue(':class_label', $classLabel, SQLITE3_TEXT);
    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':description', $description, SQLITE3_TEXT);
    $stmt->bindValue(':playlist_url', $playlistUrl, SQLITE3_TEXT);

    return $stmt->execute() !== false;
}

function delete_free_course(int $id): bool
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return false;
    }

    $stmt = $database->prepare('DELETE FROM free_courses WHERE id = :id');
    if (!$stmt) {
        return false;
    }

    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    return $stmt->execute() !== false;
}

function create_paid_course(string $classLabel, string $title, string $description, string $priceText, string $playlistUrl, string $enquiryUrl): bool
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return false;
    }

    $stmt = $database->prepare('INSERT INTO paid_courses (class_label, title, description, price_text, playlist_url, enquiry_url) VALUES (:class_label, :title, :description, :price_text, :playlist_url, :enquiry_url)');
    if (!$stmt) {
        return false;
    }

    $stmt->bindValue(':class_label', $classLabel, SQLITE3_TEXT);
    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':description', $description, SQLITE3_TEXT);
    $stmt->bindValue(':price_text', $priceText, SQLITE3_TEXT);
    $stmt->bindValue(':playlist_url', $playlistUrl, SQLITE3_TEXT);
    $stmt->bindValue(':enquiry_url', $enquiryUrl, SQLITE3_TEXT);

    return $stmt->execute() !== false;
}

function delete_paid_course(int $id): bool
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return false;
    }

    $stmt = $database->prepare('DELETE FROM paid_courses WHERE id = :id');
    if (!$stmt) {
        return false;
    }

    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    return $stmt->execute() !== false;
}

function create_note(string $classLabel, string $title, string $description, string $fileUrl): bool
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return false;
    }

    $stmt = $database->prepare('INSERT INTO notes (class_label, title, description, file_url) VALUES (:class_label, :title, :description, :file_url)');
    if (!$stmt) {
        return false;
    }

    $stmt->bindValue(':class_label', $classLabel, SQLITE3_TEXT);
    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':description', $description, SQLITE3_TEXT);
    $stmt->bindValue(':file_url', $fileUrl, SQLITE3_TEXT);
    return $stmt->execute() !== false;
}

function delete_note(int $id): bool
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return false;
    }

    $stmt = $database->prepare('DELETE FROM notes WHERE id = :id');
    if (!$stmt) {
        return false;
    }

    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    return $stmt->execute() !== false;
}

function create_video(string $title, string $url): bool
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return false;
    }

    $stmt = $database->prepare('INSERT INTO videos (title, url) VALUES (:title, :url)');
    if (!$stmt) {
        return false;
    }

    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':url', $url, SQLITE3_TEXT);
    return $stmt->execute() !== false;
}

function delete_video(int $id): bool
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return false;
    }

    $stmt = $database->prepare('DELETE FROM videos WHERE id = :id');
    if (!$stmt) {
        return false;
    }

    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    return $stmt->execute() !== false;
}

function fetch_page(string $table, array $searchColumns, int $page = 1, int $perPage = 12, string $search = ''): array
{
    $database = db();
    if (!$database instanceof SQLite3) {
        return ['items' => [], 'page' => 1, 'per_page' => 0, 'total' => 0, 'total_pages' => 1];
    }

    $page = max(1, $page);
    $perPage = max(1, min(100, $perPage));
    $offset = ($page - 1) * $perPage;

    $where = '';
    $searchLike = '';
    if ($search !== '' && $searchColumns !== []) {
        $parts = [];
        foreach ($searchColumns as $col) {
            $parts[] = $col . ' LIKE :search';
        }
        $where = ' WHERE ' . implode(' OR ', $parts);
        $searchLike = '%' . $search . '%';
    }

    $countStmt = $database->prepare('SELECT COUNT(*) AS total FROM ' . $table . $where);
    if ($where !== '') {
        $countStmt->bindValue(':search', $searchLike, SQLITE3_TEXT);
    }
    $countRes = $countStmt->execute();
    $countRow = $countRes ? $countRes->fetchArray(SQLITE3_ASSOC) : ['total' => 0];
    $total = (int) ($countRow['total'] ?? 0);

    $stmt = $database->prepare('SELECT * FROM ' . $table . $where . ' ORDER BY id DESC LIMIT :limit OFFSET :offset');
    if ($where !== '') {
        $stmt->bindValue(':search', $searchLike, SQLITE3_TEXT);
    }
    $stmt->bindValue(':limit', $perPage, SQLITE3_INTEGER);
    $stmt->bindValue(':offset', $offset, SQLITE3_INTEGER);

    $result = $stmt->execute();
    $items = [];
    while ($result && ($row = $result->fetchArray(SQLITE3_ASSOC))) {
        $items[] = $row;
    }

    $totalPages = max(1, (int) ceil($total / $perPage));

    return [
        'items' => $items,
        'page' => min($page, $totalPages),
        'per_page' => $perPage,
        'total' => $total,
        'total_pages' => $totalPages,
    ];
}

function get_free_courses_page(int $page = 1, int $perPage = 12, string $search = ''): array
{
    return fetch_page('free_courses', ['class_label', 'title', 'description'], $page, $perPage, $search);
}

function get_paid_courses_page(int $page = 1, int $perPage = 12, string $search = ''): array
{
    return fetch_page('paid_courses', ['class_label', 'title', 'description', 'price_text'], $page, $perPage, $search);
}

function get_notes_page(int $page = 1, int $perPage = 12, string $search = ''): array
{
    return fetch_page('notes', ['class_label', 'title', 'description'], $page, $perPage, $search);
}

function get_videos_page(int $page = 1, int $perPage = 12, string $search = ''): array
{
    return fetch_page('videos', ['title', 'url'], $page, $perPage, $search);
}

function get_courses_page(int $page = 1, int $perPage = 12, string $search = ''): array
{
    return get_free_courses_page($page, $perPage, $search);
}

function load_site_content(int $courseLimit = 50, int $videoLimit = 50): array
{
    return [
        'courses' => get_free_courses_page(1, $courseLimit)['items'],
        'videos' => get_videos_page(1, $videoLimit)['items'],
    ];
}

function save_site_content(array $content): bool
{
    $json = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }
    return @file_put_contents(BHAVYA_CONTENT_FILE, $json, LOCK_EX) !== false;
}

function youtube_embed_url(string $url): string
{
    $videoId = youtube_video_id($url);
    if ($videoId === '') {
        return '';
    }
    return 'https://www.youtube.com/embed/' . $videoId;
}

function youtube_video_id(string $url): string
{
    $url = trim($url);
    if ($url === '') {
        return '';
    }

    $parts = parse_url($url);
    if (!is_array($parts)) {
        return '';
    }

    $host = $parts['host'] ?? '';
    $path = $parts['path'] ?? '';
    $query = $parts['query'] ?? '';
    $videoId = '';

    if (str_contains($host, 'youtu.be')) {
        $videoId = ltrim($path, '/');
    } elseif (str_contains($host, 'youtube.com')) {
        if (str_starts_with($path, '/embed/')) {
            $videoId = str_replace('/embed/', '', $path);
        } else {
            parse_str($query, $queryParams);
            $videoId = $queryParams['v'] ?? '';
        }
    }

    return (string) preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $videoId);
}

function youtube_thumbnail_url(string $url): string
{
    $videoId = youtube_video_id($url);
    if ($videoId === '') {
        return '';
    }

    return 'https://img.youtube.com/vi/' . $videoId . '/hqdefault.jpg';
}
