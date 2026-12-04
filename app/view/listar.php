<section class="form-box">
    <h3>Solicitar Nova Reserva de Laboratório</h3>
    <form action="index.php?action=criar" method="POST" class="grid-form">
        <div>
            <label for="laboratorio">Laboratório / Espaço</label>
            <select id="laboratorio" name="laboratorio" required>
                <option value="Lab. de Informática 01 (Redes)">Lab. de Informática 01 (Redes)</option>
                <option value="Lab. de Informática 02 (Desenvolvimento)">Lab. de Informática 02 (Desenvolvimento)</option>
                <option value="Lab. de Hardware e Manutenção">Lab. de Hardware e Manutenção</option>
                <option value="Sala de Projetos Integradores">Sala de Projetos Integradores</option>
            </select>
        </div>

        <div>
            <label for="data_reserva">Data</label>
            <input type="date" id="data_reserva" name="data_reserva" required>
        </div>

        <div>
            <label for="turno">Turno</label>
            <select id="turno" name="turno" required>
                <option value="Matutino">Matutino</option>
                <option value="Vespertino">Vespertino</option>
                <option value="Noturno">Noturno</option>
            </select>
        </div>

        <div>
            <label for="finalidade">Finalidade / Disciplina</label>
            <input type="text" id="finalidade" name="finalidade" placeholder="Ex: Aula prática de PHP MVC" required>
        </div>

        <button type="submit" class="btn-add">Reservar</button>
    </form>
</section>

<section class="lista-box">
    <h3>Minhas Reservas Agendadas</h3>
    <?php if (!empty($reservas)): ?>
        <table>
            <thead>
                <tr>
                    <th>Laboratório</th>
                    <th>Data</th>
                    <th>Turno</th>
                    <th>Finalidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservas as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['laboratorio']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['data_reserva'])) ?></td>
                        <td><?= htmlspecialchars($r['turno']) ?></td>
                        <td><?= htmlspecialchars($r['finalidade']) ?></td>
                        <td class="acoes-cell">
                            <button type="button" class="btn-edit" onclick="abrirModal(
                                <?= (int)$r['id'] ?>,
                                '<?= htmlspecialchars($r['laboratorio'], ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($r['data_reserva'], ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($r['turno'], ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($r['finalidade'], ENT_QUOTES) ?>'
                            )">Editar</button>
                            <a class="btn-del" href="index.php?action=excluir&id=<?= (int)$r['id'] ?>" onclick="return confirm('Cancelar esta reserva?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty-msg">Você ainda não possui reservas registradas.</p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/modalEditar.php'; ?>

<script>
    function abrirModal(id, lab, data, turno, finalidade) {
        document.getElementById("modalEditar").style.display = "block";
        document.getElementById("editId").value = id;
        document.getElementById("editLab").value = lab;
        document.getElementById("editData").value = data;
        document.getElementById("editTurno").value = turno;
        document.getElementById("editFinalidade").value = finalidade;
    }

    function fecharModal() {
        document.getElementById("modalEditar").style.display = "none";
    }
</script>
