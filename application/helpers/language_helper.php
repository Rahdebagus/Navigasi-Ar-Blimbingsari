<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Language Helper Functions
 * Provides helper functions for multi-language support
 */

/**
 * Get Language Field Suffix
 * Returns '_id' for Indonesian, '_eng' for English
 */
if (!function_exists('get_lang_suffix')) {
    function get_lang_suffix($lang = null) {
        if ($lang === null) {
            $CI = &get_instance();
            $lang = $CI->session->userdata('language') ?? 'indonesian';
        }
        return ($lang === 'english') ? '_eng' : '_id';
    }
}

/**
 * Get Current Language
 */
if (!function_exists('get_current_lang')) {
    function get_current_lang() {
        $CI = &get_instance();
        return $CI->session->userdata('language') ?? 'indonesian';
    }
}

/**
 * Get Language Field from Object/Array
 * Gets the correct language field from bilingual data
 * 
 * Usage: $name = get_lang_field($object, 'nama');
 */
if (!function_exists('get_lang_field')) {
    function get_lang_field($object, $field_base) {
        $lang = get_current_lang();
        $suffix = get_lang_suffix($lang);
        $field_name = $field_base . $suffix;
        
        if (is_object($object)) {
            return $object->$field_name ?? '';
        } else if (is_array($object)) {
            return $object[$field_name] ?? '';
        }
        return '';
    }
}

/**
 * Get Language Text
 * Easy way to translate UI text based on selected language
 *
 * Usage: echo get_text('Objek Wisata', 'Tourism Objects');
 */
if (!function_exists('get_text')) {
    function get_text($text_id = '', $text_eng = '') {
        $lang = get_current_lang();
        return ($lang === 'english') ? $text_eng : $text_id;
    }
}

/**
 * Format Kategori
 * Translate Indonesian-only `kategori` column to active language.
 * Database stores only Indonesian; mapping lives here.
 *
 * Usage: <?= format_kategori($w->kategori) ?>
 */
if (!function_exists('format_kategori')) {
    function format_kategori($kategori = '') {
        $map = [
            'sejarah'    => ['id' => 'Sejarah',    'eng' => 'History'],
            'budaya'     => ['id' => 'Budaya',     'eng' => 'Culture'],
            'religi'     => ['id' => 'Religi',     'eng' => 'Religion'],
            'arsitektur' => ['id' => 'Arsitektur', 'eng' => 'Architecture'],
            'alam'       => ['id' => 'Alam',       'eng' => 'Nature'],
            'kuliner'    => ['id' => 'Kuliner',    'eng' => 'Culinary'],
        ];

        $key = strtolower(trim((string) $kategori));
        $lang = get_current_lang();

        if (isset($map[$key])) {
            return ($lang === 'english') ? $map[$key]['eng'] : $map[$key]['id'];
        }
        return $kategori;
    }
}

