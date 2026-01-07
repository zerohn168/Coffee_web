<?php

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\News;

echo "<h1>Debug News</h1>";

// 1. Tổng số tin trong database
$total = News::count();
echo "<p><strong>Tổng số tin tức:</strong> {$total}</p>";

// 2. Tin active
$active = News::where('is_active', true)->count();
echo "<p><strong>Tin đang active:</strong> {$active}</p>";

// 3. Chi tiết từng tin
echo "<h2>Chi tiết tin tức:</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>ID</th><th>Title</th><th>Active</th><th>Published At</th><th>Now</th></tr>";

$allNews = News::all();
foreach($allNews as $n) {
    echo "<tr>";
    echo "<td>{$n->id}</td>";
    echo "<td>{$n->title}</td>";
    echo "<td>" . ($n->is_active ? '✓ Yes' : '✗ No') . "</td>";
    echo "<td>" . ($n->published_at ? $n->published_at->format('Y-m-d H:i:s') : 'NULL') . "</td>";
    echo "<td>" . now()->format('Y-m-d H:i:s') . "</td>";
    echo "</tr>";
}
echo "</table>";

// 4. Test scope published
echo "<h2>Test Scope Published:</h2>";
$published = News::active()->published()->get();
echo "<p><strong>Số tin đã published (active + published):</strong> " . $published->count() . "</p>";

if ($published->count() > 0) {
    echo "<ul>";
    foreach($published as $p) {
        echo "<li>{$p->title}</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>❌ Không có tin nào thỏa điều kiện!</p>";
}

// 5. Check điều kiện cụ thể
echo "<h2>Kiểm tra từng điều kiện:</h2>";
echo "<p>is_active = 1: " . News::where('is_active', 1)->count() . " tin</p>";
echo "<p>published_at IS NULL: " . News::whereNull('published_at')->count() . " tin</p>";
echo "<p>published_at <= now(): " . News::where('published_at', '<=', now())->count() . " tin</p>";
