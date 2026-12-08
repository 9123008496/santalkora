<!DOCTYPE html>
<html lang="en">
<head>
<title>HTML Layout - Flexbox</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
* {box-sizing: border-box;}
body {font-family: Arial, Helvetica, sans-serif;}

/* header */
header {
  background-color: #666;
  padding: 20px;
  text-align: center;
  color: white;
}

header h1 {
  font-size: 2.5rem;
}

/* Container for flexboxes */
section {
  display: flex;
}

/* navigation menu */
nav {
  flex: 1;
  background-color: #ccc;
  padding: 15px;
}

/* Style list inside nav menu */
nav ul {
  list-style-type: none;
  padding: 0;
}

/* Style the content */
article {
  flex: 4;
  background-color: #f1f1f1;
  padding: 15px;
}

article h2 {
  font-size: 2rem;
}

/* Style the footer */
footer {
  background-color: #888;
  padding: 10px;
  text-align: center;
  color: white;
}

/* Responsive layout - makes the menu and the content sit on top of each other instead of next to each other */
@media (max-width: 600px) {
  section {
    flex-direction: column;
  }
}
</style>
</head>
<body>

<h2>Small Story of Birsa</h2>


<header><h1>বিরসা মুন্ডা</h1></header>

<section>
  <nav>
    <ul>
      <li><a href="#">Sidhu-Kanhu</a></li>
      <li><a href="#">Tilka Majhi</a></li>
      <li><a href="#">Chand Bhairab</a></li>
    </ul>
  </nav>
  
  <article>
    <h2>বিরসা মুন্ডা</h2>
    <p>দিকু জাতি দুকু দাসা আতুতান দিসুম…’
জমিদারের অত্যাচারে মানুষের উপর অবিচারে দেশ উত্থালপাথাল
চলো নিই ধনুক আর তির আর কুড়োল
আজ আমাদের কাছে জীবনের চেয়ে মরণ প্রিয়
বিরসা ভগবান আমাদের নেতা
আমাদের জন্য সে ধরায় নেমেছে আজ
তৃণ, তির ও তরোয়াল নিয়ে তৈরি হই চলো
আমরা জমায়েত হব ডোমবারি পাহাড়ে
ধরতিআবা সেখানে কথা বলছে
বানরের ভয় করি না আমরা
জমিদার মহাজন দোকানি বিদেশিদের ছেড়ে দেব না
তারা আমাদের জমি দখল করেছে৷
আমাদের খুঁটকাট্টি হক ছেড়ে দেব না
চিতাবাঘ আর সাপের সঙ্গে লড়ে হাসিল-করা জমি
সেই সুফলা জমি ওরা কেড়ে নিয়েছে৷৷
    <p></p>
  </article>
</section>

<footer><p>© 2026 santalkora</p></footer>

</body>
</html>
