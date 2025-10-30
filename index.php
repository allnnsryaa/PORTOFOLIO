<?php
// index.php
include 'includes/config.php';
include 'includes/header.php';

// Ambil semua project
$stmt = mysqli_prepare($conn, "SELECT id, title, description, image, created_at
FROM projects ORDER BY id DESC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<section class="hero">
  <div class="hero-inner">
    <h2>Hello, i'm Suryaa.</h2>
    <p class="lead">Backend Developer & UI/UX Designer - siswa SMK Hidayah yang ingim menjadi Full Stack Programmer.</p>
  </div>
</section>

<section class="about">
  <div class="about-left">
    <img src="images/1.png" alt="Foto Suryaaa"
class="profile-pic">
    <div class="socials">
      <span>Email: <a
href="mailto:alannnn@gmail.com">alannn@gmail.com</a></span>
      <span>WA: 08123125435</span>
      <span>IG: @zackgerm</span>
      <span>Github: @GAMEBURIK</span>
    </div>
  </div>
  <div class="about-right">
    <h3>About Me</h3>
    <p>Saya Alann siswa SMK Hidayah yang ingin menjadi Programmer Full Stack 
        untuk membimbing negara lebih  maju dengan teknologi canggih yang sedang ingim
        dibuat.</p>
  </div>
</section>

<section class="portfolio">
  <h3 class="section-title">Portfolio</h3>
  <div class="grid">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <article class="card">
        <?php if (!empty($row['image']) && file_exists('assets/images/' .
$row['image'])): ?>
          <div class="card-media">
            <img src="assets/images/<?php echo htmlspecialchars($row['image']);   
?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
          </div>
        <?php else: ?>
          <div class="card-media noimg">
            <span>No Image</span>
          </div>
        <?php endif; ?>
        <div class="card-body">
          <h4><?php echo htmlspecialchars($row['title']); ?></h4>
          <p class="muted"><?php echo
(htmlspecialchars($row['description'])); ?></p>
          <span class="meta"><?php echo htmlspecialchars($row['created_at']);
?></span>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</section>

<section class="contact">
  <h3 class="section-title">Contact Me</h3>
  <p>Jika tertarik bekerja sama atau ingin bertanya, hubungi via email atau WA
yang tercantum di atas.</p>
</section>

<?php
include 'includes/footer.php';
?>


