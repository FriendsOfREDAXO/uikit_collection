<?php
/**
 * Fehlerliste über dem Formular – mit Sprungmarken zu den Feldern, wird nach dem Absenden fokussiert (FriendsOfRedaxo\UikitCollection\Form).
 *
 * @var rex_yform $this
 */
$messages = [];
$targets = [];
foreach ((array) $this->objparams['warning_messages'] as $k => $v) {
    $message = rex_i18n::translate((string) $v, false);
    if ('' === $message && isset($this->objparams['values'][$k])) {
        $message = rex_addon::get('yform')->i18n('yform_values_message_is_missing', $this->objparams['values'][$k]->getLabel(), $this->objparams['values'][$k]->getName());
    }
    if (isset($messages[$message])) {
        continue;
    }
    $messages[$message] = $message;
    if (isset($this->objparams['values'][$k]) && method_exists($this->objparams['values'][$k], 'getFieldId')) {
        $targets[$message] = $this->objparams['values'][$k]->getFieldId();
    }
}
if ('' != $this->objparams['unique_error']) {
    $message = rex_i18n::translate(preg_replace('~\\*|:|\\(.*\\)~Usim', '', (string) $this->objparams['unique_error']));
    $messages[$message] = $message;
}
echo \FriendsOfRedaxo\UikitCollection\Form::errorSummary($messages, $targets, (string) ($this->objparams['form_name'] ?? 'form'));
