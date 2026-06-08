<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Helper Functions
 */

if (!function_exists('admin_url')) {
    /**
     * Generate admin URL
     */
    function admin_url($uri = '') {
        return site_url('admin/' . $uri);
    }
}

if (!function_exists('format_date')) {
    /**
     * Format date
     */
    function format_date($date, $format = 'M d, Y') {
        if (empty($date)) {
            return '';
        }
        return date($format, strtotime($date));
    }
}

if (!function_exists('truncate_text')) {
    /**
     * Truncate text
     */
    function truncate_text($text, $length = 100) {
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }
}

if (!function_exists('get_user_role_badge')) {
    /**
     * Get user role badge HTML
     */
    function get_user_role_badge($role) {
        $badges = array(
            'admin' => '<span class="badge badge-admin">Admin</span>',
            'editor' => '<span class="badge badge-editor">Editor</span>',
            'author' => '<span class="badge badge-author">Author</span>'
        );
        return isset($badges[$role]) ? $badges[$role] : '';
    }
}

if (!function_exists('get_status_badge')) {
    /**
     * Get status badge HTML
     */
    function get_status_badge($status) {
        $badges = array(
            'draft' => '<span class="badge badge-draft">Draft</span>',
            'published' => '<span class="badge badge-published">Published</span>',
            'archived' => '<span class="badge badge-archived">Archived</span>',
            'pending' => '<span class="badge badge-pending">Pending</span>',
            'approved' => '<span class="badge badge-approved">Approved</span>',
            'rejected' => '<span class="badge badge-rejected">Rejected</span>'
        );
        return isset($badges[$status]) ? $badges[$status] : '';
    }
}
