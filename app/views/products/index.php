<?php include __DIR__ . "/../layout/header.php"; ?>
<h1 class="mb-4">فروشگاه قهوه</h1>
<div class="row">
  <?php foreach ($products as $row): ?>
    <div class="col-md-4">
      <div class="card mb-4">
  <img src="images/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
          <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
          <p class="text-success fw-bold"><?= number_format($row['price']) ?> تومان</p>
          <a href="index.php?controller=product&action=show&id=<?= $row['id'] ?>" class="btn btn-outline-secondary">مشاهده</a>
          <a href="index.php?controller=cart&action=add&id=<?= $row['id'] ?>" class="btn btn-primary">افزودن به سبد</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . "/../layout/footer.php"; ?>