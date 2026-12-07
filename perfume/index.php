<?php
require_once "includes/functions.php";

// متغيرات الموقع
$siteName = "عطرِك على مزاجِك";
$year = date("Y");
$greeting = get_greeting((int) date("G"));

$moods = ["calm" => "هادئ", "energetic" => "نشيط", "bold" => "واثق وجريء", "romantic" => "رومانسي"];
$occasions = ["daily" => "استخدام يومي", "work" => "عمل أو لقاء", "gala" => "مناسبة خاصة"];

$errors = [];
$rec = null;
$userName = "";
$mood = "";
$occasion = "";
$budget = "";

// استقبال بيانات النموذج ومعالجتها
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userName = clean_input($_POST["user_name"] ?? "");
    $mood = $_POST["mood"] ?? "";
    $occasion = $_POST["occasion"] ?? "";
    $budget = (int) ($_POST["budget"] ?? 0);

    if ($userName === "") {
        $errors[] = "اكتبي اسمك.";
    }
    if (!array_key_exists($mood, $moods)) {
        $errors[] = "اختاري مزاجك.";
    }
    if (!array_key_exists($occasion, $occasions)) {
        $errors[] = "اختاري المناسبة.";
    }
    if ($budget < 50 || $budget > 5000) {
        $errors[] = "الميزانية بين 50 و 5000 ريال.";
    }
    if (empty($errors)) {
        $rec = buildPerfumeRecommendation($mood, $occasion, $budget);
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $siteName; ?></title>
<meta name="description" content="اكتشفي العطر المناسب لمزاجك ومناسبتك وميزانيتك.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="nav">
  <div class="wrap nav-in">
    <a class="logo" href="#top">عطرِك</a>
    <nav>
      <a href="#about">عن الفكرة</a>
      <a href="#families">العائلات العطرية</a>
      <a href="#how">كيف نرشّح</a>
      <a href="#finder" class="nav-cta">اكتشفي عطرك</a>
    </nav>
  </div>
</header>

<section class="hero" id="top">
  <div class="wrap hero-in">
    <div class="hero-text">
      <p class="eyebrow"><?php echo $greeting; ?></p>
      <h1>عطرِك <em>على مزاجِك</em></h1>
      <p class="lead">أخبرينا بمزاجك ومناسبتك وميزانيتك، ونرشّح لك عطراً يشبهك، مع نوتاته وتركيزه وسعره التقديري.</p>
      <a href="#finder" class="btn">ابدئي الآن</a>
    </div>
    <div class="hero-img"><img src="images/hero.jpg" alt="زجاجة عطر فاخرة بجانب الورد" width="480" height="600"></div>
  </div>
</section>

<section class="about wrap" id="about">
  <p class="eyebrow">عن الفكرة</p>
  <h2>العطر توقيعك الذي لا يُرى</h2>
  <p class="center-text">في الثقافة السعودية للعطر مكانة خاصة، من دهن العود إلى الورد الطائفي. يساعدك هذا الموقع على اختيار عطر يناسب حالتك ومناسبتك، بدل الحيرة أمام رفوف لا تنتهي.</p>
  <div class="stats">
    <?php
    $stats = ["4" => "عائلات عطرية", "3" => "أنواع تركيز", "12" => "ترشيحاً ممكناً"];
    foreach ($stats as $num => $label) {
        echo "<div><strong>$num</strong><span>$label</span></div>";
    }
    ?>
  </div>
</section>

<section class="families" id="families">
  <div class="wrap">
    <p class="eyebrow">العائلات العطرية</p>
    <h2>أربعة أمزجة، أربع حكايات</h2>
    <div class="cards">
      <?php
      $families = [
          ["calm", "همس السكون", "عود أبيض ومسك ناعم"],
          ["energetic", "إشراقة الصباح", "حمضيات وزهر البرتقال"],
          ["bold", "حضور الليل", "عنبر دافئ وورد طائفي"],
          ["romantic", "ندى الورد", "فانيليا وياسمين"],
      ];
      foreach ($families as $f) {
          print "<article class='card'><img src='images/{$f[0]}.jpg' alt='{$f[1]}' loading='lazy' width='400' height='500'><div><span>{$moods[$f[0]]}</span><h3>{$f[1]}</h3><p>{$f[2]}</p></div></article>";
      }
      ?>
    </div>
  </div>
</section>

<section class="how wrap" id="how">
  <p class="eyebrow">كيف نرشّح</p>
  <h2>ثلاث خطوات بسيطة</h2>
  <div class="steps">
    <div><b>١</b><h3>المزاج</h3><p>يحدد العائلة العطرية والسعر الأساسي.</p></div>
    <div><b>٢</b><h3>المناسبة</h3><p>تحدد التركيز: يومي، متوازن، أو مركّز للمساء.</p></div>
    <div><b>٣</b><h3>الميزانية</h3><p>نقارنها بالسعر ونخبرك إن كان مناسباً لك.</p></div>
  </div>
</section>

<section class="finder" id="finder">
  <div class="wrap finder-in">
    <div class="finder-head">
      <p class="eyebrow">مستشارة العطور</p>
      <h2>اكتشفي عطرك</h2>
      <p>املئي البيانات واضغطي على زر الترشيح.</p>
    </div>
    <form method="post" action="#finder" class="form">
      <label>الاسم
        <input type="text" name="user_name" value="<?php echo $userName; ?>" placeholder="مثال: سارة" required>
      </label>
      <label>مزاجك اليوم
        <select name="mood" required>
          <option value="">اختاري</option>
          <?php foreach ($moods as $k => $v): ?>
            <option value="<?php echo $k; ?>" <?php if ($mood === $k) echo "selected"; ?>><?php echo $v; ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>المناسبة
        <select name="occasion" required>
          <option value="">اختاري</option>
          <?php foreach ($occasions as $k => $v): ?>
            <option value="<?php echo $k; ?>" <?php if ($occasion === $k) echo "selected"; ?>><?php echo $v; ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>الميزانية (ريال)
        <input type="number" name="budget" min="50" max="5000" value="<?php echo $budget; ?>" placeholder="300" required>
      </label>
      <button type="submit" class="btn">رشّحي لي عطري</button>
    </form>

    <?php if (!empty($errors)): ?>
      <div class="alert">
        <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
      </div>
    <?php elseif ($rec): ?>
      <div class="result">
        <img src="<?php echo $rec['image']; ?>" alt="<?php echo $rec['title']; ?>" width="400" height="500">
        <div class="result-body">
          <p class="eyebrow">ترشيحك الخاص يا <?php echo $userName; ?></p>
          <h3><?php echo $rec['title']; ?></h3>
          <p class="edition"><?php echo $rec['edition']; ?></p>
          <dl>
            <dt>النوتات العطرية</dt><dd><?php echo $rec['family']; ?></dd>
            <dt>الأجواء</dt><dd><?php echo $rec['note']; ?></dd>
            <dt>السعر التقديري</dt><dd><?php echo $rec['price']; ?> ريال</dd>
          </dl>
          <p class="budget <?php echo $rec['fits'] ? 'ok' : 'over'; ?>"><?php echo $rec['budgetStatus']; ?></p>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<footer class="foot">
  <div class="wrap">
    <a class="logo" href="#top">عطرِك</a>
    <p>&copy; <?php echo $year . " " . $siteName; ?>. مشروع مقرر برمجة الإنترنت.</p>
  </div>
</footer>
</body>
</html>
