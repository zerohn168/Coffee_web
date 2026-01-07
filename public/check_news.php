<!DOCTYPE html>
<html>
<head>
    <title>Check News</title>
</head>
<body>
    <h1>Tin tức trong database:</h1>
    <?php
    require __DIR__.'/vendor/autoload.php';
    $app = require __DIR__.'/bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    $news = DB::table('news')->select('id', 'title', 'is_active', 'published_at')->get();
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Title</th><th>Active</th><th>Published At</th></tr>";
    foreach($news as $n) {
        echo "<tr>";
        echo "<td>{$n->id}</td>";
        echo "<td>{$n->title}</td>";
        echo "<td>" . ($n->is_active ? 'Yes' : 'No') . "</td>";
        echo "<td>" . ($n->published_at ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<h2>Kiểm tra điều kiện published:</h2>";
    echo "<p>Now: " . now() . "</p>";
    
    $published = DB::table('news')
        ->where('is_active', 1)
        ->where('published_at', '<=', now())
        ->get();
    echo "<p>Số tin đã published: " . count($published) . "</p>";
    ?>
</body>
</html>
