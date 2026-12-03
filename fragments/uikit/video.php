<?php
/**
 * Responsives Video. Vars: src (eigene Datei/URL) oder embed (YouTube/Vimeo-URL), title (Pflicht für Barrierefreiheit),
 * poster, tracks (list<{src, srclang, label, kind?}>), ratio ('16:9'), class.
 * Ohne Autoplay; eingebettete Videos mit title am iframe; eigene Videos mit Untertitelspuren.
 */
$title = (string) ($this->title ?? 'Video');
[$w, $h] = array_map('intval', explode(':', preg_match('/^\d+:\d+$/', (string) ($this->ratio ?? '')) ? (string) $this->ratio : '16:9'));
$embed = (string) ($this->embed ?? '');
if ('' !== $embed) {
    if (preg_match('~(?:youtu\.be/|v=|embed/)([\w-]{11})~', $embed, $m)) {
        $embed = 'https://www.youtube-nocookie.com/embed/' . $m[1];
    } elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $embed, $m)) {
        $embed = 'https://player.vimeo.com/video/' . $m[1] . '?dnt=1';
    }
}
?>
<div class="<?= rex_escape((string) ($this->class ?? '')) ?>">
<?php if ('' !== $embed): ?>
    <iframe src="<?= rex_escape($embed) ?>" width="<?= $w * 100 ?>" height="<?= $h * 100 ?>" title="<?= rex_escape($title) ?>" allowfullscreen loading="lazy" uk-responsive style="border:0"></iframe>
<?php elseif (!empty($this->src)): ?>
    <video controls preload="metadata" playsinline class="uk-width-1-1"<?= !empty($this->poster) ? ' poster="' . rex_escape((string) $this->poster) . '"' : '' ?> aria-label="<?= rex_escape($title) ?>">
        <source src="<?= rex_escape((string) $this->src) ?>">
<?php foreach ((array) ($this->tracks ?? []) as $t): ?>
        <track src="<?= rex_escape((string) $t['src']) ?>" srclang="<?= rex_escape((string) ($t['srclang'] ?? 'de')) ?>" label="<?= rex_escape((string) ($t['label'] ?? 'Deutsch')) ?>" kind="<?= rex_escape((string) ($t['kind'] ?? 'subtitles')) ?>">
<?php endforeach ?>
    </video>
<?php endif ?>
</div>
