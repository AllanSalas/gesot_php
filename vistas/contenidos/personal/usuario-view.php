<div class="container py-4" style="max-width: 540px;">
    <h4 class="mb-3">Crear Cuenta</h4>

    <form method="POST" action="" class="needs-validation" novalidate>
        <div class="mb-3">
            <label for="nameId" class="form-label">Nombres</label>
            <input type="text" class="form-control" id="nameId" name="nombres" placeholder="Nombre Apellido" required>
            <div class="invalid-feedback">Ingresa el nombre.</div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="correo@ejemplo.com" required>
            <div class="invalid-feedback">Ingresa un correo válido.</div>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-sm-6">
                <label for="password1" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password1" name="password" required>
                <div class="invalid-feedback">Ingresa la contraseña.</div>
            </div>
            <div class="col-sm-6">
                <label for="password2" class="form-label">Confirmar Contraseña</label>
                <input type="password" class="form-control" id="password2" name="password_confirm" required>
                <div class="invalid-feedback">Confirma la contraseña.</div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label d-block mb-1">Tipo de Cuenta</label>
            <div class="d-flex flex-wrap gap-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipo_cuenta" id="rolAdmin" value="administrador" checked>
                    <label class="form-check-label" for="rolAdmin">Administrador</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipo_cuenta" id="rolJefe" value="jefe">
                    <label class="form-check-label" for="rolJefe">Jefe</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipo_cuenta" id="rolSupervisor" value="supervisor">
                    <label class="form-check-label" for="rolSupervisor">Supervisor</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipo_cuenta" id="rolTecnico" value="tecnico">
                    <label class="form-check-label" for="rolTecnico">Técnico</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">Guardar</button>
    </form>
</div>