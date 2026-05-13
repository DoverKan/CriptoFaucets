<?php
header("Content-Type: application/xml; charset=utf-8");
include('config.php');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc><?php echo $site_url; ?></loc>
        <priority>1.0</priority>
    </url>
</urlset>