<?php
require 'config.php';
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT m.*, COALESCE(AVG(r.rating),0) avg_rating, COUNT(r.id) review_count FROM movies m LEFT JOIN reviews r ON r.movie_id=m.id WHERE m.id=? GROUP BY m.id");
$stmt->execute([$id]); $movie=$stmt->fetch();
if(!$movie){http_response_code(404);exit('Movie not found.');}
$error=''; $success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_login();
 $rating=(int)($_POST['rating']??0); $body=trim($_POST['review']??'');
 if($rating<1||$rating>5||strlen($body)<10){$error='Choose a rating and write at least 10 characters.';}
 else{
  $s=$pdo->prepare("INSERT INTO reviews(user_id,movie_id,rating,review_text) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating),review_text=VALUES(review_text),updated_at=CURRENT_TIMESTAMP");
  $s->execute([$_SESSION['user_id'],$id,$rating,$body]); $success='Your review has been saved.';
 }
}
$reviews=$pdo->prepare("SELECT r.*,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.movie_id=? ORDER BY r.created_at DESC");$reviews->execute([$id]);
$pageTitle=$movie['title']; require 'includes/header.php';
?>
<section class="movie-detail">
<div class="detail-poster" style="<?= $movie['poster_url'] ? "background-image:url('" . e($movie['poster_url']) . "')" : '' ?>"><?php if(!$movie['poster_url']): ?><span><?= e(strtoupper(substr($movie['title'],0,1))) ?></span><?php endif; ?></div>
<div class="detail-copy"><p class="eyebrow"><?= e($movie['genre']) ?> · <?= (int)$movie['release_year'] ?></p><h1><?= e($movie['title']) ?></h1><p class="muted">Directed by <?= e($movie['director']) ?> · <?= e($movie['language']) ?></p><div class="big-rating">★ <?= number_format((float)$movie['avg_rating'],1) ?><small>/ 5 · <?= (int)$movie['review_count'] ?> reviews</small></div><p><?= nl2br(e($movie['description'])) ?></p>
<?php if(is_logged_in()): ?><form class="form-card review-form" method="post"><h2>Write your review</h2><?php if($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?><?php if($success): ?><p class="alert success"><?= e($success) ?></p><?php endif; ?><label>Your rating</label><select name="rating" required><option value="">Choose rating</option><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> / 5 stars</option><?php endfor; ?></select><label>Your review</label><textarea name="review" rows="4" required minlength="10" placeholder="What did you think of this film?"></textarea><button class="btn btn-gold">Publish review</button></form><?php else: ?><p><a class="text-link" href="login.php">Sign in</a> to write a review.</p><?php endif; ?></div>
</section>
<div class="section-heading"><div><p class="eyebrow">COMMUNITY OPINIONS</p><h2>Viewer reviews</h2></div></div>
<section class="review-list"><?php foreach($reviews as $r): ?><article class="review"><div class="review-top"><strong><?= e($r['name']) ?></strong><span class="rating">★ <?= (int)$r['rating'] ?>/5</span></div><p><?= nl2br(e($r['review_text'])) ?></p><small><?= e(date('d M Y',strtotime($r['created_at']))) ?></small></article><?php endforeach; ?><?php if(!$reviews->rowCount()): ?><div class="empty">Be the first to review this movie.</div><?php endif; ?></section>
<?php require 'includes/footer.php'; ?>
