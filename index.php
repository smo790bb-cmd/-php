<?php
$page = $_GET['page'] ?? 'home';
$allowed = ['home','basics','arrays','forms','validation','multivalue','classes'];
if (!in_array($page, $allowed, true)) $page = 'home';
function active($current, $target) { return $current === $target ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Learning Hub</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">PHP</span><span>Learning Hub<small>Web Design Development</small></span></a>
  <button class="menu-toggle" onclick="document.querySelector('.nav').classList.toggle('show')">☰</button>
  <nav class="nav">
    <a class="<?=active($page,'home')?>" href="index.php">Home</a>
    <a class="<?=active($page,'basics')?>" href="?page=basics">PHP Basics</a>
    <a class="<?=active($page,'arrays')?>" href="?page=arrays">Arrays</a>
    <a class="<?=active($page,'classes')?>" href="?page=classes">Classes</a>
    <a class="<?=active($page,'forms')?>" href="?page=forms">Forms</a>
    <a class="<?=active($page,'multivalue')?>" href="?page=multivalue">Multi-value</a>
    <a class="<?=active($page,'validation')?>" href="?page=validation">Validation</a>
  </nav>
</header>
<main class="container">
<?php if ($page === 'home'): ?>
  <section class="hero">
    <div>
      <p class="eyebrow">PRACTICAL PHP COURSE PROJECT</p>
      <h1>Learn PHP by <span>building examples.</span></h1>
      <p class="lead">A practical learning website that brings together the PHP topics in your lecture files: variables, data types, arrays, classes, forms, multi-value fields and validation.</p>
      <a class="btn" href="?page=basics">Start learning <span>→</span></a>
    </div>
    <div class="hero-card"><div class="code-dots">● ● ●</div><pre><span class="pink">&lt;?php</span>
$name = <span class="green">"Student"</span>;
$hours = <span class="orange">150</span>;
$price = <span class="orange">0.50</span>;

<span class="blue">echo</span> $name;
<span class="pink">?&gt;</span></pre><div class="terminal">Output: Student</div></div>
  </section>
  <section class="section-head"><p class="eyebrow">COURSE CONTENT</p><h2>Explore the topics</h2><p>Choose a topic to view explanations and run the practical examples.</p></section>
  <div class="cards">
    <a class="topic-card" href="?page=basics"><span class="topic-icon">01</span><h3>PHP Basics</h3><p>Syntax, echo, variables, comments, data types, strings and constants.</p><b>Open lesson →</b></a>
    <a class="topic-card" href="?page=arrays"><span class="topic-icon">02</span><h3>PHP Arrays</h3><p>Indexed and associative arrays, loops and sorting functions.</p><b>Open lesson →</b></a>
    <a class="topic-card" href="?page=classes"><span class="topic-icon">03</span><h3>Classes & Objects</h3><p>Properties, constructors, methods, calculator and electricity bill.</p><b>Open lesson →</b></a>
    <a class="topic-card" href="?page=forms"><span class="topic-icon">04</span><h3>Form Handling</h3><p>HTML forms, action, GET and POST with PHP processing.</p><b>Open lesson →</b></a>
    <a class="topic-card" href="?page=multivalue"><span class="topic-icon">05</span><h3>Multi-value Fields</h3><p>Radio buttons, multiple select menus and checkboxes.</p><b>Open lesson →</b></a>
    <a class="topic-card" href="?page=validation"><span class="topic-icon">06</span><h3>Form Validation</h3><p>preg_match(), filter_var() and student registration checks.</p><b>Open lesson →</b></a>
  </div>
  <section class="note"><strong>Ahmed Majed Hamed<br>DR:Zina Sadeq <br>3rd Cyber Security – B2</strong>
<?php elseif ($page === 'basics'): ?>
  <p class="eyebrow">LESSON 01</p><h1>PHP Basics</h1><p class="lead">PHP scripts begin with <code>&lt;?php</code> and can display output using <code>echo</code>.</p>
  <div class="two-col">
    <section class="panel"><h2>Variables & data types</h2><p>PHP variables start with <code>$</code>. Common data types include integer, float, string, boolean, array and NULL.</p>
<pre><span class="pink">&lt;?php</span>
<span class="comment">// Variables and data types</span>
$age = <span class="orange">20</span>;          <span class="comment">// Integer</span>
$price = <span class="orange">19.99</span>;     <span class="comment">// Float</span>
$name = <span class="green">"Ali"</span>;       <span class="comment">// String</span>
$isStudent = <span class="blue">true</span>;  <span class="comment">// Boolean</span>
$colors = <span class="blue">array</span>(<span class="green">"Red"</span>, <span class="green">"Green"</span>);
$nothing = <span class="blue">null</span>;

<span class="blue">echo</span> <span class="green">"Name: $name&lt;br&gt;"</span>;
<span class="blue">var_dump</span>($price);
<span class="pink">?&gt;</span></pre></section>
    <section class="panel"><h2>Try the example</h2><form method="post" class="demo-form">
      <label>Your name</label><input name="demo_name" value="<?=htmlspecialchars($_POST['demo_name'] ?? 'Ali')?>">
      <label>Your age</label><input type="number" name="demo_age" value="<?=htmlspecialchars($_POST['demo_age'] ?? '20')?>">
      <button class="btn" name="run_basics">Run PHP example</button>
    </form>
    <?php if(isset($_POST['run_basics'])): ?>
      <div class="result"><b>Output</b><p>Name: <?=htmlspecialchars($_POST['demo_name'] ?? '')?></p><p>Age: <?=htmlspecialchars($_POST['demo_age'] ?? '')?></p><small>Values were received by PHP using POST.</small></div>
    <?php endif; ?>
    <h3>Comments</h3><p><code>//</code> or <code>#</code> for a single line; <code>/* ... */</code> for multiple lines.</p>
    <h3>Quotes</h3><p>Double quotes interpret variables; single quotes print variable names literally.</p></section>
  </div>
  <section class="panel"><h2>Constants and strings</h2><pre><span class="pink">&lt;?php</span>
<span class="blue">define</span>(<span class="green">"SITE_NAME"</span>, <span class="green">"PHP Learning Hub"</span>);
$text = <span class="green">"Welcome"</span>;
<span class="blue">echo</span> SITE_NAME . <span class="green">" - "</span> . $text;
<span class="pink">?&gt;</span></pre></section>
<?php elseif ($page === 'arrays'): ?>
  <p class="eyebrow">LESSON 02</p><h1>PHP Arrays</h1><p class="lead">An array stores multiple values. Use <code>for</code> or <code>foreach</code> to read its elements.</p>
  <div class="two-col">
    <section class="panel"><h2>Indexed array</h2><pre><span class="pink">&lt;?php</span>
$cars = <span class="blue">array</span>(<span class="green">"Toyota"</span>, <span class="green">"BMW"</span>, <span class="green">"Honda"</span>, <span class="green">"Ford"</span>);

<span class="blue">for</span> ($i = <span class="orange">0</span>; $i &lt; <span class="blue">count</span>($cars); $i++) {
    <span class="blue">echo</span> $cars[$i] . <span class="green">"&lt;br&gt;"</span>;
}

<span class="blue">foreach</span> ($cars <span class="blue">as</span> $car) {
    <span class="blue">echo</span> $car . <span class="green">"&lt;br&gt;"</span>;
}
<span class="pink">?&gt;</span></pre></section>
    <section class="panel"><h2>Associative array</h2><pre><span class="pink">&lt;?php</span>
$age = <span class="blue">array</span>(
  <span class="green">"Peter"</span> =&gt; <span class="orange">35</span>,
  <span class="green">"Ben"</span> =&gt; <span class="orange">37</span>,
  <span class="green">"Joe"</span> =&gt; <span class="orange">43</span>
);
<span class="blue">foreach</span> ($age <span class="blue">as</span> $key =&gt; $value) {
  <span class="blue">echo</span> <span class="green">"Key = $key, Value = $value"</span>;
}
<span class="pink">?&gt;</span></pre></section>
  </div>
  <section class="panel"><h2>Live sorting demonstration</h2>
  <?php $cars = ["Toyota","BMW","Honda","Ford"]; ?>
  <div class="sort-grid">
    <?php $a=$cars; sort($a); ?><div class="result"><b>Ascending — sort()</b><p><?=implode(" · ",$a)?></p></div>
    <?php $a=$cars; rsort($a); ?><div class="result"><b>Descending — rsort()</b><p><?=implode(" · ",$a)?></p></div>
  </div>
  <p>Associative sorting: <code>asort()</code> values ascending, <code>arsort()</code> values descending, <code>ksort()</code> keys ascending, <code>krsort()</code> keys descending.</p>
  <?php $scores=["Peter"=>35,"Ben"=>37,"Joe"=>43,"Sara"=>30]; $a=$scores; asort($a); ?>
  <div class="table-wrap"><table><tr><th>Name</th><th>Age</th></tr><?php foreach($a as $k=>$v): ?><tr><td><?=htmlspecialchars($k)?></td><td><?=$v?></td></tr><?php endforeach; ?></table></div>
  </section>
<?php elseif ($page === 'classes'): ?>
  <p class="eyebrow">LESSON 03</p><h1>Classes & Objects</h1><p class="lead">A class is a blueprint containing properties and methods. A constructor runs when an object is created.</p>
  <section class="panel"><h2>Electricity bill calculator</h2><p>Based on the lecture example: 150 hours × 0.50 per hour = 75.00.</p>
<pre><span class="pink">&lt;?php</span>
<span class="blue">class</span> ElectricityBill {
    <span class="blue">public</span> $hoursUsed;
    <span class="blue">public</span> $pricePerHour;

    <span class="blue">function</span> __construct($hours, $price) {
        $this-&gt;hoursUsed = $hours;
        $this-&gt;pricePerHour = $price;
    }

    <span class="blue">function</span> calculateBill() {
        <span class="blue">return</span> $this-&gt;hoursUsed * $this-&gt;pricePerHour;
    }
}
$myBill = <span class="blue">new</span> ElectricityBill(<span class="orange">150</span>, <span class="orange">0.50</span>);
<span class="blue">echo</span> $myBill-&gt;calculateBill();
<span class="pink">?&gt;</span></pre>
  <form method="post" class="demo-form inline-form"><div><label>Hours used</label><input type="number" min="0" step="1" name="hours" value="<?=htmlspecialchars($_POST['hours'] ?? '150')?>"></div><div><label>Price per hour</label><input type="number" min="0" step="0.01" name="rate" value="<?=htmlspecialchars($_POST['rate'] ?? '0.50')?>"></div><button class="btn" name="calc_bill">Calculate bill</button></form>
  <?php if(isset($_POST['calc_bill'])): $h=max(0,(float)($_POST['hours']??0)); $r=max(0,(float)($_POST['rate']??0)); ?><div class="result"><b>Total electricity bill</b><strong class="big-number"><?=number_format($h*$r,2)?></strong></div><?php endif; ?>
  </section>
  <section class="panel"><h2>Calculator class concept</h2><p>The same structure can be used to create a <code>Calculator</code> class with a constructor and methods such as add, subtract, multiply and divide.</p></section>
<?php elseif ($page === 'forms'): ?>
  <p class="eyebrow">LESSON 04</p><h1>Form Handling</h1><p class="lead">An HTML form collects information and sends it to a PHP script using GET or POST.</p>
  <div class="two-col">
    <section class="panel"><h2>HTML form structure</h2><pre>&lt;form action="process.php" method="post"&gt;
  Name: &lt;input type="text" name="student_name"&gt;
  Age: &lt;input type="number" name="student_age"&gt;
  Email: &lt;input type="email" name="student_email"&gt;
  &lt;input type="submit" value="Submit"&gt;
&lt;/form&gt;</pre><p><code>action</code> specifies the destination file. <code>method</code> specifies how data is sent. POST does not put submitted values in the URL.</p></section>
    <section class="panel"><h2>Try a form</h2><form method="post" class="demo-form">
      <label>Name</label><input name="student_name" required>
      <label>Age</label><input type="number" name="student_age" required>
      <label>Email</label><input type="email" name="student_email" required>
      <button class="btn" name="send_student">Submit</button>
    </form>
    <?php if(isset($_POST['send_student'])): ?><div class="result"><b>Form Data Received</b><p>Name: <?=htmlspecialchars($_POST['student_name'])?></p><p>Age: <?=htmlspecialchars($_POST['student_age'])?></p><p>Email: <?=htmlspecialchars($_POST['student_email'])?></p></div><?php endif; ?></section>
  </div>
<?php elseif ($page === 'multivalue'): ?>
  <p class="eyebrow">LESSON 05</p><h1>Multi-value Fields</h1><p class="lead">Radio buttons allow one choice. Checkboxes and a multiple select list can send multiple values to PHP.</p>
  <div class="two-col">
    <section class="panel"><h2>Choose one sport — Radio</h2><form method="post" class="demo-form">
      <?php foreach(['football'=>'Football','basketball'=>'Basketball','tennis'=>'Tennis'] as $v=>$label): ?><label class="choice"><input type="radio" name="sport" value="<?=$v?>"> <?=$label?></label><?php endforeach; ?>
      <button class="btn" name="send_sport">Submit sport</button>
    </form>
    <?php if(isset($_POST['send_sport'])): ?><div class="result"><?=empty($_POST['sport'])?'Please choose a sport.':'Your favorite sport is: '.htmlspecialchars($_POST['sport'])?></div><?php endif; ?></section>
    <section class="panel"><h2>Choose multiple hobbies — Checkboxes</h2><form method="post" class="demo-form">
      <?php foreach(['Reading','Traveling','Sports','Music'] as $h): ?><label class="choice"><input type="checkbox" name="hobby[]" value="<?=$h?>"> <?=$h?></label><?php endforeach; ?>
      <button class="btn" name="send_hobbies">Submit hobbies</button>
    </form>
    <?php if(isset($_POST['send_hobbies'])): ?><div class="result"><b>Your selected hobbies:</b><?php if(empty($_POST['hobby'])) echo '<p>Please choose at least one hobby.</p>'; else foreach($_POST['hobby'] as $h) echo '<p>• '.htmlspecialchars($h).'</p>'; ?></div><?php endif; ?></section>
  </div>
  <section class="panel"><h2>Select multiple programming languages</h2><form method="post" class="demo-form">
    <label>Languages</label><select name="language[]" multiple size="5"><?php foreach(['Python','Java','PHP','C++'] as $lang): ?><option value="<?=$lang?>"><?=$lang?></option><?php endforeach; ?></select>
    <button class="btn" name="send_languages">Submit languages</button>
  </form>
  <?php if(isset($_POST['send_languages'])): ?><div class="result"><?php if(empty($_POST['language'])) echo 'Please select at least one language.'; else echo 'You selected: '.htmlspecialchars(implode(', ',$_POST['language'])); ?></div><?php endif; ?>
  <p>For multiple values, the input name ends with square brackets <code>[]</code>, so PHP receives an array.</p></section>
<?php elseif ($page === 'validation'): ?>
  <p class="eyebrow">LESSON 06</p><h1>Form Validation</h1><p class="lead">Validate submitted information with <code>preg_match()</code> and <code>filter_var()</code>.</p>
  <section class="panel"><h2>Student registration form</h2>
  <?php
  $errors=[]; $success=false;
  if(isset($_POST['register'])) {
    $username=trim($_POST['username']??''); $email=trim($_POST['email']??'');
    $age=trim($_POST['age']??''); $phone=trim($_POST['phone']??'');
    $address=trim($_POST['address']??''); $gender=$_POST['gender']??'';
    if($username==='') $errors[]='Username must not be empty.';
    elseif(strlen($username)<3) $errors[]='Username must be at least 3 characters.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Invalid email address.';
    if(!preg_match('/^[0-9]{1,3}$/',$age)) $errors[]='Age must contain 1 to 3 digits.';
    if(!preg_match('/^[0-9]+$/',$phone)) $errors[]='Phone must contain only numbers.';
    if(!preg_match('/^[A-Za-z0-9][A-Za-z0-9 ]*$/',$address)) $errors[]='Address must start with letters or numbers and may contain spaces.';
    if($gender==='') $errors[]='Please select your gender.';
    if(!$errors) $success=true;
  }
  ?>
  <form method="post" class="registration-form">
    <div class="form-grid">
      <div><label>Username</label><input name="username" value="<?=htmlspecialchars($_POST['username']??'')?>" required></div>
      <div><label>Email</label><input type="email" name="email" value="<?=htmlspecialchars($_POST['email']??'')?>" required></div>
      <div><label>Age</label><input name="age" value="<?=htmlspecialchars($_POST['age']??'')?>" required></div>
      <div><label>Phone</label><input name="phone" value="<?=htmlspecialchars($_POST['phone']??'')?>" required></div>
      <div class="full"><label>Address</label><input name="address" value="<?=htmlspecialchars($_POST['address']??'')?>" required></div>
      <div class="full"><label>Gender</label><label class="choice inline"><input type="radio" name="gender" value="Male" <?=($_POST['gender']??'')==='Male'?'checked':''?>> Male</label><label class="choice inline"><input type="radio" name="gender" value="Female" <?=($_POST['gender']??'')==='Female'?'checked':''?>> Female</label></div>
    </div>
    <button class="btn" name="register">Register</button>
  </form>
  <?php if(isset($_POST['register'])): ?>
    <?php if($success): ?><div class="result success"><b>Registration successful!</b><p>Welcome, <?=htmlspecialchars($username)?>.</p></div>
    <?php else: ?><div class="result error"><b>Please correct these errors:</b><ul><?php foreach($errors as $e): ?><li><?=htmlspecialchars($e)?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <?php endif; ?>
  </section>
  <div class="two-col">
    <section class="panel"><h2>Regular expression examples</h2><ul class="clean-list"><li><code>/PHP/</code> — find PHP in text.</li><li><code>/[0-9]/</code> — find a digit.</li><li><code>/^c/</code> — text starts with c.</li><li><code>/txt$/</code> — text ends with txt.</li><li><code>/^[0-9]{3}-[0-9]{3}-[0-9]{4}$/</code> — phone format.</li></ul></section>
    <section class="panel"><h2>filter_var() examples</h2><ul class="clean-list"><li><code>FILTER_DEFAULT</code> — no filtering.</li><li><code>FILTER_VALIDATE_EMAIL</code> — validate email.</li><li><code>FILTER_VALIDATE_URL</code> — validate website URL.</li></ul></section>
  </div>
<?php endif; ?>
</main>
<footer><div class="container footer-inner"><div><b>PHP Learning Hub</b><p>Practical examples for PHP and Web Design Development.</p></div><span>Course practice project · PHP + HTML + CSS</span></div></footer>
</body>
</html>
