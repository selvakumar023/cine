<?php
require 'config.php';
$pageTitle = 'Discover';
$featured = $pdo->query("SELECT m.*, COALESCE(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS review_count
 FROM movies m LEFT JOIN reviews r ON r.movie_id=m.id GROUP BY m.id ORDER BY m.created_at DESC LIMIT 6")->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <p class="eyebrow">YOUR NEXT GREAT FILM STARTS HERE</p>
    <h1>Every film has<br><em>a story.</em></h1>
    <p class="hero-text">Discover movies, explore honest opinions and share what cinema means to you.</p>
    <div class="hero-actions"><a class="btn btn-gold" href="movies.php">Explore movies</a><a class="btn btn-outline" href="register.php">Write a review</a></div>
  </div>
  <div class="hero-art"><div class="film-reel">✦</div><span>THE ART OF<br>THE MOVIE</span></div>
</section>
<div class="section-heading"><div><p class="eyebrow">CURATED FOR YOU</p><h2>Recently added</h2></div><a class="text-link" href="movies.php">View all movies →</a></div>
<section class="movie-grid">
<?php foreach ($featured as $movie): ?>
  <a class="movie-card" href="movie.php?id=<?= (int)$movie['id'] ?>">
    <div class="poster" style="<?= $movie['poster_url'] ? "background-image:url('" . e($movie['poster_url']) . "')" : '' ?>">
      <?php if (!$movie['poster_url']): ?><span><?= e(strtoupper(substr($movie['title'],0,1))) ?></span><?php endif; ?>
      <small><?= e($movie['genre']) ?></small>
    </div>
    <div class="movie-info"><h3><?= e($movie['title']) ?></h3><p><?= e((string)$movie['release_year']) ?> · <?= e($movie['language']) ?></p><div class="rating">★ <?= number_format((float)$movie['avg_rating'],1) ?> <span>(<?= (int)$movie['review_count'] ?> reviews)</span></div></div>
  </a>
<?php endforeach; ?>
<?php if (!$featured): ?><div class="empty">No movies have been added yet. Sign in as an administrator to add the first movie.</div><?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
