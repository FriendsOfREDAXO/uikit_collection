<?php
/**
 * Hinweis-Box. Vars: type ('primary'|'success'|'warning'|'danger'), title, text (HTML), closable (bool), live (bool: als Rückmeldung ansagen).
 * Barrierefrei: Fehler/Warnungen mit live=true als role="alert", sonst role="status"; Schließen-Knopf beschriftet.
 */
$type = in_array($this->type ?? 'primary', ['primary', 'success', 'warning', 'danger'], true) ? $this->type ?? 'primary' : 'primary';
$role = ($this->live ?? false) ? (in_array($type, ['danger', 'warning'], true) ? ' role="alert"' : ' role="status"') : '';
?>
<div class="uk-alert-<?= $type ?>" uk-alert<?= $role ?>>
<?php if ($this->closable ?? false): ?>
    <button class="uk-alert-close" type="button" uk-close aria-label="<?= rex_escape((string) ($this->close_label ?? 'Hinweis schließen')) ?>"></button>
<?php endif ?>
<?php if (!empty($this->title)): ?>
    <p class="uk-text-bold uk-margin-small-bottom"><?= rex_escape((string) $this->title) ?></p>
<?php endif ?>
    <?= $this->text ?? '' ?>
</div>
