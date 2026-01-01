<?php

$mail_list = array(
	"test1@yahoo.co.jp",
	"test2@yahoo.co.jp",
	"test3@yahoo.co.jp",
	"test4@yahoo.co.jp",
	"test5@yahoo.co.jp",
	);

if(isset($_GET['submit'])) {

	$num = $_GET['num'];

	foreach ($mail_list as $key => $value) {

		/*この実行は危険
		for($i = 0; $i < $num; $i++) {
			mb_language("Japanese");
			mb_internal_encoding("UTF-8");

			$to      = $value;
			$subject = $_GET['title'].$i;
			$message = $_GET['desc'].$i;
			$headers = 'sample';

			mb_send_mail($to, $subject, $message, $header);
		}
		*/
	}

	for($i = 0; $i < $num; $i++) {
		mb_language("Japanese");
		mb_internal_encoding("UTF-8");

		$to      = $_GET['mail'];
		$subject = $_GET['title'].$i;
		$message = $_GET['desc'].$i;
		$headers = 'sample';

		mb_send_mail($to, $subject, $message, $headers);

	}

}
?>
<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="content-language" content="ja">
	<meta charset="UTF-8">
	<meta name="robots" content="noindex,nofollow">
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="">
	<title></title>
	<link rel="stylesheet" href="" />
	<script type="text/javascript" src=""></script>
</head>
<header class="">

</header>
<body>
	<header class="">

	</header>
	<article>
	<form action="" method="get">
		<table>
			<caption>メール大量送信ツール</caption>
			<tbody>
				<tr>
					<td>送信先</td>
					<td><input type="mail" name="mail" value= <?php if(isset($_GET['mail'])) { echo $_GET['mail']; } ?> ></td>
				</tr>
				<tr>
					<td>タイトル</td>
					<td><input type="text" name="title" value=<?php if(isset($_GET['title'])) { echo $_GET['title']; } ?> ></td>
				</tr>
				<tr>
					<td>本文</td>
					<td><textarea name="desc" rows="4"><?php if(isset($_GET['desc'])) { echo $_GET['desc']; } ?></textarea></td>
				</tr>
				<tr>
					<td>送信回数</td>
					<td><input type="text" name="num" value=<?php if(isset($_GET['num'])) { echo $_GET['num']; } ?> ></td>
				</tr>

				<tr>
					<td colspan="2">
					<center>
					<input type="submit" name="submit" value="送信">
					</center>
					</td>
				</tr>
			</tbody>
		</table>
	</form>
	</article>
</body>
<footer>
	<nav>
	</nav>
</footer>
</html>
