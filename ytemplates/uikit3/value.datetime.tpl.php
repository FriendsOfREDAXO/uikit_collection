<?php
/**
 * Datum, Datum mit Uhrzeit und Uhrzeit als Auswahllisten (Standard-Widget von date, datetime, time).
 * Gruppe mit <fieldset>/<legend>, jede Liste mit eigener (versteckter) Beschriftung.
 * Die Widgets „input:date“ und „input:text“ nutzen value.text.tpl.php.
 *
 * @var rex_yform_value_abstract $this
 */
use FriendsOfRedaxo\UikitCollection\Form;

$second ??= 0;
$minute ??= 0;
$hour ??= 0;
$day ??= 0;
$month ??= 0;
$year ??= 0;
$format ??= 'YYYY-MM-DD HH:ii:ss';
$yearStart ??= 1800;
$yearEnd ??= 2100;

$parts = [
    'DD' => ['day', range(1, 31), $day, true],
    'MM' => ['month', range(1, 12), $month, true],
    'YYYY' => ['year', range((int) $yearStart, (int) $yearEnd), $year, true],
    'HH' => ['hour', range(0, 23), $hour, false],
    'ii' => ['minute', range(0, 59), $minute, false],
    'ss' => ['second', range(0, 59), $second, false],
];
$aria = Form::aria($this);
$controls = '';
$first = true;
// Reihenfolge wie im Deutschen: Tag, Monat, Jahr, Stunde, Minute, Sekunde
foreach ($parts as $token => [$key, $range, $current, $empty]) {
    if (!str_contains($format, $token)) {
        continue;
    }
    $id = $first ? $this->getFieldId() : $this->getFieldId($key);
    $first = false;
    $attributes = $this->getAttributeArray(['class' => 'yf-input yf-select', 'id' => $id, 'name' => $this->getFieldName() . '[' . $key . ']']
        + (isset($aria['aria-invalid']) ? ['aria-invalid' => 'true'] : []), ['required', 'disabled', 'readonly']);
    $select = '<select' . rex_string::buildAttributes($attributes) . '>';
    if ($empty) {
        $select .= '<option value="00">–</option>';
    }
    foreach ($range as $i) {
        $select .= '<option value="' . $i . '"' . ((int) $current === $i ? ' selected' : '') . '>' . str_pad((string) $i, 'year' === $key ? 4 : 2, '0', STR_PAD_LEFT) . '</option>';
    }
    $select .= '</select>';
    $controls .= '<div class="yf-datetime-part yf-datetime-part--' . $key . '"><label class="yf-sublabel" for="' . $id . '">' . rex_escape(Form::text('date_' . $key)) . '</label>' . $select . '</div>';
}
echo Form::fieldset($this, '<div class="yf-datetime">' . $controls . '</div>', 'datetime');
