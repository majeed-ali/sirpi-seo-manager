<?php
/**
 * Plugin Name: Sirpi SEO Manager
 * Description: A comprehensive SEO plugin for WordPress with meta tags, XML sitemaps, Open Graph, Twitter Cards, and breadcrumbs.
 * Version: 1.0.7
 * Author: Abdul Majeed Ali
 * Author URI: https://sirpisoftwares.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sirpi-seo-manager
 * Domain Path: /languages
 *
 * @package SIRPI_SEO_Manager
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Bail out if another copy of the plugin is already loaded (prevents "Cannot redeclare" fatals).
// Note: only check the constant. PHP registers this file's classes before running it,
// so class_exists( 'SIRPI_SEO_Manager' ) is already true on the first and only load.
if ( defined( 'SIRPI_SEO_MANAGER_VERSION' ) ) {
    // Tell the admin instead of failing silently, and show where the other copy lives.
    add_action(
        'admin_notices',
        function () {
            if ( ! current_user_can( 'activate_plugins' ) ) {
                return;
            }
            $where = '';
            if ( class_exists( 'SIRPI_SEO_Manager', false ) ) {
                $reflection = new ReflectionClass( 'SIRPI_SEO_Manager' );
                $where      = (string) $reflection->getFileName();
            }
            $loaded_version = defined( 'SIRPI_SEO_MANAGER_VERSION' ) ? SIRPI_SEO_MANAGER_VERSION : 'unknown';
            echo '<div class="notice notice-error"><p><strong>Sirpi SEO Manager 1.0.7 is installed but NOT running</strong>, because another copy (version ' . esc_html( $loaded_version ) . ') is already loaded'
                . ( $where ? ' from: <code>' . esc_html( $where ) . '</code>' : '' )
                . '. Remove or disable that copy to use this version.</p></div>';
        }
    );
    return;
}

// Define plugin constants.
define( 'SIRPI_SEO_MANAGER_VERSION', '1.0.7' );
define( 'SIRPI_SEO_MANAGER_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SIRPI_SEO_MANAGER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SIRPI_SEO_MANAGER_ICON', 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyBpZD0iTGF5ZXJfMSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB2ZXJzaW9uPSIxLjEiIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB2aWV3Qm94PSIwIDAgMjU2IDI1NiI+CiAgPCEtLSBHZW5lcmF0b3I6IEFkb2JlIElsbHVzdHJhdG9yIDI5LjYuMSwgU1ZHIEV4cG9ydCBQbHVnLUluIC4gU1ZHIFZlcnNpb246IDIuMS4xIEJ1aWxkIDkpICAtLT4KICA8ZGVmcz4KICAgIDxzdHlsZT4KICAgICAgLnN0MCB7CiAgICAgICAgZmlsbDogdXJsKCNsaW5lYXItZ3JhZGllbnQpOwogICAgICB9CiAgICA8L3N0eWxlPgogICAgPGxpbmVhckdyYWRpZW50IGlkPSJsaW5lYXItZ3JhZGllbnQiIHgxPSI5LjQ4IiB5MT0iMTI4IiB4Mj0iMjQ2LjUyIiB5Mj0iMTI4IiBncmFkaWVudFVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+CiAgICAgIDxzdG9wIG9mZnNldD0iMCIgc3RvcC1jb2xvcj0iI2JmMGEwMCIvPgogICAgICA8c3RvcCBvZmZzZXQ9IjEiIHN0b3AtY29sb3I9IiNmZjc3MTUiLz4KICAgIDwvbGluZWFyR3JhZGllbnQ+CiAgPC9kZWZzPgogIDxwYXRoIGNsYXNzPSJzdDAiIGQ9Ik0xNTYuODEsNDcuMDhjMTkuNDgsMCwzNy4xNSw3LjkzLDQ5Ljk2LDIwLjY4LDEyLjc5LDEyLjc5LDIwLjY4LDMwLjQyLDIwLjY4LDQ5Ljk0LDAsMTQuMjUtNC4yNCwyNy41Ni0xMS41LDM4LjY1bDMwLjU3LDMzLjMxLTIxLjA4LDE5LjI3LTI5LjUxLTMyLjQyYy0xMS4xOSw3LjQ2LTI0LjY3LDExLjgtMzkuMTIsMTEuOC0xNi4wOSwwLTMwLjk0LTUuNC00Mi44Mi0xNC40Ny03LjQxLDcuNDYtMTQuNDksMTQuNTYtMjAuNDUsMjAuNTJsLTQwLjk1LTQwLjQ1LTI4Ljc4LDI3Ljk1LTE0LjMzLTE0LjMzaDBsNDMuMzYtNDIuMTRjMTMuNTQsMTMuNTQsMjYuOTMsMjYuOTMsNDAuNiw0MC40M2w2LjM1LTYuNGMtOC41Ni0xMS42OS0xMy42LTI2LjA4LTEzLjYtNDEuNywwLTE5LjQ4LDcuOTMtMzcuMTUsMjAuNjgtNDkuOTQsMTIuNzktMTIuODMsMzAuNDItMjAuNyw0OS45NC0yMC43aDBaTTExMC42MywxNDguNDdsMjguMjItMjguNDktMTYuOC0xNi44LDQ3LjI2LS40MnY0Ny42OGwtMTYuMTQtMTYuMTRjLTguMSw4LjItMTguMywxOC41Mi0yOC42LDI4LjkxLDkuMTIsNi42NSwyMC4zOSwxMC42MSwzMi41NCwxMC42MSwxNS4yNiwwLDI5LjExLTYuMjEsMzkuMS0xNi4yMiwxMC4wMS0xMC4wMSwxNi4yMi0yMy44NCwxNi4yMi0zOS4xcy02LjIxLTI5LjExLTE2LjIyLTM5LjFoMGMtMTAuMDEtMTAuMDEtMjMuODQtMTYuMjItMzkuMS0xNi4yMnMtMjkuMTEsNi4yMS0zOS4xLDE2LjIyYy0xMC4wMSwxMC4wMS0xNi4yMiwyMy44NC0xNi4yMiwzOS4xLDAsMTEuMDMsMy4yNiwyMS4zMyw4Ljg1LDI5Ljk3aDBaIi8+Cjwvc3ZnPg==' );

/**
 * Main plugin class.
 */
class SIRPI_SEO_Manager {

    /**
     * Singleton instance.
     *
     * @var SIRPI_SEO_Manager
     */
    private static $instance = null;

    /**
     * Guard used while reading raw Elementor page settings.
     *
     * @var bool
     */
    private $bypass_page_settings_filter = false;

    /**
     * Elementor documents that already got the SEO controls (keyed by object id).
     *
     * @var array
     */
    private $elementor_registered = array();

    /**
     * Get singleton instance.
     *
     * @return SIRPI_SEO_Manager
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize WordPress hooks.
     */
    private function init_hooks() {
        // Admin hooks.
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
        add_action( 'add_meta_boxes', array( $this, 'add_seo_meta_boxes' ) );
        add_action( 'save_post', array( $this, 'save_seo_meta_data' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'add_plugin_action_links' ) );

        // Frontend hooks.
        add_action( 'wp_head', array( $this, 'render_meta_tags' ), 1 );
        add_action( 'wp_head', array( $this, 'render_open_graph_tags' ), 2 );
        add_action( 'wp_head', array( $this, 'render_twitter_card_tags' ), 3 );
        add_action( 'wp_head', array( $this, 'render_canonical_url' ), 4 );
        remove_action( 'wp_head', 'rel_canonical' ); // Avoid a duplicate canonical tag from core.

        // Title tag filter (instead of outputting <title> directly).
        add_filter( 'pre_get_document_title', array( $this, 'filter_document_title' ), 10, 1 );

        // XML Sitemap.
        add_action( 'init', array( $this, 'init_sitemap' ) );
        add_action( 'wp', array( $this, 'handle_sitemap_request' ) );

        // Breadcrumbs.
        add_filter( 'sirpi_seo_breadcrumb', array( $this, 'generate_breadcrumbs' ) );

        // Admin list table columns.
        add_action( 'admin_init', array( $this, 'add_post_list_columns' ) );

        // Elementor integration: SEO panel inside the Elementor editor (Page Settings).
        // Documented Elementor hooks for adding Page Settings controls (posts, pages and custom post types).
        add_action( 'elementor/element/wp-page/document_settings/after_section_end', array( $this, 'register_elementor_controls' ), 10, 1 );
        add_action( 'elementor/element/wp-post/document_settings/after_section_end', array( $this, 'register_elementor_controls' ), 10, 1 );
        add_action( 'elementor/document/after_save', array( $this, 'save_elementor_settings' ), 10, 2 );
        add_filter( 'get_post_metadata', array( $this, 'inject_elementor_page_settings' ), 10, 4 );

        // Activation / Deactivation hooks.
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
    }

    /**
     * Plugin activation.
     */
    public function activate() {
        if ( ! get_option( 'sirpi_seo_manager_settings' ) ) {
            add_option( 'sirpi_seo_manager_settings', $this->get_default_settings() );
        }

        // Flush rewrite rules for sitemap.
        $this->init_sitemap();
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation.
     */
    public function deactivate() {
        flush_rewrite_rules();
    }

    /**
     * Enqueue admin assets.
     *
     * @param string $hook The current admin page hook.
     */
    public function enqueue_admin_assets( $hook ) {
        if ( 'post.php' === $hook || 'post-new.php' === $hook || 'settings_page_sirpi-seo-manager' === $hook || 'toplevel_page_sirpi-seo-manager' === $hook ) {
            wp_enqueue_media();

            wp_enqueue_style(
                'sirpi-seo-manager-admin',
                SIRPI_SEO_MANAGER_PLUGIN_URL . 'assets/admin.css',
                array(),
                SIRPI_SEO_MANAGER_VERSION
            );

            wp_enqueue_script(
                'sirpi-seo-manager-admin',
                SIRPI_SEO_MANAGER_PLUGIN_URL . 'assets/admin.js',
                array( 'jquery' ),
                SIRPI_SEO_MANAGER_VERSION,
                true
            );

            wp_localize_script(
                'sirpi-seo-manager-admin',
                'sirpiAdmin',
                array(
                    'siteName'    => get_bloginfo( 'name' ),
                    'separator'   => $this->get_settings()['separator'] ?? '|',
                    'mediaTitle'  => __( 'Select Image', 'sirpi-seo-manager' ),
                    'mediaButton' => __( 'Use Image', 'sirpi-seo-manager' ),
                )
            );
        }
    }

    /**
     * Add admin menu pages.
     */
    public function add_admin_menu() {
        add_menu_page(
            __( 'SEO Manager', 'sirpi-seo-manager' ),
            __( 'SEO', 'sirpi-seo-manager' ),
            'manage_options',
            'sirpi-seo-manager',
            array( $this, 'render_settings_page' ),
            SIRPI_SEO_MANAGER_ICON,
            81
        );

        add_submenu_page(
            'sirpi-seo-manager',
            __( 'SEO Settings', 'sirpi-seo-manager' ),
            __( 'Settings', 'sirpi-seo-manager' ),
            'manage_options',
            'sirpi-seo-manager',
            array( $this, 'render_settings_page' )
        );
    }

    /**
     * Register plugin settings.
     */
    public function register_settings() {
        register_setting(
            'sirpi_seo_manager_settings_group',
            'sirpi_seo_manager_settings',
            array( $this, 'sanitize_settings' )
        );

        $sections = array(
            'sirpi_seo_general'  => array(
                'title'       => __( 'General', 'sirpi-seo-manager' ),
                'description' => __( 'Turn SEO features on or off.', 'sirpi-seo-manager' ),
                'fields'      => array(
                    'enable_meta_tags'   => array(
                        'title' => __( 'Meta Tags', 'sirpi-seo-manager' ),
                        'type'  => 'checkbox',
                        'help'  => __( 'Output meta description, keywords and robots tags.', 'sirpi-seo-manager' ),
                    ),
                    'enable_breadcrumbs' => array(
                        'title' => __( 'Breadcrumbs', 'sirpi-seo-manager' ),
                        'type'  => 'checkbox',
                        'help'  => __( 'Enable the sirpi_seo_breadcrumbs() template tag.', 'sirpi-seo-manager' ),
                    ),
                    'separator'          => array(
                        'title'   => __( 'Title Separator', 'sirpi-seo-manager' ),
                        'type'    => 'select',
                        'options' => array( '|', '-', '•', '~', '—', '»' ),
                        'help'    => __( 'Used between the page title and site name, e.g. "About | Site".', 'sirpi-seo-manager' ),
                    ),
                    'meta_keywords'      => array(
                        'title' => __( 'Default Keywords', 'sirpi-seo-manager' ),
                        'type'  => 'text',
                        'help'  => __( 'Comma separated. Used when a page has no focus keyword.', 'sirpi-seo-manager' ),
                    ),
                ),
            ),
            'sirpi_seo_homepage' => array(
                'title'       => __( 'Homepage', 'sirpi-seo-manager' ),
                'description' => __( 'Title and description for the homepage. A static front page can override these in its own SEO box.', 'sirpi-seo-manager' ),
                'fields'      => array(
                    'home_title'       => array(
                        'title' => __( 'Homepage Title', 'sirpi-seo-manager' ),
                        'type'  => 'text',
                    ),
                    'home_description' => array(
                        'title' => __( 'Homepage Description', 'sirpi-seo-manager' ),
                        'type'  => 'textarea',
                        'help'  => __( 'Recommended: up to 160 characters.', 'sirpi-seo-manager' ),
                    ),
                ),
            ),
            'sirpi_seo_social'   => array(
                'title'       => __( 'Social Sharing', 'sirpi-seo-manager' ),
                'description' => __( 'How pages look when shared on Facebook, WhatsApp, LinkedIn and X (Twitter).', 'sirpi-seo-manager' ),
                'fields'      => array(
                    'enable_open_graph'    => array(
                        'title' => __( 'Open Graph Tags', 'sirpi-seo-manager' ),
                        'type'  => 'checkbox',
                    ),
                    'enable_twitter_cards' => array(
                        'title' => __( 'Twitter Cards', 'sirpi-seo-manager' ),
                        'type'  => 'checkbox',
                    ),
                    'twitter_handle'       => array(
                        'title'       => __( 'X / Twitter Username', 'sirpi-seo-manager' ),
                        'type'        => 'text',
                        'placeholder' => '@yourbrand',
                    ),
                ),
            ),
            'sirpi_seo_verify'   => array(
                'title'       => __( 'Webmaster Verification', 'sirpi-seo-manager' ),
                'description' => __( 'Paste only the content value of the verification meta tag.', 'sirpi-seo-manager' ),
                'fields'      => array(
                    'google_verify' => array(
                        'title' => __( 'Google Search Console', 'sirpi-seo-manager' ),
                        'type'  => 'text',
                    ),
                    'bing_verify'   => array(
                        'title' => __( 'Bing Webmaster Tools', 'sirpi-seo-manager' ),
                        'type'  => 'text',
                    ),
                ),
            ),
            'sirpi_seo_sitemap'  => array(
                'title'       => __( 'XML Sitemap', 'sirpi-seo-manager' ),
                'description' => '',
                'fields'      => array(
                    'enable_sitemap' => array(
                        'title' => __( 'XML Sitemap', 'sirpi-seo-manager' ),
                        'type'  => 'checkbox',
                        'help'  => sprintf(
                            /* translators: 1: sitemap URL, 2: sitemap index URL. */
                            __( 'Sitemap: %1$s — Index: %2$s. If the links show a 404, go to Settings → Permalinks and click Save.', 'sirpi-seo-manager' ),
                            '<a href="' . esc_url( home_url( '/sitemap.xml' ) ) . '" target="_blank" rel="noopener">' . esc_html( home_url( '/sitemap.xml' ) ) . '</a>',
                            '<a href="' . esc_url( home_url( '/sitemap-index.xml' ) ) . '" target="_blank" rel="noopener">' . esc_html( home_url( '/sitemap-index.xml' ) ) . '</a>'
                        ),
                    ),
                ),
            ),
        );

        foreach ( $sections as $section_id => $section ) {
            $description = $section['description'];
            add_settings_section(
                $section_id,
                $section['title'],
                function () use ( $description ) {
                    if ( '' !== $description ) {
                        echo '<p>' . esc_html( $description ) . '</p>';
                    }
                },
                'sirpi-seo-manager'
            );

            foreach ( $section['fields'] as $field_id => $field ) {
                add_settings_field(
                    $field_id,
                    $field['title'],
                    array( $this, 'render_settings_field' ),
                    'sirpi-seo-manager',
                    $section_id,
                    array(
                        'field_id'    => $field_id,
                        'type'        => $field['type'],
                        'options'     => isset( $field['options'] ) ? $field['options'] : array(),
                        'help'        => isset( $field['help'] ) ? $field['help'] : '',
                        'placeholder' => isset( $field['placeholder'] ) ? $field['placeholder'] : '',
                        'label_for'   => $field_id,
                    )
                );
            }
        }
    }

    /**
     * Render a settings field.
     *
     * @param array $args Field arguments.
     */
    public function render_settings_field( $args ) {
        $options     = $this->get_settings();
        $field_id    = $args['field_id'];
        $type        = $args['type'];
        $value       = isset( $options[ $field_id ] ) ? $options[ $field_id ] : '';
        $name        = 'sirpi_seo_manager_settings[' . $field_id . ']';
        $placeholder = isset( $args['placeholder'] ) ? $args['placeholder'] : '';

        switch ( $type ) {
            case 'checkbox':
                ?>
                <label>
                    <input type="checkbox" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( 1, (int) $value ); ?> />
                    <?php esc_html_e( 'Enable', 'sirpi-seo-manager' ); ?>
                </label>
                <?php
                break;

            case 'text':
                ?>
                <input type="text" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" class="regular-text" />
                <?php
                break;

            case 'textarea':
                ?>
                <textarea id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="4" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
                <?php
                break;

            case 'select':
                ?>
                <select id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $name ); ?>">
                    <?php foreach ( $args['options'] as $option ) : ?>
                        <option value="<?php echo esc_attr( $option ); ?>" <?php selected( $value, $option ); ?>><?php echo esc_html( $option ); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php
                break;
        }

        if ( ! empty( $args['help'] ) ) {
            echo '<p class="description">' . wp_kses(
                $args['help'],
                array(
                    'a' => array(
                        'href'   => array(),
                        'target' => array(),
                        'rel'    => array(),
                    ),
                )
            ) . '</p>';
        }
    }

    /**
     * Sanitize settings before saving.
     *
     * @param array $input The input data.
     * @return array Sanitized data.
     */
    public function sanitize_settings( $input ) {
        $sanitized = array();

        $sanitized['enable_meta_tags']     = isset( $input['enable_meta_tags'] ) ? 1 : 0;
        $sanitized['enable_open_graph']    = isset( $input['enable_open_graph'] ) ? 1 : 0;
        $sanitized['enable_twitter_cards'] = isset( $input['enable_twitter_cards'] ) ? 1 : 0;
        $sanitized['enable_sitemap']       = isset( $input['enable_sitemap'] ) ? 1 : 0;
        $sanitized['enable_breadcrumbs']   = isset( $input['enable_breadcrumbs'] ) ? 1 : 0;
        $sanitized['home_title']           = isset( $input['home_title'] ) ? sanitize_text_field( $input['home_title'] ) : '';
        $sanitized['home_description']     = isset( $input['home_description'] ) ? sanitize_textarea_field( $input['home_description'] ) : '';
        $sanitized['meta_keywords']        = isset( $input['meta_keywords'] ) ? sanitize_text_field( $input['meta_keywords'] ) : '';

        $allowed_separators     = array( '|', '-', '•', '~', '—', '»' );
        $sanitized['separator'] = isset( $input['separator'] ) && in_array( $input['separator'], $allowed_separators, true ) ? $input['separator'] : '|';

        $sanitized['google_verify']  = isset( $input['google_verify'] ) ? sanitize_text_field( $input['google_verify'] ) : '';
        $sanitized['bing_verify']    = isset( $input['bing_verify'] ) ? sanitize_text_field( $input['bing_verify'] ) : '';
        $sanitized['twitter_handle'] = isset( $input['twitter_handle'] ) ? sanitize_text_field( $input['twitter_handle'] ) : '';

        return $sanitized;
    }

    /**
     * Add SEO columns to post list screens for all public post types.
     */
    public function add_post_list_columns() {
        $post_types = get_post_types( array( 'public' => true ), 'names' );
        foreach ( $post_types as $post_type ) {
            add_filter( "manage_{$post_type}_posts_columns", array( $this, 'add_seo_columns' ) );
            add_action( "manage_{$post_type}_posts_custom_column", array( $this, 'render_seo_column' ), 10, 2 );
        }
    }

    /**
     * Add SEO Meta Title and Description columns.
     *
     * @param array $columns The existing columns.
     * @return array Modified columns.
     */
    public function add_seo_columns( $columns ) {
        $columns['sirpi_meta_title']       = __( 'SEO Title', 'sirpi-seo-manager' );
        $columns['sirpi_meta_description'] = __( 'SEO Desc', 'sirpi-seo-manager' );
        return $columns;
    }

    /**
     * Render SEO column content.
     *
     * @param string $column  Column name.
     * @param int    $post_id Post ID.
     */
    public function render_seo_column( $column, $post_id ) {
        if ( 'sirpi_meta_title' === $column ) {
            $meta_title = get_post_meta( $post_id, '_sirpi_meta_title', true );
            echo ! empty( $meta_title ) ? esc_html( $meta_title ) : '&mdash;';
        }
        if ( 'sirpi_meta_description' === $column ) {
            $meta_desc = get_post_meta( $post_id, '_sirpi_meta_description', true );
            echo ! empty( $meta_desc ) ? esc_html( $meta_desc ) : '&mdash;';
        }
    }

    /**
     * Render the settings page.
     */
    public function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <?php settings_errors(); ?>
            <p><?php esc_html_e( 'Per-page SEO (title, description, image, noindex) is set in each page\'s "SEO Settings" box in the block editor, or in Elementor under Page Settings (gear icon) → SEO Settings.', 'sirpi-seo-manager' ); ?></p>
            <form action="options.php" method="post">
                <?php
                settings_fields( 'sirpi_seo_manager_settings_group' );
                do_settings_sections( 'sirpi-seo-manager' );
                submit_button( __( 'Save Settings', 'sirpi-seo-manager' ) );
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Add SEO meta box to posts and pages.
     */
    public function add_seo_meta_boxes() {
        $post_types = get_post_types( array( 'public' => true ), 'names' );

        foreach ( $post_types as $post_type ) {
            add_meta_box(
                'sirpi-seo-manager-metabox',
                __( 'SEO Settings', 'sirpi-seo-manager' ),
                array( $this, 'render_seo_meta_box' ),
                $post_type,
                'normal',
                'high'
            );
        }
    }

    /**
     * Render the SEO meta box.
     *
     * @param WP_Post $post The post object.
     */
    public function render_seo_meta_box( $post ) {
        wp_nonce_field( 'sirpi_seo_manager_meta_nonce', 'sirpi_seo_manager_meta_nonce' );

        $meta_title       = get_post_meta( $post->ID, '_sirpi_meta_title', true );
        $meta_description = get_post_meta( $post->ID, '_sirpi_meta_description', true );
        $focus_keyword    = get_post_meta( $post->ID, '_sirpi_focus_keyword', true );
        $og_image_id      = get_post_meta( $post->ID, '_sirpi_og_image_id', true );
        $noindex          = get_post_meta( $post->ID, '_sirpi_noindex', true );
        $nofollow         = get_post_meta( $post->ID, '_sirpi_nofollow', true );
        $canonical_url    = get_post_meta( $post->ID, '_sirpi_canonical_url', true );
        ?>
        <div class="sirpi-seo-manager-metabox">
            <div class="sirpi-seo-field">
                <label for="sirpi_meta_title"><?php esc_html_e( 'SEO Title', 'sirpi-seo-manager' ); ?></label>
                <input type="text" id="sirpi_meta_title" name="sirpi_meta_title" value="<?php echo esc_attr( $meta_title ); ?>" class="large-text" placeholder="<?php echo esc_attr( wp_trim_words( get_the_title( $post ), 10 ) ); ?>" />
                <p class="description"><?php esc_html_e( 'Leave empty to use the default post title.', 'sirpi-seo-manager' ); ?></p>
                <div class="sirpi-seo-preview">
                    <strong><?php esc_html_e( 'Preview:', 'sirpi-seo-manager' ); ?></strong>
                    <span id="sirpi_title_preview"><?php echo esc_html( $this->get_meta_title( $post ) ); ?></span>
                </div>
            </div>

            <div class="sirpi-seo-field">
                <label for="sirpi_meta_description"><?php esc_html_e( 'Meta Description', 'sirpi-seo-manager' ); ?></label>
                <textarea id="sirpi_meta_description" name="sirpi_meta_description" rows="3" class="large-text" placeholder="<?php esc_attr_e( 'Enter a brief description...', 'sirpi-seo-manager' ); ?>" maxlength="160"><?php echo esc_textarea( $meta_description ); ?></textarea>
                <p class="description">
                    <span id="sirpi_desc_chars"><?php echo esc_html( strlen( $meta_description ) ); ?></span>/160 <?php esc_html_e( 'characters', 'sirpi-seo-manager' ); ?>
                </p>
            </div>

            <div class="sirpi-seo-field">
                <label for="sirpi_focus_keyword"><?php esc_html_e( 'Focus Keyword', 'sirpi-seo-manager' ); ?></label>
                <input type="text" id="sirpi_focus_keyword" name="sirpi_focus_keyword" value="<?php echo esc_attr( $focus_keyword ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g., SEO plugin', 'sirpi-seo-manager' ); ?>" />
                <p class="description"><?php esc_html_e( 'Enter the main keyword you want this post to rank for.', 'sirpi-seo-manager' ); ?></p>
            </div>

            <div class="sirpi-seo-field">
                <label for="sirpi_og_image"><?php esc_html_e( 'Open Graph Image', 'sirpi-seo-manager' ); ?></label>
                <div class="sirpi-seo-image-upload">
                    <input type="hidden" id="sirpi_og_image_id" name="sirpi_og_image_id" value="<?php echo esc_attr( $og_image_id ); ?>" />
                    <div id="sirpi_og_image_preview">
                        <?php if ( $og_image_id ) : ?>
                            <?php echo wp_get_attachment_image( $og_image_id, 'medium' ); ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="button sirpi-upload-image-btn"><?php esc_html_e( 'Select Image', 'sirpi-seo-manager' ); ?></button>
                    <button type="button" class="button sirpi-remove-image-btn" <?php echo $og_image_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Remove Image', 'sirpi-seo-manager' ); ?></button>
                </div>
                <p class="description"><?php esc_html_e( 'Recommended size: 1200x630 pixels.', 'sirpi-seo-manager' ); ?></p>
            </div>

            <div class="sirpi-seo-field">
                <label for="sirpi_canonical_url"><?php esc_html_e( 'Canonical URL', 'sirpi-seo-manager' ); ?></label>
                <input type="url" id="sirpi_canonical_url" name="sirpi_canonical_url" value="<?php echo esc_url( $canonical_url ); ?>" class="large-text" placeholder="<?php echo esc_url( get_permalink( $post ) ); ?>" />
                <p class="description"><?php esc_html_e( 'Override the default canonical URL if needed.', 'sirpi-seo-manager' ); ?></p>
            </div>

            <div class="sirpi-seo-field sirpi-seo-field-checkboxes">
                <label><?php esc_html_e( 'Robot Meta', 'sirpi-seo-manager' ); ?></label>
                <div class="sirpi-seo-checkboxes">
                    <label>
                        <input type="checkbox" name="sirpi_noindex" value="1" <?php checked( 1, $noindex ); ?> />
                        <?php esc_html_e( 'No Index', 'sirpi-seo-manager' ); ?>
                    </label>
                    <label>
                        <input type="checkbox" name="sirpi_nofollow" value="1" <?php checked( 1, $nofollow ); ?> />
                        <?php esc_html_e( 'No Follow', 'sirpi-seo-manager' ); ?>
                    </label>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Save SEO meta data.
     *
     * @param int $post_id The post ID.
     */
    public function save_seo_meta_data( $post_id ) {
        // Verify nonce.
        if ( ! isset( $_POST['sirpi_seo_manager_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sirpi_seo_manager_meta_nonce'] ) ), 'sirpi_seo_manager_meta_nonce' ) ) {
            return;
        }

        // Check autosave / revisions.
        if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
            return;
        }

        // Check permissions.
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // Save meta fields.
        $fields = array(
            '_sirpi_meta_title'       => isset( $_POST['sirpi_meta_title'] ) ? sanitize_text_field( wp_unslash( $_POST['sirpi_meta_title'] ) ) : '',
            '_sirpi_meta_description' => isset( $_POST['sirpi_meta_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sirpi_meta_description'] ) ) : '',
            '_sirpi_focus_keyword'    => isset( $_POST['sirpi_focus_keyword'] ) ? sanitize_text_field( wp_unslash( $_POST['sirpi_focus_keyword'] ) ) : '',
            '_sirpi_og_image_id'      => isset( $_POST['sirpi_og_image_id'] ) ? absint( wp_unslash( $_POST['sirpi_og_image_id'] ) ) : '',
            '_sirpi_canonical_url'    => isset( $_POST['sirpi_canonical_url'] ) ? esc_url_raw( wp_unslash( $_POST['sirpi_canonical_url'] ) ) : '',
            '_sirpi_noindex'          => isset( $_POST['sirpi_noindex'] ) ? 1 : 0,
            '_sirpi_nofollow'         => isset( $_POST['sirpi_nofollow'] ) ? 1 : 0,
        );

        foreach ( $fields as $meta_key => $meta_value ) {
            if ( ! empty( $meta_value ) ) {
                update_post_meta( $post_id, $meta_key, $meta_value );
            } else {
                delete_post_meta( $post_id, $meta_key );
            }
        }
    }

    /**
     * Map of Elementor control IDs to post meta keys.
     *
     * @return array
     */
    private function get_elementor_field_map() {
        return array(
            'sirpi_meta_title'       => '_sirpi_meta_title',
            'sirpi_meta_description' => '_sirpi_meta_description',
            'sirpi_focus_keyword'    => '_sirpi_focus_keyword',
            'sirpi_og_image'         => '_sirpi_og_image_id',
            'sirpi_canonical_url'    => '_sirpi_canonical_url',
            'sirpi_noindex'          => '_sirpi_noindex',
            'sirpi_nofollow'         => '_sirpi_nofollow',
        );
    }

    /**
     * Get the post ID for an Elementor document if it is a public post/page we handle.
     *
     * @param object $document Elementor document.
     * @return int Post ID, or 0 if the document should be ignored.
     */
    private function get_elementor_document_post_id( $document ) {
        if ( ! is_object( $document ) || ! method_exists( $document, 'get_main_id' ) ) {
            return 0;
        }

        // Only public posts/pages; Elementor templates (headers, footers, Kit) live in elementor_library.
        $post_id   = (int) $document->get_main_id();
        $post_type = $post_id ? get_post_type( $post_id ) : false;

        if ( ! $post_type || 'elementor_library' === $post_type ) {
            return 0;
        }

        $public_types = get_post_types( array( 'public' => true ), 'names' );
        if ( ! in_array( $post_type, $public_types, true ) ) {
            return 0;
        }

        return $post_id;
    }

    /**
     * Register an "SEO Settings" section in the Elementor Page Settings panel.
     *
     * Values are stored in the same post meta as the classic/Gutenberg meta box,
     * so both editors always show and save the same data.
     *
     * @param object $document Elementor document.
     */
    public function register_elementor_controls( $document ) {
        if ( ! class_exists( '\Elementor\Controls_Manager' ) ) {
            return;
        }

        $post_id = $this->get_elementor_document_post_id( $document );
        if ( ! $post_id ) {
            return;
        }

        // Never register twice (Elementor throws on duplicate control IDs).
        // Track it ourselves: asking Elementor for its controls while it is still
        // building them can make it start building again (endless loop).
        $object_key = spl_object_id( $document );
        if ( isset( $this->elementor_registered[ $object_key ] ) ) {
            return;
        }
        $this->elementor_registered[ $object_key ] = true;

        $document->start_controls_section(
            'sirpi_seo_section',
            array(
                'label' => __( 'SEO Settings', 'sirpi-seo-manager' ),
                'tab'   => \Elementor\Controls_Manager::TAB_SETTINGS,
            )
        );

        $document->add_control(
            'sirpi_meta_title',
            array(
                'label'       => __( 'SEO Title', 'sirpi-seo-manager' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => '',
                'placeholder' => get_the_title( $post_id ),
                'description' => __( 'Leave empty to use the default post title.', 'sirpi-seo-manager' ),
            )
        );

        $document->add_control(
            'sirpi_meta_description',
            array(
                'label'       => __( 'Meta Description', 'sirpi-seo-manager' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 4,
                'default'     => '',
                'placeholder' => __( 'Enter a brief description...', 'sirpi-seo-manager' ),
                'description' => __( 'Recommended: up to 160 characters.', 'sirpi-seo-manager' ),
            )
        );

        $document->add_control(
            'sirpi_focus_keyword',
            array(
                'label'       => __( 'Focus Keyword', 'sirpi-seo-manager' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => '',
                'placeholder' => __( 'e.g., SEO plugin', 'sirpi-seo-manager' ),
            )
        );

        $document->add_control(
            'sirpi_og_image',
            array(
                'label'       => __( 'Open Graph Image', 'sirpi-seo-manager' ),
                'type'        => \Elementor\Controls_Manager::MEDIA,
                'default'     => array(
                    'id'  => '',
                    'url' => '',
                ),
                'description' => __( 'Recommended size: 1200x630 pixels.', 'sirpi-seo-manager' ),
            )
        );

        $document->add_control(
            'sirpi_canonical_url',
            array(
                'label'       => __( 'Canonical URL', 'sirpi-seo-manager' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'input_type'  => 'url',
                'default'     => '',
                'placeholder' => (string) get_permalink( $post_id ),
            )
        );

        $document->add_control(
            'sirpi_noindex',
            array(
                'label'        => __( 'No Index', 'sirpi-seo-manager' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
            )
        );

        $document->add_control(
            'sirpi_nofollow',
            array(
                'label'        => __( 'No Follow', 'sirpi-seo-manager' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
            )
        );

        $document->end_controls_section();
    }

    /**
     * Read raw Elementor page settings for a post, bypassing our own injection filter.
     *
     * @param int $post_id Post ID.
     * @return array
     */
    private function get_raw_elementor_page_settings( $post_id ) {
        $this->bypass_page_settings_filter = true;
        $settings                          = get_post_meta( $post_id, '_elementor_page_settings', true );
        $this->bypass_page_settings_filter = false;
        return is_array( $settings ) ? $settings : array();
    }

    /**
     * Inject the SEO post meta into Elementor's page settings when they are read,
     * so the Elementor panel always shows the current values (including ones
     * entered in the Gutenberg/classic meta box).
     *
     * @param mixed  $value     Short-circuit value (null to continue).
     * @param int    $object_id Post ID.
     * @param string $meta_key  Meta key being read.
     * @param bool   $single    Whether a single value was requested.
     * @return mixed
     */
    public function inject_elementor_page_settings( $value, $object_id, $meta_key, $single ) {
        if ( '_elementor_page_settings' !== $meta_key || null !== $value || $this->bypass_page_settings_filter ) {
            return $value;
        }

        // Only needed for the Elementor editor (admin + admin-ajax). Never touch front-end requests.
        if ( ! is_admin() ) {
            return $value;
        }

        $post_type = get_post_type( $object_id );
        if ( ! $post_type || 'elementor_library' === $post_type || ! is_post_type_viewable( $post_type ) ) {
            return $value;
        }

        $settings = $this->get_raw_elementor_page_settings( $object_id );

        foreach ( $this->get_elementor_field_map() as $control_id => $meta_key_name ) {
            $meta_value = get_post_meta( $object_id, $meta_key_name, true );
            if ( empty( $meta_value ) ) {
                unset( $settings[ $control_id ] );
                continue;
            }

            switch ( $control_id ) {
                case 'sirpi_og_image':
                    $url = wp_get_attachment_image_url( (int) $meta_value, 'full' );
                    if ( $url ) {
                        $settings[ $control_id ] = array(
                            'id'  => (int) $meta_value,
                            'url' => $url,
                        );
                    }
                    break;
                case 'sirpi_noindex':
                case 'sirpi_nofollow':
                    $settings[ $control_id ] = 'yes';
                    break;
                default:
                    $settings[ $control_id ] = (string) $meta_value;
                    break;
            }
        }

        if ( empty( $settings ) ) {
            // Keep Elementor's "no settings" behaviour (it expects a falsy value).
            return $single ? array( '' ) : array();
        }

        return array( $settings );
    }

    /**
     * Save SEO values from the Elementor editor into post meta.
     *
     * @param object $document Elementor document.
     * @param array  $data     Saved editor data.
     */
    public function save_elementor_settings( $document, $data ) {
        // No settings sent with this save: leave the SEO meta untouched.
        if ( ! is_array( $data ) || ! isset( $data['settings'] ) || ! is_array( $data['settings'] ) ) {
            return;
        }

        // Skip autosaves; only the real post is saved.
        if ( method_exists( $document, 'is_autosave' ) && $document->is_autosave() ) {
            return;
        }

        $post_id = $this->get_elementor_document_post_id( $document );
        if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $settings = $data['settings'];

        foreach ( $this->get_elementor_field_map() as $control_id => $meta_key ) {
            // Elementor omits values equal to the control default (empty), so a missing key means "empty".
            $raw = isset( $settings[ $control_id ] ) ? $settings[ $control_id ] : '';

            switch ( $control_id ) {
                case 'sirpi_meta_description':
                    $value = sanitize_textarea_field( is_scalar( $raw ) ? (string) $raw : '' );
                    break;
                case 'sirpi_og_image':
                    $value = ( is_array( $raw ) && ! empty( $raw['id'] ) ) ? absint( $raw['id'] ) : 0;
                    break;
                case 'sirpi_canonical_url':
                    $value = esc_url_raw( is_scalar( $raw ) ? (string) $raw : '' );
                    break;
                case 'sirpi_noindex':
                case 'sirpi_nofollow':
                    $value = ( 'yes' === $raw ) ? 1 : 0;
                    break;
                default:
                    $value = sanitize_text_field( is_scalar( $raw ) ? (string) $raw : '' );
                    break;
            }

            if ( ! empty( $value ) ) {
                update_post_meta( $post_id, $meta_key, $value );
            } else {
                delete_post_meta( $post_id, $meta_key );
            }
        }

        // Post meta is the single source of truth: strip our copies from Elementor's stored page settings.
        $page_settings = $this->get_raw_elementor_page_settings( $post_id );
        $changed       = false;
        foreach ( array_keys( $this->get_elementor_field_map() ) as $control_id ) {
            if ( array_key_exists( $control_id, $page_settings ) ) {
                unset( $page_settings[ $control_id ] );
                $changed = true;
            }
        }
        if ( $changed ) {
            // update_post_meta() compares against the old value via get_post_metadata, so bypass our filter.
            $this->bypass_page_settings_filter = true;
            if ( empty( $page_settings ) ) {
                delete_post_meta( $post_id, '_elementor_page_settings' );
            } else {
                update_post_meta( $post_id, '_elementor_page_settings', wp_slash( $page_settings ) );
            }
            $this->bypass_page_settings_filter = false;
        }
    }

    /**
     * Get the post being viewed on singular front-end requests.
     *
     * Uses the queried object rather than the global $post, which page builders
     * (Elementor headers/footers, loops, etc.) can swap out or leave empty.
     *
     * @return WP_Post|null
     */
    private function get_current_post() {
        if ( ! is_singular() ) {
            return null;
        }

        $object = get_queried_object();
        if ( $object instanceof WP_Post ) {
            return $object;
        }

        $post = get_post();
        return ( $post instanceof WP_Post ) ? $post : null;
    }

    /**
     * Get the plugin settings as an array (never false/null).
     *
     * @return array
     */
    private function get_settings() {
        $options = get_option( 'sirpi_seo_manager_settings', false );
        if ( ! is_array( $options ) ) {
            // Never saved (e.g. activation hook skipped): use the defaults so features are on.
            return $this->get_default_settings();
        }
        return $options;
    }

    /**
     * Default plugin settings.
     *
     * @return array
     */
    private function get_default_settings() {
        return array(
            'enable_meta_tags'     => 1,
            'enable_open_graph'    => 1,
            'enable_twitter_cards' => 1,
            'enable_sitemap'       => 1,
            'enable_breadcrumbs'   => 1,
            'home_title'           => get_bloginfo( 'name' ),
            'home_description'     => get_bloginfo( 'description' ),
            'separator'            => '|',
            'meta_keywords'        => '',
            'google_verify'        => '',
            'bing_verify'          => '',
            'twitter_handle'       => '',
        );
    }

    /**
     * Add a "Settings" link on the Plugins screen.
     *
     * @param array $links Existing action links.
     * @return array
     */
    public function add_plugin_action_links( $links ) {
        $settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=sirpi-seo-manager' ) ) . '">' . esc_html__( 'Settings', 'sirpi-seo-manager' ) . '</a>';
        array_unshift( $links, $settings_link );
        return $links;
    }

    /**
     * Filter the document title to use SEO custom titles.
     *
     * @param string $title The current document title.
     * @return string The filtered title.
     */
    public function filter_document_title( $title ) {
        // Never touch admin/editor screens (e.g. the Elementor editor).
        if ( is_admin() ) {
            return $title;
        }

        $seo_title = $this->get_meta_title();
        if ( ! empty( $seo_title ) ) {
            return $seo_title;
        }
        return $title;
    }

    /**
     * Get the SEO meta title for a post.
     *
     * @param WP_Post|int|null $post Optional. The post object or ID. Defaults to the current post.
     * @return string The meta title.
     */
    public function get_meta_title( $post = null ) {
        $options   = $this->get_settings();
        $separator = ! empty( $options['separator'] ) ? ' ' . $options['separator'] . ' ' : ' | ';
        $site_name = get_bloginfo( 'name' );

        // Explicit post passed (e.g. meta box preview in admin).
        if ( null !== $post ) {
            $post = get_post( $post );
            if ( ! $post ) {
                return $site_name;
            }
            $meta_title = get_post_meta( $post->ID, '_sirpi_meta_title', true );
            if ( ! empty( $meta_title ) ) {
                return $meta_title;
            }
            return get_the_title( $post ) . $separator . $site_name;
        }

        if ( is_front_page() || is_home() ) {
            // A static front page can still have its own SEO title.
            $current = $this->get_current_post();
            if ( $current ) {
                $meta_title = get_post_meta( $current->ID, '_sirpi_meta_title', true );
                if ( ! empty( $meta_title ) ) {
                    return $meta_title;
                }
            }
            return ! empty( $options['home_title'] ) ? $options['home_title'] : $site_name;
        }

        $current = $this->get_current_post();
        if ( $current ) {
            $meta_title = get_post_meta( $current->ID, '_sirpi_meta_title', true );
            if ( ! empty( $meta_title ) ) {
                return $meta_title;
            }
            return get_the_title( $current ) . $separator . $site_name;
        }

        if ( is_category() || is_tag() || is_tax() ) {
            $queried_object = get_queried_object();
            if ( $queried_object && isset( $queried_object->name ) ) {
                return $queried_object->name . $separator . $site_name;
            }
        }

        if ( is_search() ) {
            /* translators: %s: Search query. */
            return sprintf( __( 'Search Results for "%s"', 'sirpi-seo-manager' ), get_search_query() ) . $separator . $site_name;
        }

        if ( is_404() ) {
            return __( 'Page Not Found', 'sirpi-seo-manager' ) . $separator . $site_name;
        }

        // Fallback: return empty so WordPress builds its own title for other archives
        // (and to avoid recursion through wp_get_document_title()).
        return '';
    }

    /**
     * Get the meta description for a page.
     *
     * @return string The meta description.
     */
    public function get_meta_description() {
        $options          = $this->get_settings();
        $site_description = get_bloginfo( 'description' );
        $current          = $this->get_current_post();

        if ( $current ) {
            $meta_desc = get_post_meta( $current->ID, '_sirpi_meta_description', true );
            if ( ! empty( $meta_desc ) ) {
                return $meta_desc;
            }
        }

        if ( is_front_page() || is_home() ) {
            return ! empty( $options['home_description'] ) ? $options['home_description'] : $site_description;
        }

        if ( $current ) {
            // Use the manual excerpt, or the first words of the raw content.
            // Deliberately avoid running the_content / excerpt filters here: inside wp_head
            // they can trigger page-builder rendering (Elementor) and recursion.
            $text = ! empty( $current->post_excerpt ) ? $current->post_excerpt : $current->post_content;
            $text = wp_strip_all_tags( strip_shortcodes( (string) $text ), true );
            $text = wp_trim_words( $text, 30, '' );
            return $this->truncate( $text, 160 );
        }

        if ( is_category() || is_tag() || is_tax() ) {
            $queried_object = get_queried_object();
            if ( $queried_object && isset( $queried_object->term_id ) ) {
                $description = term_description( $queried_object->term_id );
                if ( ! empty( $description ) ) {
                    return $this->truncate( wp_strip_all_tags( $description, true ), 160 );
                }
            }
        }

        return $site_description;
    }

    /**
     * Multibyte-safe truncation.
     *
     * @param string $text   Text.
     * @param int    $length Max characters.
     * @return string
     */
    private function truncate( $text, $length ) {
        $text = trim( (string) $text );
        if ( function_exists( 'mb_substr' ) ) {
            return mb_substr( $text, 0, $length );
        }
        return substr( $text, 0, $length );
    }

    /**
     * Get the canonical URL for the current request.
     *
     * @return string Canonical URL or empty string.
     */
    private function get_canonical_url() {
        $canonical = '';
        $current   = $this->get_current_post();

        if ( $current ) {
            $custom_canonical = get_post_meta( $current->ID, '_sirpi_canonical_url', true );
            $canonical        = ! empty( $custom_canonical ) ? $custom_canonical : get_permalink( $current );
        } elseif ( is_category() || is_tag() || is_tax() ) {
            $queried_object = get_queried_object();
            if ( $queried_object instanceof WP_Term ) {
                $canonical = get_term_link( $queried_object );
            }
        } elseif ( is_search() ) {
            $canonical = get_search_link( get_search_query() );
        } elseif ( is_home() || is_front_page() ) {
            $canonical = home_url( '/' );
        } elseif ( is_author() ) {
            $canonical = get_author_posts_url( (int) get_queried_object_id() );
        }

        // get_term_link() and friends can return WP_Error/false; never pass those to esc_url().
        return is_string( $canonical ) ? $canonical : '';
    }

    /**
     * Get the social image (OG/Twitter) for the current request.
     *
     * @return array|false Array of url, width, height or false.
     */
    private function get_social_image() {
        $current = $this->get_current_post();

        if ( $current ) {
            $og_image_id = (int) get_post_meta( $current->ID, '_sirpi_og_image_id', true );
            if ( $og_image_id ) {
                $image = wp_get_attachment_image_src( $og_image_id, 'full' );
                if ( $image ) {
                    return $image;
                }
            }
            if ( has_post_thumbnail( $current ) ) {
                $image = wp_get_attachment_image_src( get_post_thumbnail_id( $current ), 'full' );
                if ( $image ) {
                    return $image;
                }
            }
            return false;
        }

        $custom_logo_id = (int) get_theme_mod( 'custom_logo' );
        if ( $custom_logo_id ) {
            $image = wp_get_attachment_image_src( $custom_logo_id, 'full' );
            if ( $image ) {
                return $image;
            }
        }

        return false;
    }

    /**
     * Render SEO meta tags in the head section.
     */
    public function render_meta_tags() {
        $options = $this->get_settings();
        if ( empty( $options['enable_meta_tags'] ) ) {
            return;
        }

        $current     = $this->get_current_post();
        $description = $this->get_meta_description();

        if ( ! empty( $description ) ) {
            echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
        }

        // Keywords: post focus keyword takes precedence over the global setting.
        $keywords = isset( $options['meta_keywords'] ) ? $options['meta_keywords'] : '';
        if ( $current ) {
            $focus_keyword = get_post_meta( $current->ID, '_sirpi_focus_keyword', true );
            if ( ! empty( $focus_keyword ) ) {
                $keywords = $focus_keyword;
            }
        }
        if ( ! empty( $keywords ) ) {
            echo '<meta name="keywords" content="' . esc_attr( $keywords ) . '" />' . "\n";
        }

        // Robots meta tag.
        $noindex  = false;
        $nofollow = false;

        if ( $current ) {
            $noindex  = (bool) get_post_meta( $current->ID, '_sirpi_noindex', true );
            $nofollow = (bool) get_post_meta( $current->ID, '_sirpi_nofollow', true );
        }

        if ( is_404() || is_search() ) {
            $noindex = true;
        }

        $robots = array();
        if ( $noindex ) {
            $robots[] = 'noindex';
        }
        if ( $nofollow ) {
            $robots[] = 'nofollow';
        }

        if ( ! empty( $robots ) ) {
            echo '<meta name="robots" content="' . esc_attr( implode( ', ', $robots ) ) . '" />' . "\n";
        }

        // Site ownership verification tags.
        if ( ! empty( $options['google_verify'] ) ) {
            echo '<meta name="google-site-verification" content="' . esc_attr( $options['google_verify'] ) . '" />' . "\n";
        }

        if ( ! empty( $options['bing_verify'] ) ) {
            echo '<meta name="msvalidate.01" content="' . esc_attr( $options['bing_verify'] ) . '" />' . "\n";
        }
    }

    /**
     * Render Open Graph tags.
     */
    public function render_open_graph_tags() {
        $options = $this->get_settings();
        if ( empty( $options['enable_open_graph'] ) ) {
            return;
        }

        $current     = $this->get_current_post();
        $title       = $this->get_meta_title();
        $description = $this->get_meta_description();
        $url         = $this->get_canonical_url();
        $site_name   = get_bloginfo( 'name' );
        $image       = $this->get_social_image();
        $is_article  = $current && ! is_front_page() && 'page' !== $current->post_type;

        echo "\n<!-- Open Graph Tags -->\n";
        echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '" />' . "\n";
        echo '<meta property="og:type" content="' . ( $is_article ? 'article' : 'website' ) . '" />' . "\n";
        if ( ! empty( $title ) ) {
            echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
        }
        if ( ! empty( $description ) ) {
            echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
        }
        if ( ! empty( $url ) ) {
            echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
        }
        echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />' . "\n";

        if ( $image ) {
            echo '<meta property="og:image" content="' . esc_url( $image[0] ) . '" />' . "\n";
            if ( ! empty( $image[1] ) && ! empty( $image[2] ) ) {
                echo '<meta property="og:image:width" content="' . esc_attr( $image[1] ) . '" />' . "\n";
                echo '<meta property="og:image:height" content="' . esc_attr( $image[2] ) . '" />' . "\n";
            }
        }

        if ( $is_article ) {
            echo '<meta property="article:published_time" content="' . esc_attr( get_the_time( 'c', $current ) ) . '" />' . "\n";
            echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_time( 'c', $current ) ) . '" />' . "\n";
        }

        echo "<!-- End Open Graph Tags -->\n\n";
    }

    /**
     * Render Twitter Card tags.
     */
    public function render_twitter_card_tags() {
        $options = $this->get_settings();
        if ( empty( $options['enable_twitter_cards'] ) ) {
            return;
        }

        $title       = $this->get_meta_title();
        $description = $this->get_meta_description();
        $image       = $this->get_social_image();

        echo "\n<!-- Twitter Card Tags -->\n";
        echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '" />' . "\n";
        if ( ! empty( $title ) ) {
            echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
        }
        if ( ! empty( $description ) ) {
            echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
        }

        if ( ! empty( $options['twitter_handle'] ) ) {
            echo '<meta name="twitter:site" content="' . esc_attr( $options['twitter_handle'] ) . '" />' . "\n";
            echo '<meta name="twitter:creator" content="' . esc_attr( $options['twitter_handle'] ) . '" />' . "\n";
        }

        if ( $image ) {
            echo '<meta name="twitter:image" content="' . esc_url( $image[0] ) . '" />' . "\n";
        }

        echo "<!-- End Twitter Card Tags -->\n\n";
    }

    /**
     * Render canonical URL tag.
     */
    public function render_canonical_url() {
        $canonical = $this->get_canonical_url();

        if ( ! empty( $canonical ) ) {
            echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
        }
    }

    /**
     * Initialize sitemap rewrite rules.
     */
    public function init_sitemap() {
        // Main sitemap: /sitemap.xml.
        add_rewrite_rule(
            'sitemap\.xml$',
            'index.php?sirpi_sitemap=1&sirpi_sitemap_type=main',
            'top'
        );

        // Sitemap index: /sitemap-index.xml.
        add_rewrite_rule(
            'sitemap-index\.xml$',
            'index.php?sirpi_sitemap=1&sirpi_sitemap_type=index',
            'top'
        );

        // Individual sitemaps: /sitemap-{post_type}.xml or /sitemap-{taxonomy}.xml.
        add_rewrite_rule(
            'sitemap-([a-z0-9_-]+)\.xml$',
            'index.php?sirpi_sitemap=1&sirpi_sitemap_type=$matches[1]',
            'top'
        );

        add_rewrite_tag( '%sirpi_sitemap%', '([0-9]+)' );
        add_rewrite_tag( '%sirpi_sitemap_type%', '([a-z0-9_]+)' );
    }

    /**
     * Handle sitemap request.
     */
    public function handle_sitemap_request() {
        $options = $this->get_settings();
        if ( empty( $options['enable_sitemap'] ) ) {
            return;
        }

        if ( get_query_var( 'sirpi_sitemap' ) ) {
            $this->generate_sitemap();
            exit;
        }
    }

    /**
     * Generate and output the XML sitemap.
     */
    public function generate_sitemap() {
        global $wpdb;

        header( 'Content-Type: application/xml; charset=utf-8' );
        header( 'X-Robots-Tag: noindex, follow' );

        $sitemap_type = get_query_var( 'sirpi_sitemap_type' );
        $post_types   = get_post_types( array( 'public' => true ), 'names' );
        $excluded     = array( 'attachment' );

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";

        // --- Sitemap Index ---
        if ( 'index' === $sitemap_type ) {
            echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            foreach ( $post_types as $post_type ) {
                if ( in_array( $post_type, $excluded, true ) ) {
                    continue;
                }

                $post_type_obj = get_post_type_object( $post_type );
                if ( ! $post_type_obj || ! $post_type_obj->public ) {
                    continue;
                }

                $cache_key = 'sirpi_sitemap_count_' . $post_type;
                $count     = wp_cache_get( $cache_key, 'sirpi-seo-manager' );

                if ( false === $count ) {
                    $count = (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
                        $wpdb->prepare(
                            "SELECT COUNT(ID) FROM {$wpdb->posts} WHERE post_type = %s AND post_status = 'publish'",
                            $post_type
                        )
                    );
                    wp_cache_set( $cache_key, $count, 'sirpi-seo-manager', HOUR_IN_SECONDS );
                }

                if ( $count > 0 ) {
                    echo "\t<sitemap>\n";
                    echo "\t\t<loc>" . esc_url( home_url( '/sitemap-' . $post_type . '.xml' ) ) . "</loc>\n";
                    echo "\t\t<lastmod>" . esc_html( current_time( 'c' ) ) . "</lastmod>\n";
                    echo "\t</sitemap>\n";
                }
            }

            // Add taxonomy sitemaps.
            $taxonomies = get_taxonomies( array( 'public' => true ), 'names' );
            foreach ( $taxonomies as $taxonomy ) {
                $terms = get_terms(
                    array(
                        'taxonomy'   => $taxonomy,
                        'hide_empty' => true,
                    )
                );

                if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                    echo "\t<sitemap>\n";
                    echo "\t\t<loc>" . esc_url( home_url( '/sitemap-' . $taxonomy . '.xml' ) ) . "</loc>\n";
                    echo "\t\t<lastmod>" . esc_html( current_time( 'c' ) ) . "</lastmod>\n";
                    echo "\t</sitemap>\n";
                }
            }

            echo '</sitemapindex>';
            exit;
        }

        // --- Main sitemap (homepage + all public posts) ---
        if ( 'main' === $sitemap_type || empty( $sitemap_type ) ) {
            echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            // Homepage.
            echo "\t<url>\n";
            echo "\t\t<loc>" . esc_url( home_url( '/' ) ) . "</loc>\n";
            echo "\t\t<priority>1.0</priority>\n";
            echo "\t\t<changefreq>daily</changefreq>\n";
            echo "\t</url>\n";

            // Posts from all public post types (paginated for performance).
            $all_post_types = array_values( array_diff( $post_types, $excluded ) );
            $paged          = 1;
            $posts_per_page = 1000;

            while ( true ) {
                $posts = get_posts(
                    array(
                        'post_type'      => $all_post_types,
                        'post_status'    => 'publish',
                        'posts_per_page' => $posts_per_page,
                        'paged'          => $paged,
                        'fields'         => 'ids',
                    )
                );

                if ( empty( $posts ) ) {
                    break;
                }

                foreach ( $posts as $post_id ) {
                    $modified = get_the_modified_time( 'c', $post_id );
                    echo "\t<url>\n";
                    echo "\t\t<loc>" . esc_url( get_permalink( $post_id ) ) . "</loc>\n";
                    echo "\t\t<lastmod>" . esc_html( $modified ) . "</lastmod>\n";
                    echo "\t\t<priority>0.8</priority>\n";
                    echo "\t\t<changefreq>weekly</changefreq>\n";
                    echo "\t</url>\n";
                }

                ++$paged;
            }

            echo '</urlset>';
            exit;
        }

        // --- Individual post type sitemap: /sitemap-{post_type}.xml ---
        if ( in_array( $sitemap_type, $post_types, true ) ) {
            echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            $paged          = 1;
            $posts_per_page = 1000;

            while ( true ) {
                $posts = get_posts(
                    array(
                        'post_type'      => $sitemap_type,
                        'post_status'    => 'publish',
                        'posts_per_page' => $posts_per_page,
                        'paged'          => $paged,
                        'fields'         => 'ids',
                    )
                );

                if ( empty( $posts ) ) {
                    break;
                }

                foreach ( $posts as $post_id ) {
                    $modified = get_the_modified_time( 'c', $post_id );
                    echo "\t<url>\n";
                    echo "\t\t<loc>" . esc_url( get_permalink( $post_id ) ) . "</loc>\n";
                    echo "\t\t<lastmod>" . esc_html( $modified ) . "</lastmod>\n";
                    echo "\t\t<priority>0.8</priority>\n";
                    echo "\t\t<changefreq>weekly</changefreq>\n";
                    echo "\t</url>\n";
                }

                ++$paged;
            }

            echo '</urlset>';
            exit;
        }

        // --- Taxonomy sitemap: /sitemap-{taxonomy}.xml ---
        $taxonomies = get_taxonomies( array( 'public' => true ), 'names' );
        if ( in_array( $sitemap_type, $taxonomies, true ) ) {
            echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            $terms = get_terms(
                array(
                    'taxonomy'   => $sitemap_type,
                    'hide_empty' => true,
                    'fields'     => 'ids',
                )
            );

            if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                foreach ( $terms as $term_id ) {
                    $term_link = get_term_link( (int) $term_id, $sitemap_type );
                    if ( is_wp_error( $term_link ) ) {
                        continue;
                    }

                    echo "\t<url>\n";
                    echo "\t\t<loc>" . esc_url( $term_link ) . "</loc>\n";
                    echo "\t\t<priority>0.5</priority>\n";
                    echo "\t\t<changefreq>weekly</changefreq>\n";
                    echo "\t</url>\n";
                }
            }

            echo '</urlset>';
            exit;
        }

        // Fallback: return 404 for unknown sitemap types.
        global $wp_query;
        $wp_query->set_404();
        status_header( 404 );
        exit;
    }

    /**
     * Generate breadcrumbs.
     *
     * @return string Breadcrumb HTML.
     */
    public function generate_breadcrumbs() {
        $options = $this->get_settings();
        if ( empty( $options['enable_breadcrumbs'] ) ) {
            return '';
        }

        $breadcrumbs = array();
        $separator   = isset( $options['separator'] ) ? $options['separator'] : '|';
        $home_title  = isset( $options['home_title'] ) ? $options['home_title'] : get_bloginfo( 'name' );

        // Home link.
        $breadcrumbs[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( $home_title ) . '</a>';

        if ( is_singular() ) {
            $post_type     = get_post_type();
            $post_type_obj = get_post_type_object( $post_type );

            if ( $post_type_obj && $post_type_obj->has_archive ) {
                $archive_link  = get_post_type_archive_link( $post_type );
                $breadcrumbs[] = '<a href="' . esc_url( $archive_link ) . '">' . esc_html( $post_type_obj->labels->name ) . '</a>';
            }

            $categories = get_the_category();
            if ( ! empty( $categories ) ) {
                $breadcrumbs[] = '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
            }

            $breadcrumbs[] = '<span class="current">' . esc_html( get_the_title() ) . '</span>';
        } elseif ( is_category() ) {
            $breadcrumbs[] = '<span class="current">' . esc_html( single_cat_title( '', false ) ) . '</span>';
        } elseif ( is_tag() ) {
            $breadcrumbs[] = '<span class="current">' . esc_html( single_tag_title( '', false ) ) . '</span>';
        } elseif ( is_search() ) {
            /* translators: %s: Search query. */
            $breadcrumbs[] = '<span class="current">' . sprintf( __( 'Search: %s', 'sirpi-seo-manager' ), esc_html( get_search_query() ) ) . '</span>';
        } elseif ( is_404() ) {
            $breadcrumbs[] = '<span class="current">' . __( 'Page Not Found', 'sirpi-seo-manager' ) . '</span>';
        } elseif ( is_author() ) {
            $breadcrumbs[] = '<span class="current">' . esc_html( get_the_author() ) . '</span>';
        }

        $output  = '<nav class="sirpi-breadcrumbs" itemscope itemtype="https://schema.org/BreadcrumbList">';
        $output .= '<span class="breadcrumb-label">' . __( 'You are here:', 'sirpi-seo-manager' ) . '</span> ';

        $total = count( $breadcrumbs );
        foreach ( $breadcrumbs as $index => $crumb ) {
            $output .= $crumb;
            if ( $index < $total - 1 ) {
                $output .= ' <span class="separator">' . esc_html( $separator ) . '</span> ';
            }
        }

        $output .= '</nav>';

        return $output;
    }

    /**
     * Get the focus keyword for a post.
     *
     * @param int $post_id The post ID.
     * @return string|false The focus keyword or false if not set.
     */
    public function get_focus_keyword( $post_id = 0 ) {
        if ( 0 === $post_id ) {
            $post_id = get_the_ID();
        }

        if ( ! $post_id ) {
            return false;
        }

        return get_post_meta( $post_id, '_sirpi_focus_keyword', true );
    }
}

/**
 * Initialize the plugin.
 *
 * @return SIRPI_SEO_Manager
 */
if ( ! function_exists( 'sirpi_seo_manager_init' ) ) {
    function sirpi_seo_manager_init() {
        return SIRPI_SEO_Manager::get_instance();
    }
}

// Start the plugin.
sirpi_seo_manager_init();

if ( ! function_exists( 'sirpi_seo_breadcrumbs' ) ) {
    /**
     * Template tag: Display breadcrumbs.
     */
    function sirpi_seo_breadcrumbs() {
        $plugin = SIRPI_SEO_Manager::get_instance();
        echo wp_kses_post( $plugin->generate_breadcrumbs() );
    }
}

if ( ! function_exists( 'sirpi_seo_title' ) ) {
    /**
     * Template tag: Get the current page title.
     *
     * @return string
     */
    function sirpi_seo_title() {
        $plugin = SIRPI_SEO_Manager::get_instance();
        return esc_html( $plugin->get_meta_title() );
    }
}

if ( ! function_exists( 'sirpi_seo_description' ) ) {
    /**
     * Template tag: Get the current meta description.
     *
     * @return string
     */
    function sirpi_seo_description() {
        $plugin = SIRPI_SEO_Manager::get_instance();
        return esc_html( $plugin->get_meta_description() );
    }
}

if ( ! function_exists( 'sirpi_seo_focus_keyword' ) ) {
    /**
     * Template tag: Get the focus keyword.
     *
     * @param int $post_id Optional. Post ID. Default 0.
     * @return string|false
     */
    function sirpi_seo_focus_keyword( $post_id = 0 ) {
        $plugin = SIRPI_SEO_Manager::get_instance();
        return esc_html( $plugin->get_focus_keyword( $post_id ) );
    }
}

