	<?php

	use App\controladores\loginControlador;

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario_mail']) && isset($_POST['clave_log'])) {
		$mensajeError = "";
		$ins_login = new loginControlador();
		$mensajeError = $ins_login->iniciar_sesion_controlador();
	}
	?>

	<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
		<div class="col-12 col-sm-8 col-md-6 col-lg-4 col-xxl-3">
		<div class="card shadow-sm border-secondary-subtle">
			<div class="card-body p-4">
				<div class="text-center mb-4">
					<i class="bi bi-person-circle display-3 text-primary"></i>
					<h1 class="h5 fw-bold mb-1">Gesot</h1>
					<p class="text-muted small mb-0">Inicia sesión con tu cuenta</p>
				</div>

				<?php if (!empty($mensajeError)): ?>
					<div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
						<?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?>
					</div>
				<?php endif; ?>

				<form action="" method="POST" autocomplete="off">
					<div class="mb-3">
						<label for="UserName" class="form-label">
							<i class="bi bi-person me-1 text-muted"></i> Email
						</label>
						<input type="text"
							class="form-control"
							id="UserEmail"
							name="usuario_mail"
							maxlength="35"
							required
							autofocus>
					</div>

					<div class="mb-4">
						<label for="UserPassword" class="form-label">
							<i class="bi bi-key me-1 text-muted"></i> Clave
						</label>
						<input type="password"
							class="form-control"
							id="UserPassword"
							name="clave_log"
							maxlength="100"
							required>
					</div>

					<div class="d-grid">
						<button type="submit" class="btn btn-primary">Aceptar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	</div>
