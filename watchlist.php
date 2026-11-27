<?php
require 'config.php';require_login();
if(isset($_GET['add'])){$s=$pdo->prepare("INSERT IGNORE INTO watchlist(user_id,movie_id) VALUES(?,?)");$s->execute([$_SESSION['user_id'],(int)$_GET['add']]);header('Location: watchlist.php');exit;}
if(isset($_GET['remove'])){$s=$pdo->prepare("DELETE FROM watchlist WHERE user_id=? AND movie_id=?");$s->execute([$_SESSION['user_id'],(int)$_GET['remove']]);header('Location: watchlist.php');exit;}
$s=$pdo->prepare("SELECT m.* FROM movies m JOIN watchlist w ON w.movie_id=m.id WHERE w.user_id=? ORDER BY w.created_at DESC");$s->execute([$_SESSION['user_id']]);$movies=$s->fetchAll();$pageTitle='Watchlist';require 'includes/header.php';
?>
<section class="page-intro"><p class="eyebrow">YOUR PERSONAL COLLECTION</p><h1>My watchlist</h1><p>Keep track of films you want to watch.</p></section><section class="movie-grid"><?php foreach($movies as $m): ?><div class="movie-card"><a href="movie.php?id=<?= (int)$m['id'] ?>"><div class="poster" style="<?= $m['poster_url'] ? "background-image:url('" . e($m['poster_url']) . "')" : '' ?>"><span><?= e(strtoupper(substr($m['title'],0,1))) ?></span></div></a><div class="movie-info"><h3><?= e($m['title']) ?></h3><a class="text-link" href="watchlist.php?remove=<?= (int)$m['id'] ?>">Remove</a></div></div><?php endforeach; ?><?php if(!$movies): ?><div class="empty">Your watchlist is empty. Browse movies to add one.</div><?php endif; ?></section>
<?php require 'includes/footer.php'; ?>
