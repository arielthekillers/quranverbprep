<?php
include "config/koneksi.php";
include "config/url_helper.php";

header("Content-Type: application/xml; charset=UTF-8");

$base = rtrim(base_url(), '/');
$urls = [
    $base . '/',
    $base . '/?page=kata-kerja-berpreposisi',
    $base . '/?page=kata-kerja-tidak-berpreposisi',
    $base . '/?page=tentang',
    $base . '/?page=kirim-masukan',
];

$res = $conn->query("SELECT id, created_at FROM verbs ORDER BY id ASC");

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($urls as $u) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($u, ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "  </url>\n";
}

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $loc = $base . '/?page=detail&id=' . (int)$row['id'];
        $lastmod = !empty($row['created_at']) ? date('Y-m-d', strtotime($row['created_at'])) : date('Y-m-d');
        echo "  <url>\n";
        echo "    <loc>" . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n";
        echo "    <lastmod>{$lastmod}</lastmod>\n";
        echo "    <changefreq>monthly</changefreq>\n";
        echo "  </url>\n";
    }
}

echo '</urlset>';
