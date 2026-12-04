<?php // Inicio de sesión: el cuadro de usuario y contraseña ?>
                <!-- ===== Inicio de sesión: aparece al bajar ===== -->
                <section class="acceso" id="acceso">
                    <div class="login-caja">
                <h2>Iniciar sesión</h2>
                <p>Entra con tu usuario de encargado</p>

                <form action="login.php" method="post" data-validar>
                    <?= campo_csrf() ?>

                    <?php if ($error): ?>
                        <div class="alerta" role="alert"><span class="icono i-alerta"></span><?= h($error) ?></div>
                    <?php endif; ?>

                    <div class="campo">
                        <label for="username">Usuario</label>
                        <div class="con-icono">
                            <span class="icono i-usuario"></span>
                            <input type="text" id="username" name="username" autocomplete="username" value="<?= h($username) ?>"
                                   required maxlength="40" data-filtro="usuario" data-error="Escribe tu usuario" >
                        </div>
                        <span class="error"></span>
                    </div>

                    <div class="campo">
                        <label for="password">Contraseña</label>
                        <div class="con-icono">
                            <span class="icono i-candado"></span>
                            <input type="password" id="password" name="password" autocomplete="current-password"
                                   required maxlength="72" data-error="Escribe tu contraseña" >
                        </div>
                        <span class="error"></span>
                    </div>

                    <button type="submit" class="btn btn-primario">Entrar</button>
                </form>

                <p class="login-nota">¿Olvidaste tu contraseña? Pídele a un administrador que la restablezca</p>
            </div>

            <p class="login-pie">Taller de Base de Datos 2026</p>
                </section>
