<?php
$host = "localhost";
$db   = "formulario";
$user = "postgres";
$pass = "admin";

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}

require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'agregar') {
        $stmt = $pdo->prepare("INSERT INTO personas (nombre, direccion, telefono) VALUES (:n, :d, :t)");
        $stmt->execute([
            ':n' => $_POST['nombre'] ?? '',
            ':d' => $_POST['direccion'] ?? '',
            ':t' => $_POST['telefono'] ?? '',
        ]);
    }

    if ($accion === 'modificar') {
        $stmt = $pdo->prepare("UPDATE personas SET nombre=:n, direccion=:d, telefono=:t WHERE clave=:c");
        $stmt->execute([
            ':c' => (int)($_POST['clave'] ?? 0),
            ':n' => $_POST['nombre'] ?? '',
            ':d' => $_POST['direccion'] ?? '',
            ':t' => $_POST['telefono'] ?? '',
        ]);
    }

    if ($accion === 'eliminar') {
        $stmt = $pdo->prepare("DELETE FROM personas WHERE clave=:c");
        $stmt->execute([':c' => (int)($_POST['clave'] ?? 0)]);
    }

    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

$personas = $pdo->query("SELECT * FROM personas ORDER BY clave ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Personas</title>
    <style>
        body { font-family: system-ui, Arial, sans-serif; }
        table { border-collapse: collapse; width: 90%; margin-top: 16px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #f1f1f1; }
        .actions { display: flex; gap: 6px; }
        button { margin: 0; padding: 6px 10px; cursor: pointer; }
        .primary { background:#2563eb; color:#fff; border:none; border-radius:6px; }
        .warn { background:#dc2626; color:#fff; border:none; border-radius:6px; }
        .ghost { background:#e5e7eb; border:none; border-radius:6px; }

        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            inset: 0;
            background: rgba(0,0,0,.5);
        }
        .modal.show { display: block; }
        .modal-content {
            background: #fff;
            margin: 10% auto;
            padding: 18px;
            width: 420px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
        }
        .modal-header {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom: 10px;
        }
        .close {
            font-weight: bold; cursor: pointer; border:none; background:transparent; font-size: 20px;
        }
        .field { display:flex; flex-direction:column; gap:6px; margin:10px 0; }
        input[type="text"] { padding:8px; border:1px solid #d1d5db; border-radius:6px; width:100%; }
        .row { display:flex; gap:10px; justify-content:flex-end; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Crear Usuario</h1>

    <button id="btnOpenAdd" type="button" class="primary">➕ Agregar Persona</button>

    <?php if (count($personas) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Clave</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th style="width:180px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($personas as $p): ?>
                <tr>
                    <td><?= (int)$p['clave'] ?></td>
                    <td><?= htmlspecialchars($p['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($p['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($p['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <div class="actions">
                            <button
                                type="button"
                                class="ghost editBtn"
                                data-clave="<?= (int)$p['clave'] ?>"
                                data-nombre="<?= htmlspecialchars($p['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                data-direccion="<?= htmlspecialchars($p['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                data-telefono="<?= htmlspecialchars($p['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            >✏️ Modificar</button>

                            <form method="post" onsubmit="return confirm('¿Seguro que quieres eliminar esta persona?')" style="display:inline;">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="clave" value="<?= (int)$p['clave'] ?>">
                                <button class="warn" type="submit">🗑️ Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay registros.</p>
    <?php endif; ?>

    <div id="modalAgregar" class="modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="ttlAdd">
            <div class="modal-header">
                <h2 id="ttlAdd">Agregar Persona</h2>
                <button class="close" type="button" data-close="modalAgregar" aria-label="Cerrar">&times;</button>
            </div>
            <form method="post">
                <input type="hidden" name="accion" value="agregar">
                <div class="field">
                    <label>Nombre</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="field">
                    <label>Dirección</label>
                    <input type="text" name="direccion" required>
                </div>
                <div class="field">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" required>
                </div>
                <div class="row">
                    <button type="button" class="ghost" data-close="modalAgregar">Cancelar</button>
                    <button type="submit" class="primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalModificar" class="modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="ttlEdit">
            <div class="modal-header">
                <h2 id="ttlEdit">Modificar Persona</h2>
                <button class="close" type="button" data-close="modalModificar" aria-label="Cerrar">&times;</button>
            </div>
            <form method="post" id="formEdit">
                <input type="hidden" name="accion" value="modificar">
                <input type="hidden" name="clave" id="editClave">
                <div class="field">
                    <label>Nombre</label>
                    <input type="text" name="nombre" id="editNombre" required>
                </div>
                <div class="field">
                    <label>Dirección</label>
                    <input type="text" name="direccion" id="editDireccion" required>
                </div>
                <div class="field">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" id="editTelefono" required>
                </div>
                <div class="row">
                    <button type="button" class="ghost" data-close="modalModificar">Cancelar</button>
                    <button type="submit" class="primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    (function () {
        function openModal(id) {
            var el = document.getElementById(id);
            if (el) el.classList.add('show');
        }
        function closeModal(id) {
            var el = document.getElementById(id);
            if (el) el.classList.remove('show');
        }

        var btnOpenAdd = document.getElementById('btnOpenAdd');
        if (btnOpenAdd) {
            btnOpenAdd.addEventListener('click', function () {
                openModal('modalAgregar');
            });
        }

        document.addEventListener('click', function (e) {
            var closeFor = e.target.getAttribute('data-close');
            if (closeFor) {
                closeModal(closeFor);
            }
        });

        ['modalAgregar','modalModificar'].forEach(function(id){
            var modal = document.getElementById(id);
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeModal(id);
                });
            }
        });

        document.querySelectorAll('.editBtn').forEach(function(btn){
            btn.addEventListener('click', function(){
                var clave = this.getAttribute('data-clave');
                var nombre = this.getAttribute('data-nombre');
                var direccion = this.getAttribute('data-direccion');
                var telefono = this.getAttribute('data-telefono');

                document.getElementById('editClave').value = clave;
                document.getElementById('editNombre').value = nombre;
                document.getElementById('editDireccion').value = direccion;
                document.getElementById('editTelefono').value = telefono;

                openModal('modalModificar');
            });
        });
    })();
    </script>
</body>
</html>
