<?php
/**
 * Inhalt eines Artikels im Formular (z. B. Datenschutzhinweis)
 *
 * @var rex_yform_value_abstract $this
 * @var rex_article_content $article
 */
echo '<div class="yf-article ' . rex_escape(trim($this->getHTMLClass())) . '" id="' . $this->getHTMLId() . '">' . $article->getArticle() . '</div>';
