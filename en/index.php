<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * en/index.php — English home page
 * --------------------------------------------------------------------------
 * Same structure as the Turkish page; only the language differs. The content
 * comes from inc/content-en.php, so no text is duplicated here.
 * ==========================================================================
 */

require_once dirname(__DIR__) . '/inc/helpers.php';

set_lang('en');

partial('head');
partial('section-hero');
partial('section-about');
partial('section-products');
partial('section-technology');
partial('section-quality');
partial('section-contact');
partial('foot');
