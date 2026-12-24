<?php

use App\controladores\vistasControlador;
use App\controladores\loginControlador;
use App\controladores\sessionControlador;

$peticionAjax = false;

$Session = new sessionControlador();
$Session->verificarSession();

$IV = new vistasControlador();
$vistas = $IV->obtener_vistas_controlador();
$esPublica = ($vistas == "login" || $vistas == "404");

if ($vistas == "logout") {
	$lc = new loginControlador();
	$lc->cerrar_sesion_controlador();
	exit();
}

/* La sesion se revisa antes de enviar HTML */
if (!$esPublica) {
	
	$pagina=explode("/", $_GET['views']);
	if (!isset($_SESSION['token_gesot'])) {
		$lc = new loginControlador();
		echo $lc->forzar_cierre_sesion_controlador();
		exit();
	}
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $_ENV['COMPANY']; ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/simple-datatables@10.4.0/dist/style.css" rel="stylesheet">
</head>

<body class="<?php echo $esPublica ? 'bg-light' : 'd-flex flex-column min-vh-100'; ?>">
	<?php if ($esPublica) { ?>

		<?php require_once "./vistas/contenidos/" . $vistas . "-view.php"; ?>

	<?php } else { ?>

		<?php include "./vistas/inc/NavBar.php"; ?>
		<div class="container-fluid flex-grow-1 d-flex flex-column">
			<div class="row flex-grow-1">
				<?php include "./vistas/inc/NavLateral.php"; ?>
				<div class="col-12 col-lg d-flex flex-column p-0">
					<main class="flex-grow-1">
						<?php include $vistas; ?>
					</main>
					<?php include "./vistas/inc/footer.php"; ?>
				</div>
			</div>
		</div>
		<script src="https://cdn.jsdelivr.net/npm/simple-datatables@10.4.0/dist/umd/simple-datatables.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
		<script src="<?php echo $_ENV['BASE_URL']; ?>vistas/js/avisos.js"></script>
		<script src="<?php echo $_ENV['BASE_URL']; ?>vistas/js/scripts.js"></script>
		<script src="<?php echo $_ENV['BASE_URL']; ?>vistas/js/alertas.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
	<?php	}	?>
</body>

</html>