<?php if (!empty($errors)): ?>
  <div class="errors">
    <ul>
      <?php foreach ($errors as $e): ?>
        <li><?php echo htmlspecialchars($e); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<article class="card">
  <form action="#notas" method="post" class="note-form">
    <input type="hidden" name="action" value="<?php echo $editNote ? 'update' : 'create'; ?>" />
    <?php if ($editNote): ?>
      <input type="hidden" name="id" value="<?php echo (int)$editNote['id']; ?>" />
    <?php endif; ?>
    <div class="field">
      <label>Nombre y Apellido</label>
      <input type="text" name="nombreyapellido" value="<?php echo $editNote ? htmlspecialchars($editNote['nombreyapellido']) : ''; ?>" required />
    </div>
    <div class="field">
      <label>Usuario (opcional)</label>
      <input type="text" name="usuario" value="<?php echo $editNote ? htmlspecialchars($editNote['usuario']) : ''; ?>" />
    </div>
    <div class="field">
      <label>Correo electrónico</label>
      <input type="email" name="email" value="<?php echo $editNote ? htmlspecialchars($editNote['email']) : ''; ?>" required />
    </div>
    <div class="field">
      <label>Nota</label>
      <textarea name="nota" rows="4" required><?php echo $editNote ? htmlspecialchars($editNote['nota']) : ''; ?></textarea>
    </div>
    <div class="actions">
      <button type="submit"><?php echo $editNote ? 'Actualizar nota' : 'Enviar nota'; ?></button>
      <?php if ($editNote): ?>
        <a class="btn-cancel" href="<?php echo preg_replace('/\?.*/', '', $_SERVER['REQUEST_URI']); ?>#notas">Cancelar</a>
      <?php endif; ?>
    </div>
  </form>
</article>
