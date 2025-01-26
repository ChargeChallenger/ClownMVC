<?php
// Функция для загрузки фраз из файла
function loadPhrases($filename)
{
	$phrases = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	return $phrases;
}

// Функция для генерации карточки 5x5
function generateBingoCard($phrases)
{
	$card = [];
	$usedPhrases = [];

	// Перемешиваем фразы
	shuffle($phrases);

	// Выбираем 25 уникальных фраз для карточки
	for ($i = 0; $i < 25; $i++) {
		$card[] = $phrases[$i];
	}

	// Преобразуем массив в матрицу 5x5
	$card = array_chunk($card, 5);
	return $card;
}

// Функция для отображения карточки в HTML
function displayBingoCard($card)
{
	echo '<table border="1" cellpadding="10" cellspacing="0">';
	foreach ($card as $row) {
		echo '<tr>';
		foreach ($row as $phrase) {
			echo '<td>' . htmlspecialchars($phrase) . '</td>';
		}
		echo '</tr>';
	}
	echo '</table>';
}

// Основной код
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['phrases_file'])) {
	$uploadedFile = $_FILES['phrases_file']['tmp_name'];
	$phrases = loadPhrases($uploadedFile);

	if (count($phrases) < 25) {
		die('Недостаточно фраз для создания карточки. Нужно как минимум 25 уникальных фраз.');
	}

	$numPlayers = isset($_POST['num_players']) ? (int)$_POST['num_players'] : 1;

	for ($i = 1; $i <= $numPlayers; $i++) {
		echo "<h2>Карточка игрока $i</h2>";
		$card = generateBingoCard($phrases);
		displayBingoCard($card);
		echo '<br>';
	}
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
	<meta charset="UTF-8">
	<title>Генератор текстовых бинго</title>
</head>

<body>
	<h1>Генератор текстовых бинго</h1>
	<form method="post" enctype="multipart/form-data">
		<label for="phrases_file">Загрузите файл с фразами (каждая фраза на новой строке):</label><br>
		<input type="file" name="phrases_file" id="phrases_file" required><br><br>
		<label for="num_players">Количество игроков:</label><br>
		<input type="number" name="num_players" id="num_players" min="1" value="1" required><br><br>
		<button type="submit">Сгенерировать карточки</button>
	</form>
</body>

</html>