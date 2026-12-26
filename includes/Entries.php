<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Captures WPForms submissions into a dedicated entries table and exposes
 * a standalone "Entries" admin screen (list, filter, export, delete).
 *
 * @since 1.0.0
 */
class Entries
{

    private static $instance = null;

    const PAGE_SLUG = 'fawpf-entries';

    public function __construct()
    {
        // Capture every submission, on the front-end.
        add_action('wpforms_process_entry_save', array($this, 'save_entry'), 10, 3);

        if (is_admin()) {
            add_action('admin_menu', array($this, 'add_menu_page'), 19);

            add_action('wp_ajax_fawpf_entries_forms', array($this, 'ajax_forms'));
            add_action('wp_ajax_fawpf_entries_list', array($this, 'ajax_list'));
            add_action('wp_ajax_fawpf_entries_get', array($this, 'ajax_get'));
            add_action('wp_ajax_fawpf_entries_update_status', array($this, 'ajax_update_status'));
            add_action('wp_ajax_fawpf_entries_delete', array($this, 'ajax_delete'));
            add_action('wp_ajax_fawpf_entries_stats', array($this, 'ajax_stats'));

            // CSV export is a plain GET download, not a JSON ajax action,
            // so the browser can navigate/download it natively.
            add_action('admin_init', array($this, 'maybe_export_csv'));
        }
    }

    /**
     * Whether the "Database Entries" addon is enabled from the Addons tab.
     */
    public function is_enabled()
    {
        return Addons::instance()->is_active('entries');
    }

    private function table()
    {
        global $wpdb;

        return $wpdb->prefix . 'fawpf_entries';
    }

    /* ---------------------------------------------------------------------
    * Capture
    * ------------------------------------------------------------------ */

    /**
     * Save a WPForms submission into the entries table.
     *
     * @param array $fields  Processed fields, keyed by field ID — each has
     *                       id/name/type/value (same shape this plugin's own
     *                       custom fields already populate, e.g. hidden-field.php).
     * @param array $entry   Raw entry data.
     * @param int   $form_id Form ID.
     */
    public function save_entry($fields, $entry, $form_id)
    {
        if (! $this->is_enabled() || empty($fields)) {
            return;
        }

        global $wpdb;

        $data = array();

        foreach ($fields as $field_id => $field) {
            $data[$field_id] = array(
            'name'  => isset($field['name']) ? sanitize_text_field($field['name']) : '',
            'type'  => isset($field['type']) ? sanitize_key($field['type']) : '',
            'value' => $this->sanitize_value(isset($field['value']) ? $field['value'] : ''),
            );
        }

        $form_name = get_the_title($form_id);
        $now       = current_time('mysql');

        // Custom plugin table — no core API exists for it.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $wpdb->insert(
            $this->table(),
            array(
            'form_id'    => absint($form_id),
            'form_name'  => $form_name ? $form_name : '',
            'form_data'  => wp_json_encode($data),
            'status'     => 0,
            'created_at' => $now,
            'updated_at' => $now,
            ),
            array('%d', '%s', '%s', '%d', '%s', '%s')
        );
    }

    /**
     * Recursively sanitize a field value while preserving array structure
     * (checkbox/multi-select values stay arrays instead of being flattened
     * into a comma-joined string).
     */
    private function sanitize_value($value)
    {
        if (is_array($value)) {
            return array_map(array($this, 'sanitize_value'), $value);
        }

        return sanitize_textarea_field((string) $value);
    }

    /* ---------------------------------------------------------------------
    * Admin menu
    * ------------------------------------------------------------------ */

    public function add_menu_page()
    {
        if (! $this->is_enabled()) {
            return;
        }

        add_submenu_page(
            'wpforms-overview',
            __('Entries', 'formrio-addons-for-wpforms'),
            sprintf(
                '%1$s <span class="wpforms-menu-new">&nbsp;%2$s</span>',
                __('Entries', 'formrio-addons-for-wpforms'),
                esc_html__('FAWPF!', 'formrio-addons-for-wpforms')
            ),
            'manage_options',
            self::PAGE_SLUG,
            array($this, 'render_page'),
            5
        );
    }

    public function render_page()
    {
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'formrio-addons-for-wpforms'), 403);
        }

        echo '<div id="fawpf-entries" class="fawpf-dashboard"></div>';
    }

    /**
     * Build the WHERE clause + prepared params shared by the list/export/stats queries.
     *
     * @return array{0:string,1:array} [where_sql, params]
     */
    private function build_where($args)
    {
        $where  = array('1=1');
        $params = array();

        if (! empty($args['form_id'])) {
            $where[]  = 'form_id = %d';
            $params[] = absint($args['form_id']);
        }

        if (isset($args['status']) && 'all' !== $args['status']) {
            $where[]  = 'status = %d';
            $params[] = 'read' === $args['status'] ? 1 : 0;
        }

        if (! empty($args['search'])) {
            $where[]  = 'form_data LIKE %s';
            $params[] = '%' . $GLOBALS['wpdb']->esc_like($args['search']) . '%';
        }

        if (! empty($args['date_from'])) {
            $where[]  = 'created_at >= %s';
            $params[] = sanitize_text_field($args['date_from']) . ' 00:00:00';
        }

        if (! empty($args['date_to'])) {
            $where[]  = 'created_at <= %s';
            $params[] = sanitize_text_field($args['date_to']) . ' 23:59:59';
        }

        return array(implode(' AND ', $where), $params);
    }

    /**
     * The authoritative list of a form's fields (id, label, type), read from
     * the form's own definition rather than derived from whatever entries
     * happen to be present — keeps table columns stable and complete even
     * when some entries are missing a conditionally-hidden field.
     */
    private function get_form_fields($form_id)
    {
        if (! function_exists('wpforms') || ! wpforms()->obj('form')) {
            return array();
        }

        $form = wpforms()->obj('form')->get($form_id);

        if (! $form || empty($form->post_content)) {
            return array();
        }

        $form_data = wpforms_decode($form->post_content);

        if (empty($form_data['fields']) || ! is_array($form_data['fields'])) {
            return array();
        }

        $fields = array();

        foreach ($form_data['fields'] as $field) {
            if (empty($field['id'])) {
                continue;
            }

            $fields[] = array(
            'id'    => (string) $field['id'],
            'label' => ! empty($field['label']) ? $field['label'] : sprintf(
            /* translators: %s: field ID. */
                __('Field #%s', 'formrio-addons-for-wpforms'),
                $field['id']
            ),
            'type'  => isset($field['type']) ? $field['type'] : '',
            );
        }

        return $fields;
    }

    private function format_row($row)
    {
        return array(
        'id'         => (int) $row['id'],
        'form_id'    => (int) $row['form_id'],
        'form_name'  => $row['form_name'],
        'form_data'  => json_decode($row['form_data'], true),
        'status'     => (int) $row['status'],
        'created_at' => $row['created_at'],
        'updated_at' => $row['updated_at'],
        );
    }

    /* ---------------------------------------------------------------------
    * AJAX: forms list (left sidebar, with per-form counts)
    * ------------------------------------------------------------------ */

    public function ajax_forms()
    {
        if (! check_ajax_referer('fawpf', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Invalid nonce.', 'formrio-addons-for-wpforms')));
        }

        if (! current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('You do not have permission to do this.', 'formrio-addons-for-wpforms')));
        }

        global $wpdb;

        $table = esc_sql($this->table());

     // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $counts = $wpdb->get_results(
            "SELECT form_id, COUNT(*) AS total, SUM(status = 0) AS unread FROM {$table} GROUP BY form_id", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            ARRAY_A
        );

        $counts_by_form = array();

        foreach ((array) $counts as $row) {
            $counts_by_form[(int) $row['form_id']] = array(
            'total'  => (int) $row['total'],
            'unread' => (int) $row['unread'],
            );
        }

        $forms = fawpf_get_forms();
        $list  = array();

        foreach ($forms as $form_id => $title) {
            $counts = isset($counts_by_form[$form_id]) ? $counts_by_form[$form_id] : array('total' => 0, 'unread' => 0);

            $list[] = array(
            'id'     => (int) $form_id,
            'title'  => $title,
            'total'  => $counts['total'],
            'unread' => $counts['unread'],
            );
        }

        wp_send_json_success($list);
    }

    /* ---------------------------------------------------------------------
    * AJAX: paginated / filtered entries list
    * ------------------------------------------------------------------ */

    public function ajax_list()
    {
        if (! check_ajax_referer('fawpf', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Invalid nonce.', 'formrio-addons-for-wpforms')));
        }

        if (! current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('You do not have permission to do this.', 'formrio-addons-for-wpforms')));
        }

        global $wpdb;

        $table = esc_sql($this->table());

        $args = array(
        'form_id'   => ! empty($_POST['form_id']) ? absint(wp_unslash($_POST['form_id'])) : 0,
        'status'    => ! empty($_POST['status']) ? sanitize_key(wp_unslash($_POST['status'])) : 'all',
        'search'    => ! empty($_POST['search']) ? sanitize_text_field(wp_unslash($_POST['search'])) : '',
        'date_from' => ! empty($_POST['date_from']) ? sanitize_text_field(wp_unslash($_POST['date_from'])) : '',
        'date_to'   => ! empty($_POST['date_to']) ? sanitize_text_field(wp_unslash($_POST['date_to'])) : '',
        );

        if (empty($args['form_id'])) {
            wp_send_json_success(
                array(
                'rows'   => array(),
                'total'  => 0,
                'fields' => array(),
                )
            );
        }

        list($where, $params) = $this->build_where($args);

        $page     = ! empty($_POST['page']) ? max(1, absint(wp_unslash($_POST['page']))) : 1;
        $per_page = ! empty($_POST['per_page']) ? max(1, min(100, absint(wp_unslash($_POST['per_page'])))) : 10;
        $offset   = ($page - 1) * $per_page;

        $orderby_map = array(
        'created_at' => 'created_at',
        'status'     => 'status',
        );
        $orderby_key = isset($_POST['orderby']) ? sanitize_key(wp_unslash($_POST['orderby'])) : '';
        $orderby     = isset($orderby_map[$orderby_key]) ? $orderby_map[$orderby_key] : 'created_at';
        $order   = ! empty($_POST['order']) && 'asc' === strtolower(sanitize_key(wp_unslash($_POST['order']))) ? 'ASC' : 'DESC';

     // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $total = (int) $wpdb->get_var(
            $wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE {$where}", $params) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        );

        $query_params   = $params;
        $query_params[] = $per_page;
        $query_params[] = $offset;

     // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$table} WHERE {$where} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                $query_params
            ),
            ARRAY_A
        );

        $formatted = array_map(array($this, 'format_row'), (array) $rows);

        wp_send_json_success(
            array(
            'rows'   => $formatted,
            'total'  => $total,
            'fields' => $this->get_form_fields($args['form_id']),
            )
        );
    }

    /* ---------------------------------------------------------------------
    * AJAX: single entry (re-fetched by id, never trusts client-echoed data)
    * ------------------------------------------------------------------ */

    public function ajax_get()
    {
        if (! check_ajax_referer('fawpf', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Invalid nonce.', 'formrio-addons-for-wpforms')));
        }

        if (! current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('You do not have permission to do this.', 'formrio-addons-for-wpforms')));
        }

        global $wpdb;

        $id = ! empty($_POST['id']) ? absint(wp_unslash($_POST['id'])) : 0;

        if (! $id) {
            wp_send_json_error(array('message' => __('Invalid entry ID.', 'formrio-addons-for-wpforms')));
        }

        $table = esc_sql($this->table());

        // Custom plugin table; $table is esc_sql()'d, the id goes through prepare().
        $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE id = %d", $id), ARRAY_A); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

        if (! $row) {
            wp_send_json_error(array('message' => __('Entry not found.', 'formrio-addons-for-wpforms')));
        }

        // Opening an entry is the explicit "read" action — mark it now.
        if (0 === (int) $row['status']) {
            // Custom plugin table — no core API; nothing to cache on a write.
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
            $wpdb->update(
                $table,
                array('status' => 1, 'updated_at' => current_time('mysql')),
                array('id' => $id),
                array('%d', '%s'),
                array('%d')
            );

            $row['status'] = 1;
        }

        wp_send_json_success(
            array(
            'entry'  => $this->format_row($row),
            'fields' => $this->get_form_fields($row['form_id']),
            )
        );
    }

    /* ---------------------------------------------------------------------
    * AJAX: bulk mark read / unread
    * ------------------------------------------------------------------ */

    public function ajax_update_status()
    {
        if (! check_ajax_referer('fawpf', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Invalid nonce.', 'formrio-addons-for-wpforms')));
        }

        if (! current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('You do not have permission to do this.', 'formrio-addons-for-wpforms')));
        }

        global $wpdb;

        $ids    = ! empty($_POST['ids']) && is_array($_POST['ids']) ? array_map('absint', wp_unslash($_POST['ids'])) : array();
        $status = ! empty($_POST['status']) && 'read' === sanitize_key(wp_unslash($_POST['status'])) ? 1 : 0;

        if (empty($ids)) {
            wp_send_json_error(array('message' => __('No entries selected.', 'formrio-addons-for-wpforms')));
        }

        $table        = esc_sql($this->table());
        $placeholders = implode(',', array_fill(0, count($ids), '%d'));

        // Custom plugin table; $table is esc_sql()'d and $placeholders is a
        // generated list of %d tokens — every value goes through prepare().
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $wpdb->query(
            $wpdb->prepare(
                "UPDATE {$table} SET status = %d, updated_at = %s WHERE id IN ({$placeholders})",
                array_merge(array($status, current_time('mysql')), $ids)
            )
        );
        // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

        wp_send_json_success();
    }

    /* ---------------------------------------------------------------------
    * AJAX: bulk delete
    * ------------------------------------------------------------------ */

    public function ajax_delete()
    {
        if (! check_ajax_referer('fawpf', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Invalid nonce.', 'formrio-addons-for-wpforms')));
        }

        if (! current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('You do not have permission to do this.', 'formrio-addons-for-wpforms')));
        }

        global $wpdb;

        $ids = ! empty($_POST['ids']) && is_array($_POST['ids']) ? array_map('absint', wp_unslash($_POST['ids'])) : array();

        if (empty($ids)) {
            wp_send_json_error(array('message' => __('No entries selected.', 'formrio-addons-for-wpforms')));
        }

        $table        = esc_sql($this->table());
        $placeholders = implode(',', array_fill(0, count($ids), '%d'));

     // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->query(
            $wpdb->prepare( // phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
                "DELETE FROM {$table} WHERE id IN ({$placeholders})", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                $ids
            )
        );

        wp_send_json_success();
    }

    /* ---------------------------------------------------------------------
    * AJAX: submissions-per-day stats (chart)
    * ------------------------------------------------------------------ */

    public function ajax_stats()
    {
        if (! check_ajax_referer('fawpf', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Invalid nonce.', 'formrio-addons-for-wpforms')));
        }

        if (! current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('You do not have permission to do this.', 'formrio-addons-for-wpforms')));
        }

        global $wpdb;

        $form_id = ! empty($_POST['form_id']) ? absint(wp_unslash($_POST['form_id'])) : 0;

        if (! $form_id) {
            wp_send_json_success(array());
        }

        $table = esc_sql($this->table());

     // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $rows = $wpdb->get_results(
            $wpdb->prepare(
                // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                "SELECT DATE(created_at) AS day, COUNT(*) AS total FROM {$table}
				WHERE form_id = %d AND created_at >= %s
				GROUP BY DATE(created_at)
				ORDER BY day ASC",
                $form_id,
                gmdate('Y-m-d 00:00:00', strtotime('-29 days'))
            ),
            ARRAY_A
        );

        $by_day = array();
        foreach ((array) $rows as $row) {
            $by_day[$row['day']] = (int) $row['total'];
        }

        $stats = array();
        for ($i = 29; $i >= 0; $i--) {
            $day     = gmdate('Y-m-d', strtotime("-{$i} days"));
            $stats[] = array(
            'day'   => $day,
            'total' => isset($by_day[$day]) ? $by_day[$day] : 0,
            );
        }

        wp_send_json_success($stats);
    }

    /* ---------------------------------------------------------------------
    * CSV export — streamed directly, nothing ever written to disk.
    * ------------------------------------------------------------------ */

    public function maybe_export_csv()
    {
        if (empty($_GET['fawpf_export']) || empty($_GET['page']) || self::PAGE_SLUG !== sanitize_text_field(wp_unslash($_GET['page']))) {
            return;
        }

        if (! isset($_GET['nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['nonce'])), 'fawpf')) {
            wp_die(esc_html__('Invalid or expired export link.', 'formrio-addons-for-wpforms'));
        }

        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to export this data.', 'formrio-addons-for-wpforms'));
        }

        global $wpdb;

        $table = esc_sql($this->table());

        $args = array(
        'form_id'   => ! empty($_GET['form_id']) ? absint(wp_unslash($_GET['form_id'])) : 0,
        'status'    => ! empty($_GET['status']) ? sanitize_key(wp_unslash($_GET['status'])) : 'all',
        'search'    => ! empty($_GET['search']) ? sanitize_text_field(wp_unslash($_GET['search'])) : '',
        'date_from' => ! empty($_GET['date_from']) ? sanitize_text_field(wp_unslash($_GET['date_from'])) : '',
        'date_to'   => ! empty($_GET['date_to']) ? sanitize_text_field(wp_unslash($_GET['date_to'])) : '',
        );

        if (empty($args['form_id'])) {
            wp_die(esc_html__('Please select a form to export.', 'formrio-addons-for-wpforms'));
        }

        list($where, $params) = $this->build_where($args);

     // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $rows = $wpdb->get_results(
            $wpdb->prepare("SELECT * FROM {$table} WHERE {$where} ORDER BY created_at DESC", $params), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            ARRAY_A
        );

        $fields    = $this->get_form_fields($args['form_id']);
        $form_name = ! empty($rows) ? $rows[0]['form_name'] : get_the_title($args['form_id']);

        $filename = sanitize_file_name($form_name . '-entries-' . gmdate('Y-m-d') . '.csv');

        nocache_headers();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w'); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_fopen

        // Header row.
        $header = array(__('Date', 'formrio-addons-for-wpforms'), __('Status', 'formrio-addons-for-wpforms'));
        foreach ($fields as $field) {
            $header[] = $field['label'];
        }
        fputcsv($out, $header);

        foreach ((array) $rows as $row) {
            $data = json_decode($row['form_data'], true);

            $line = array(
            $row['created_at'],
            (int) $row['status'] === 1 ? __('Read', 'formrio-addons-for-wpforms') : __('Unread', 'formrio-addons-for-wpforms'),
            );

            foreach ($fields as $field) {
                $value = isset($data[$field['id']]['value']) ? $data[$field['id']]['value'] : '';
                $line[] = is_array($value) ? implode(', ', $value) : $value;
            }

            fputcsv($out, $line);
        }

        fclose($out); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose

        exit;
    }

    public static function instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }
}

Entries::instance();
