<?php
/**
 * Ankündigungsleiste oben auf der Seite. Vars: text (HTML), link, link_text, id (für „nicht mehr zeigen“), style ('primary'|'secondary'|'muted').
 * Schließen merkt sich der Browser (localStorage, nur wenn id gesetzt). Barrierefrei: role="region" mit Namen, beschrifteter Schließen-Knopf.
 */
$style = ['secondary' => 'uk-background-secondary uk-light', 'muted' => 'uk-background-muted'][$this->style ?? ''] ?? 'uk-background-primary uk-light';
$id = preg_replace('/[^\w-]/', '', (string) ($this->id ?? ''));
?>
<div class="<?= $style ?> uk-padding-small uk-text-center uk-position-relative"<?= '' !== $id ? ' id="announce-' . $id . '" data-announce="' . $id . '"' : '' ?> role="region" aria-label="<?= rex_escape((string) ($this->label ?? 'Ankündigung')) ?>">
    <?= $this->text ?? '' ?>
<?php if (!empty($this->link)): ?>
    <a class="uk-margin-small-left" href="<?= rex_escape((string) $this->link) ?>"><?= rex_escape((string) ($this->link_text ?? 'Mehr erfahren')) ?></a>
<?php endif ?>
<?php if ('' !== $id): ?>
    <button type="button" class="uk-position-center-right uk-position-small" uk-close aria-label="Ankündigung schließen" data-announce-close></button>
    <script nonce="<?= rex_response::getNonce() ?>">(function(){var b=document.getElementById('announce-<?= $id ?>');try{if(localStorage.getItem('announce-<?= $id ?>')){b.hidden=true;return;}}catch(e){}b.querySelector('[data-announce-close]').addEventListener('click',function(){b.hidden=true;try{localStorage.setItem('announce-<?= $id ?>','1');}catch(e){}});})();</script>
<?php endif ?>
</div>
