<!DOCTYPE html>
<html>
<head>
  <title>Задания</title>
  <meta charset="utf-8" />
</head>
<body>
<?php
// ===== Задание 1: двухмерный массив и вложенные foreach =====
$days = [
  'ru' => ['Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье'],
  'en' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
];
echo '<h3>Задание 1</h3>';
foreach ($days as $lang => $list) {
  echo "<b>$lang</b><br>";
  foreach ($list as $day) {
    echo $day, '<br>';
  }
}

// ===== Задание 2: элементы больше 3, но меньше 10 =====
$arr = [2, 5, 9, 15, 0, 4];
echo '<h3>Задание 2</h3>';
foreach ($arr as $value) {
  if ($value > 3 && $value < 10) {
    echo $value, '<br>';
  }
}

// ===== Задание 3: поменять местами максимум и минимум =====
$nums = [];
for ($i = 0; $i < 10; $i++) {
  $nums[] = rand(1, 100);
}
echo '<h3>Задание 3</h3>';
echo 'До: ', implode(', ', $nums), '<br>';
$maxKey = array_search(max($nums), $nums);
$minKey = array_search(min($nums), $nums);
$tmp = $nums[$maxKey];
$nums[$maxKey] = $nums[$minKey];
$nums[$minKey] = $tmp;
echo 'После: ', implode(', ', $nums), '<br>';

// ===== Задача 1: строка начинается на 'http://' =====
function startsWithHttp($str)
{
  return strpos($str, 'http://') === 0;
}

// ===== Задача 2: пол по ФИО (по отчеству) =====
function getGender($fio)
{
  $parts = explode(' ', trim($fio));
  $patronymic = mb_strtolower(end($parts)); // отчество — последнее слово
  if (mb_substr($patronymic, -2) == 'ич') {
    return 'мужской';
  } elseif (mb_substr($patronymic, -2) == 'на') {
    return 'женский';
  }
  return 'не определён';
}

// ===== Задача 3: делители числа =====
function getDivisors($n)
{
  $result = [];
  for ($i = 1; $i <= $n; $i++) {
    if ($n % $i == 0) {
      $result[] = $i;
    }
  }
  return $result;
}

echo '<h3>Задача 1</h3>';
var_dump(startsWithHttp('http://site.kz'));
echo '<br>';
var_dump(startsWithHttp('https://site.kz'));

echo '<h3>Задача 2</h3>';
echo getGender('Иванов Иван Иванович'), '<br>';
echo getGender('Иванова Мария Ивановна'), '<br>';

echo '<h3>Задача 3</h3>';
echo implode(', ', getDivisors(12));
?>
</body>
</html>