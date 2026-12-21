<div class="offcanvas-lg offcanvas-start col-lg-3 col-xl-2 p-0 bg-white border-end text-dark" tabindex="-1" id="menuLateral" aria-label="Menú principal">
	<div class="offcanvas-header border-bottom py-3">
		<span class="fw-bold text-primary small text-uppercase">Navegación</span>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#menuLateral" aria-label="Cerrar"></button>
	</div>

	<div class="offcanvas-body d-flex flex-column p-0 h-100">
		<div class="px-3 pt-3 pb-1">
			<small class="text-uppercase text-muted fw-semibold" style="font-size: 0.7rem;">Gestión y Operación</small>
		</div>
		<ul class="nav nav-pills flex-column w-100 px-2 gap-1">
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>trabajos/">
					<i class="bi bi-hammer me-2 text-primary"></i>Trabajos
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>bitacoras/">
					<i class="bi bi-journal-text me-2 text-primary"></i>Bitácoras
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>avisos/">
					<i class="bi bi-bell me-2 text-primary"></i>Avisos
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>personalindex/">
					<i class="bi bi-people me-2 text-primary"></i>Personal
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>empresa/">
					<i class="bi bi-building me-2 text-primary"></i>Empresa
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>inventarios/">
					<i class="bi bi-box-seam me-2 text-primary"></i>Inventarios
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>mantenciones/">
					<i class="bi bi-wrench-adjustable me-2 text-primary"></i>Mantenciones
				</a>
			</li>
		</ul>

		<div class="px-3 pt-3 pb-1">
			<small class="text-uppercase text-muted fw-semibold" style="font-size: 0.7rem;">Activos y Equipos</small>
		</div>
		<ul class="nav nav-pills flex-column w-100 px-2 pb-3 gap-1">
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>motores/">
					<i class="bi bi-cpu me-2 text-primary"></i>Motores
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>tableros/">
					<i class="bi bi-grid-1x2 me-2 text-primary"></i>Tableros
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>extintores/">
					<i class="bi bi-fire me-2 text-primary"></i>Extintores
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link link-dark rounded-2 py-2 px-3" href="<?php echo $_ENV['BASE_URL']; ?>transformadores/">
					<i class="bi bi-lightning-charge me-2 text-primary"></i>Transformadores
				</a>
			</li>
		</ul>

		<div class="mt-auto w-100 p-3 border-top bg-light">
			<div class="small text-muted">Conectado como:</div>
			<div class="fw-semibold text-dark text-truncate">
				<?php echo htmlspecialchars($_SESSION['name'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?>
			</div>
		</div>
	</div>
</div>
