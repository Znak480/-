<?
include_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/urlrewrite.php');

CHTTP::SetStatus("404 Not Found");
@define("ERROR_404", "Y");

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("Страница не найдена"); ?>

<section class="error-404-section">
	<div class="container">

		<div class="error-content">
			<h1 class="error-title">Ошибка</h1>

			<div class="error-code">
				<span>4</span><span>0</span><span>4</span>
			</div>

			<p class="error-message">
				К сожалению страница не найдена ,<br>
				попробуйте перейти на главную страницу
			</p>

			<a href="/" class="btn btn-primary">На главную страницу</a>
		</div>
	</div>
</section>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>