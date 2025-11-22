<?php if (empty($notes)): ?>
  <p>No hay notas aún.</p>
<?php else: ?>
  <div class="grid">
    <?php foreach ($notes as $n): ?>
      <article class="card note-item">
        <div class="note-header">
          <div>
            <strong><?php echo htmlspecialchars($n['nombreyapellido']); ?></strong>
            <?php if ($n['usuario']): ?>
              <span class="muted">(<?php echo htmlspecialchars($n['usuario']); ?>)</span>
            <?php endif; ?>
          </div>
          <div>
            <span class="note-date muted"><?php echo htmlspecialchars($n['fechanota']); ?></span>
          </div>
        </div>
        <div class="note-body">
          <p><?php echo nl2br(htmlspecialchars($n['nota'])); ?></p>
        </div>
        <div class="note-actions">
          <a class="link" href="?edit_id=<?php echo (int)$n['id']; ?>#notas">Editar</a>
          <form action="#notas" method="post" style="display:inline; margin-left:8px;">
            <input type="hidden" name="action" value="delete" />
            <input type="hidden" name="id" value="<?php echo (int)$n['id']; ?>" />
            <button class="link" type="submit" onclick="return confirm('¿Eliminar esta nota?');">Eliminar</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
