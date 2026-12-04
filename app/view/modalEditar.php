<div id="modalEditar" class="modal">
    <div class="modal-conteudo">
        <h3>Editar Reserva</h3>
        <form action="index.php?action=editar" method="POST">
            <input type="hidden" name="id" id="editId">

            <div class="modal-field">
                <label for="editLab">Laboratório</label>
                <select name="laboratorio" id="editLab" required>
                    <option value="Lab. de Informática 01 (Redes)">Lab. de Informática 01 (Redes)</option>
                    <option value="Lab. de Informática 02 (Desenvolvimento)">Lab. de Informática 02 (Desenvolvimento)</option>
                    <option value="Lab. de Hardware e Manutenção">Lab. de Hardware e Manutenção</option>
                    <option value="Sala de Projetos Integradores">Sala de Projetos Integradores</option>
                </select>
            </div>

            <div class="modal-field">
                <label for="editData">Data</label>
                <input type="date" name="data_reserva" id="editData" required>
            </div>

            <div class="modal-field">
                <label for="editTurno">Turno</label>
                <select name="turno" id="editTurno" required>
                    <option value="Matutino">Matutino</option>
                    <option value="Vespertino">Vespertino</option>
                    <option value="Noturno">Noturno</option>
                </select>
            </div>

            <div class="modal-field">
                <label for="editFinalidade">Finalidade</label>
                <input type="text" name="finalidade" id="editFinalidade" required>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-add">Salvar Alterações</button>
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
            </div>
        </form>
    </div>
</div>
