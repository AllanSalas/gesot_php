<div class="col-12 col-lg-3 col-xl-2 p-0 bg-primary" id="columnaMenu" data-bs-theme="dark">
	<div class="offcanvas-lg offcanvas-start text-bg-dark h-100" tabindex="-1" id="menuLateral" aria-label="Menú principal">
		<div class="offcanvas-header">
			<h5 class="offcanvas-title">Menú</h5>
			<button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#menuLateral" aria-label="Cerrar"></button>
		</div>

		<div class="offcanvas-body d-flex flex-column p-0 h-100">
			<ul class="nav nav-pills flex-column w-100 p-2">
				<li class="nav-item">
					<a class="nav-link link-light" href="<?php echo $_ENV['BASE_URL']; ?>home/">
						<i class="bi bi-speedometer2 me-2"></i>Dashboard
					</a>
				</li>
				<li class="nav-item">
					<button class="nav-link link-light w-100 text-start" type="button" data-bs-toggle="collapse" data-bs-target="#menuPaginas" aria-expanded="false" aria-controls="menuPaginas">
						<i class="bi bi-book me-2"></i>Páginas<i class="bi bi-chevron-down float-end"></i>
					</button>
					<div class="collapse" id="menuPaginas">
						<ul class="nav flex-column ms-4">
							<li class="nav-item"><a class="nav-link link-secondary" href="#">Opción 1</a></li>
							<li class="nav-item"><a class="nav-link link-secondary" href="#">Opción 2</a></li>
						</ul>
					</div>
				</li>
				
				<li class="nav-item">
					<a class="nav-link link-light" href="#"><i class="bi bi-bar-chart me-2"></i>Gráficos</a>
				</li>
				<li class="nav-item">
					<a class="nav-link link-light" href="#"><i class="bi bi-table me-2"></i>Tablas</a>
				</li>
			</ul>

			<div class="mt-auto w-100 p-3 border-top border-secondary">
				<div class="small text-secondary">Conectado como:</div>
				<?php echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8'); ?>
			</div>
		</div>
	</div>
</div>
