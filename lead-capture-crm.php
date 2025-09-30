<?php
/**
 * Plugin Name: Lead Capture & CRM Integration
 * Description: Captures leads from a form and sends them to a CRM via REST API.
 * Version: 1.0
 * Author: Jahanzaib Butt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class LeadCaptureCRM {

    private $api_url = "https://example-crm.com/api/leads"; // Replace with your CRM API endpoint
    private $api_key = "YOUR_API_KEY"; // Replace with your API key

    public function __construct() {
        add_shortcode('lead_capture_form', [$this, 'render_form']);
        add_action('init', [$this, 'handle_form_submission']);
    }

    // Render the form
    public function render_form() {
        ob_start(); ?>
        <form method="post">
            <p>
                <label for="lead_name">Name</label><br>
                <input type="text" name="lead_name" required>
            </p>
            <p>
                <label for="lead_email">Email</label><br>
                <input type="email" name="lead_email" required>
            </p>
            <p>
                <label for="lead_phone">Phone</label><br>
                <input type="text" name="lead_phone">
            </p>
            <input type="hidden" name="lead_capture_nonce" value="<?php echo wp_create_nonce('lead_capture_form'); ?>">
            <p><input type="submit" name="lead_capture_submit" value="Submit"></p>
        </form>
        <?php return ob_get_clean();
    }

    // Handle form submission
    public function handle_form_submission() {
        if ( isset($_POST['lead_capture_submit']) ) {
            
            // Verify nonce
            if ( ! isset($_POST['lead_capture_nonce']) || ! wp_verify_nonce($_POST['lead_capture_nonce'], 'lead_capture_form') ) {
                wp_die('Security check failed');
            }

            $name  = sanitize_text_field($_POST['lead_name']);
            $email = sanitize_email($_POST['lead_email']);
            $phone = sanitize_text_field($_POST['lead_phone']);

            // Save to WordPress DB
            global $wpdb;
            $table = $wpdb->prefix . 'leads';
            $wpdb->insert($table, [
                'name'  => $name,
                'email' => $email,
                'phone' => $phone,
                'created_at' => current_time('mysql')
            ]);

            // Send to CRM
            $response = wp_remote_post($this->api_url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->api_key,
                    'Content-Type'  => 'application/json',
                ],
                'body' => json_encode([
                    'name'  => $name,
                    'email' => $email,
                    'phone' => $phone,
                ]),
            ]);

            if ( is_wp_error($response) ) {
                wp_die('Error sending lead to CRM');
            }

            wp_redirect(add_query_arg('lead_success', '1', wp_get_referer()));
            exit;
        }
    }
}

// Create leads table on plugin activation
function lead_capture_crm_install() {
    global $wpdb;
    $table = $wpdb->prefix . 'leads';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(20) DEFAULT '' NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'lead_capture_crm_install');

// Initialize plugin
new LeadCaptureCRM();