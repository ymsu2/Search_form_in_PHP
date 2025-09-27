<?php
header('Content-Type: text/html; charset=utf-8');
date_default_timezone_set('Europe/Moscow');
mb_internal_encoding("UTF-8");
$text = 'Есть длинный текст и есть форма поиска по этому тексту. При вводе слова в форму поиска необходимо найти все упоминания этого слова в тексте и выделить (подсветить желтым фоном). В случае, если указываются 2 слова, то каждое должно искаться индивидуально, если словосочетание указывается в кавычках, то ищется как единое словосочетание.
Если задача решена, то можно (по желанию) усложнить:
помимо грубого (точного) поиска так же должно находить слова с разными окончаниями (с учетом словоформ): пиво, пива, пивом...';
if (isset($_GET["word"])) {
   $text = highlight(trim($_GET["word"]), $text);
}
function highlight($needle, $haystack){
    $ind = mb_stripos($haystack, $needle);
    $len = mb_strlen($needle);
    if($ind !== false){
        return mb_substr($haystack, 0, $ind) . '<span style="background:yellow">' . mb_substr($haystack, $ind, $len) . '</span>' .
            highlight($needle, mb_substr($haystack, $ind + $len));
    } else return $haystack;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
   <meta charset="UTF-8">
   <title>Поиск</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<style>
    h1 {margin-bottom: 18px; text-align: center; font-size: 24px; font-family: "Serif Italic", Georgia, Serif;}
    div {margin: 10px; padding: 2px; text-align: justify;}
    .form-b {margin: auto; width: 600px;  border: 3px solid green; padding: 10px;}
    .form-field { display: flex; flex-direction: column; padding: 10px;}
    .button-b {margin: 0 auto; display: block; padding: 1em; width: 100%;}
   label:hover {background: #ccc;}
</style>
</head>
<body>
<h1>Поисковая форма</h1>
<form class="form-b" method="get" enctype="multipart/form-data">
  <div class="form-field">
   <label for="article_title">найти</label>
   <input id="word" name="word" type="text" placeholder="text" required>
  </div>
  <div class="form-field">
   <button class="button-b" type="submit">поиск</button>
  </div>
</form>
<div><? echo $text;?></div>
</body>
</html>