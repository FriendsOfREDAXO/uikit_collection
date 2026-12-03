<?php
/** @var rex_yform_value_textarea $this */
$attributes = ['class' => 'yf-input yf-textarea', 'name' => $this->getFieldName(), 'id' => $this->getFieldId(), 'rows' => 6] + \FriendsOfRedaxo\UikitCollection\Form::aria($this) + \FriendsOfRedaxo\UikitCollection\Form::validation($this, 'textarea');
$attributes = $this->getAttributeElements($attributes, ['placeholder', 'required', 'disabled', 'readonly', 'maxlength']);
echo \FriendsOfRedaxo\UikitCollection\Form::group($this, '<textarea ' . implode(' ', $attributes) . '>' . rex_escape((string) $this->getValue()) . '</textarea>');
