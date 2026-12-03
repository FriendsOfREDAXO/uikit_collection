<?php
/** @var rex_yform_value_fieldset $this */
if ('close' === $option || 'closeopen' === $option) {
    echo '</fieldset>';
}
if ('open' === $option || 'closeopen' === $option) {
    echo '<fieldset class="yf-fieldset" id="' . $this->getHTMLId() . '">' . ('' !== (string) $this->getLabel() ? '<legend class="yf-legend">' . $this->getLabel() . '</legend>' : '');
}
