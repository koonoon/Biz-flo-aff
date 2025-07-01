<!DOCTYPE html>
<html lang="en">
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Meta -->
		<meta name="description" content="현명한 쇼핑! 쿠팡, 지마켓 쇼핑 리워드 받자!!">
		<meta name="author" content="Bizflo">

		<title><?= isset($title) ? $title : 'Bizflo' ?></title>

		<link rel="icon" href="/img/favicon.png" type="image/png">

		<!-- vendor css -->
		<link href="<?= base_url('assets/lib/font-awesome/css/font-awesome.css'); ?>" rel="stylesheet">
		<link href="<?= base_url('assets/lib/Ionicons/css/ionicons.css'); ?>" rel="stylesheet">

		<!-- Bracket CSS -->
		<link rel="stylesheet" href="<?= base_url('assets/css/bracket.css'); ?>">
	</head>

	<body class="pos-relative">

<?= $this->renderSection('content'); ?> <!-- 개별 페이지의 콘텐츠 -->

    <script src="<?= base_url('assets/lib/jquery/jquery.js'); ?>"></script>
    <script src="<?= base_url('assets/lib/popper.js/popper.js'); ?>"></script>
    <script src="<?= base_url('assets/lib/bootstrap/bootstrap.js'); ?>"></script>

  </body>
</html>
