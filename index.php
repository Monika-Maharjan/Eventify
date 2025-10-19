<?php
require 'config.php';
// fetch 6 upcoming events
$stmt = $mysqli->prepare("SELECT e.*, u.name AS organizer_name FROM events e JOIN users u ON e.organizer_id=u.id ORDER BY e.start_datetime ASC LIMIT 6");
$stmt->execute();
$res = $stmt->get_result();
$events_home = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Eventify — Discover & Remember</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-left">
          <h1>Find amazing tech events — <span class="glow">join, create, remember</span></h1>
          <p class="lead">Hackathons, workshops, seminars and exhibitions — discover events near you or host your own. Get reminders so you never miss out.</p>
          <div class="hero-ctas">
            <a class="btn cta-btn" href="events.php">Browse Events</a>
            <button id="openCreate" class="btn ghost">Create Event</button>
          </div>
        </div>
        <div class="hero-right">
          <img src="assets/images/banner.jpg" alt="banner" class="hero-banner">
        </div>
      </div>
    </section>

    <!-- <section class="container featured">
      <h2>Featured Events</h2>
      <div class="cards-grid">
        <?php if(empty($events_home)): ?>
          <p class="muted">No events yet. Organizers can add events from their dashboard.</p>
        <?php endif; ?>
        <?php foreach($events_home as $ev): ?>
          <article class="card">
            <div class="card-media" style="background-image:url('assets/images/<?=htmlspecialchars($ev['image']?:'event_placeholder.jpg')?>')"></div>
            <div class="card-body">
              <span class="tag"><?=htmlspecialchars($ev['category'])?></span>
              <h3><?=htmlspecialchars($ev['title'])?></h3>
              <p class="meta"><?=date('M d, Y H:i', strtotime($ev['start_datetime']))?> • <?=htmlspecialchars($ev['venue']?:'Online')?></p>
              <div class="card-actions">
                <a class="btn small outline" href="view_event.php?id=<?=$ev['id']?>">Details</a>
                <?php if(is_logged_in() && current_user_role()=='participant'): ?>
                  <form action="register_event.php" method="post" style="display:inline">
                    <input type="hidden" name="event_id" value="<?=$ev['id']?>">
                    <button class="btn small primary" type="submit">Participate</button>
                  </form>
                <?php else: ?>
                  <button class="btn small primary open-login-from" data-source="card">Participate</button>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section> -->
  </main>

  <?php include 'includes/modals.php'; ?>

  <?php include 'includes/footer.php' ?? null; // footer optional file ?>

  <script src="assets/js/script.js"></script>
</body>
</html>
