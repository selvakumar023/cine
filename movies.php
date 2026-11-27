<?php
require 'config.php';
$pageTitle = 'Movies';
$q = trim($_GET['q'] ?? '');
$genre = trim($_GET['genre'] ?? '');
$sql = "SELECT m.*, COALESCE(AVG(r.rating),0) avg_rating, COUNT(r.id) review_count
        FROM movies m LEFT JOIN reviews r ON r.movie_id=m.id WHERE 1=1";
$params = [];
if ($q !== '') { $sql .= " AND (m.title LIKE ? OR m.director LIKE ?)"; $params[]="%$q%"; $params[]="%$q%"; }
if ($genre !== '') { $sql .= " AND m.genre=?"; $params[]=$genre; }
$sql .= " GROUP BY m.id ORDER BY m.title";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $movies=$stmt->fetchAll();
$genres=$pdo->query("SELECT DISTINCT genre FROM movies ORDER BY genre")->fetchAll(PDO::FETCH_COLUMN);
require 'includes/header.php';
?>
<section class="page-intro"><p class="eyebrow">THE COLLECTION</p><h1>Explore movies</h1><p>Find your next favourite film and see what viewers think.</p></section>
<form class="filter-bar" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Search title or director"><select name="genre"><option value="">All genres</option><?php foreach($genres as $g): ?><option <?= $genre===$g?'selected':'' ?> value="<?= e($g) ?>"><?= e($g) ?></option><?php endforeach; ?></select><button class="btn btn-gold">Search</button></form>
<section class="movie-grid">
<?php foreach($movies as $m): ?><a class="movie-card" href="movie.php?id=<?= (int)$m['id'] ?>"><div class="poster" style="<?= $m['poster_url'] ? "background-image:url('" . e($m['poster_url']) . "')" : '' ?>"><?php if(!$m['poster_url']): ?><span><?= e(strtoupper(substr($m['title'],0,1))) ?></span><?php endif; ?><small><?= e($m['genre']) ?></small></div><div class="movie-info"><h3><?= e($m['title']) ?></h3><p><?= (int)$m['release_year'] ?> · <?= e($m['language']) ?></p><div class="rating">★ <?= number_format((float)$m['avg_rating'],1) ?> <span>(<?= (int)$m['review_count'] ?> reviews)</span></div></div></a><?php endforeach; ?>
<?php if(!$movies): ?><div class="empty">No matching movies found.</div><?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
