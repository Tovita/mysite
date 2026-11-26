<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /va/authorization.php");
    exit;
}

$userId = (int)$_SESSION['user']['id'];
require_once "action/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $artist = trim($_POST['artist'] ?? '');
    $genre = trim($_POST['genre'] ?? '');

    if ($artist === '') {
        $artist = 'Неизвестен';
    }

    if (empty($title)) {
        $_SESSION['fail'] = "Введите название трека";
    } else {
        $stmt = $connect->prepare("INSERT INTO tracks (user_id, title, artist, genre) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $userId, $title, $artist, $genre);
        
        if ($stmt->execute()) {
            $_SESSION['ok'] = "Трек «{$title}» успешно добавлен";
        } else {
            $_SESSION['fail'] = "Ошибка базы данных при добавлении";
        }
        $stmt->close();
    }
    
    header("Location: /va/index.php");
    exit;
}

$tracks = [];
$res = mysqli_query($connect, "SELECT title, artist, genre, created_at FROM tracks WHERE user_id = $userId ORDER BY created_at DESC");

if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $tracks[] = $row;
    }
}

$connect->close();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Мои треки</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:Arial,sans-serif;background:#0B0B0B;color:#F5F2ED;min-height:100vh;
        display:flex;align-items:center;justify-content:center;padding:20px}
    .box{background:#161616;border:1px solid #262626;border-radius:12px;padding:32px;
        width:100%;max-width:420px}
    h1{font-size:1.6rem;margin-bottom:24px;text-align:center}
    .field{margin-bottom:16px}
    label{display:block;font-size:.8rem;color:#aaa;margin-bottom:6px}
    input, select{width:100%;padding:11px;background:#111;border:1px solid #262626;
          border-radius:8px;color:#F5F2ED;outline:0}
    input:focus{border-color:#8B0D1A}
    .fail{background:rgba(231,76,60,.12);border:1px solid #e74c3c;color:#ff6b6b;
          padding:12px;border-radius:8px;margin-bottom:16px;text-align:center;font-size:.85rem}
    .ok{background:rgba(46,204,113,.12);border:1px solid #2ecc71;color:#2ecc71;
        padding:12px;border-radius:8px;margin-bottom:16px;text-align:center;font-size:.85rem}
    button{width:100%;padding:13px;background:#8B0D1A;color:#fff;border:0;border-radius:8px;
          font-weight:600;text-transform:uppercase;cursor:pointer}
    .track-item {padding:12px;border:1px solid #262626;border-radius:8px;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;}
    .track-info div:first-child {font-weight:500;}
    .track-info div:last-child {font-size:.8rem;color:#aaa;}
    .track-date {font-size:.7rem;color:#888;white-space:nowrap;}
  </style>
</head>
<body>
  <div class="box">
    <h1>Мои треки</h1>

    <?php if (isset($_SESSION['fail'])): ?>
      <div class="fail"><?= $_SESSION['fail'] ?></div>
      <?php unset($_SESSION['fail']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['ok'])): ?>
      <div class="ok"><?= $_SESSION['ok'] ?></div>
      <?php unset($_SESSION['ok']); ?>
    <?php endif; ?>

    <form method="post" action="index.php" novalidate>
      <div class="field">
        <label>Название трека</label>
        <input type="text" name="title" placeholder="Звезда по имени Солнце" required>
      </div>
      <div class="field">
        <label>Исполнитель)</label>
        <input type="text" name="artist" placeholder="Кино">
      </div>
      <div class="field">
        <label>Жанр</label>
        <select name="genre">
          <option value="">Выберите жанр</option>
          <option>Рок</option>
          <option>Джаз</option>
          <option>Электроника</option>
          <option>Поп</option>
          <option>Хип-хоп</option>
          <option>Классика</option>
        </select>
      </div>
      <button type="submit">Добавить трек</button>
    </form>

    <div style="margin-top: 32px;">
      <?php if (empty($tracks)): ?>
        <div style="text-align:center;color:#888;padding:20px;">Треков пока нет</div>
      <?php else: ?>
        <?php foreach ($tracks as $track): ?>
          <div class="track-item">
            <div class="track-info">
              <div><?= htmlspecialchars($track['title']) ?></div>
              <div>
                <?= htmlspecialchars($track['artist']) ?>
                <?php if (!empty($track['genre'])): ?>
                  • <?= htmlspecialchars($track['genre']) ?>
                <?php endif; ?>
              </div>
            </div>
            <div class="track-date">
              <?= date('d.m.Y', strtotime($track['created_at'])) ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</body>
</html>