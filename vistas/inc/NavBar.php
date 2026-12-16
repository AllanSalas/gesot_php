<nav class="navbar navbar-light bg-white border-bottom shadow-sm sticky-top px-3" data-bs-theme="dark">
	<a class="navbar-brand text-primary fw-bold" href="<?php echo $_ENV['BASE_URL']; ?>home/"><?php echo $_ENV['COMPANY']; ?></a>

	<!-- Menu en celular -->
	<button class="btn btn-link link-dark d-lg-none me-auto" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral" aria-label="Abrir menú">
		<i class="bi bi-list fs-4"></i>
	</button>
	<!-- Menu en escritorio -->
	<button class="btn btn-link link-dark d-none d-lg-inline-block me-auto" type="button" id="sidebarToggle" aria-label="Ocultar o mostrar menú">
		<i class="bi bi-list fs-4"></i>
	</button>

	
	
	<div class="dropdown">
		<button class="btn btn-link link-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menú de usuario">
			<i class="bi bi-person-fill"></i>
		</button>
		<ul class="dropdown-menu dropdown-menu-end">
			<li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Configuración</a></li>
			<li>
				<hr class="dropdown-divider">
			</li>
			<li>
				<form action="<?php echo $_ENV['BASE_URL']; ?>logout/" method="POST" class="m-0">
					<button type="submit" class="dropdown-item text-danger">
						<i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
					</button>
				</form>
			</li>
		</ul>
	</div>
</nav>