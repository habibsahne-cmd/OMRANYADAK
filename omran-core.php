
/**
 * OMRAN YAADAK - CORE
 * Version: 1.0.0
 * Description: Main application core and module registry.
 */

defined('ABSPATH') || exit;

if (!defined('OY_CORE_VERSION')) {
    define('OY_CORE_VERSION', '1.0.0');
}

if (!defined('OY_CORE_FILE')) {
    define('OY_CORE_FILE', __FILE__);
}

if (!class_exists('OY_Core', false)) {

    final class OY_Core {

        private static $instance = null;

        private $modules = array();

        public static function instance() {
            if (self::$instance === null) {
                self::$instance = new self();
            }

            return self::$instance;
        }

        private function __construct() {
            add_action('admin_menu', array($this, 'register_admin_menu'));
        }

        /**
         * Register a module in the core registry.
         */
        public function register_module($module) {

            if (!is_array($module)) {
                return false;
            }

            $required = array('id', 'name', 'version');

            foreach ($required as $field) {
                if (empty($module[$field]) || !is_string($module[$field])) {
                    return false;
                }
            }

            $module_id = sanitize_key($module['id']);

            if (!$module_id || isset($this->modules[$module_id])) {
                return false;
            }

            $module['id'] = $module_id;

            $this->modules[$module_id] = $module;

            return true;
        }

        /**
         * Return registered modules.
         */
        public function get_modules() {
            return $this->modules;
        }

        /**
         * Register core dashboard menu.
         */
        public function register_admin_menu() {

            add_menu_page(
                'عمران یدک',
                'عمران یدک',
                'manage_options',
                'omran-yaadak',
                array($this, 'render_dashboard'),
                'dashicons-store',
                3
            );
        }

        /**
         * Render initial core dashboard.
         */
        public function render_dashboard() {

            if (!current_user_can('manage_options')) {
                wp_die(esc_html__('شما مجوز دسترسی به این بخش را ندارید.', 'omran-yaadak'));
            }

            $modules = $this->get_modules();
            ?>

            <div class="wrap" dir="rtl">

                <h1>هسته مرکزی عمران یدک</h1>

                <p>مدیریت مرکزی فروشگاه OMRAN YAADAK</p>

                <hr>

                <h2>وضعیت هسته</h2>

                <table class="widefat striped" style="max-width:700px">

                    <tbody>
                        <tr>
                            <td><strong>نام هسته</strong></td>
                            <td>OMRAN CORE</td>
                        </tr>

                        <tr>
                            <td><strong>نسخه</strong></td>
                            <td><?php echo esc_html(OY_CORE_VERSION); ?></td>
                        </tr>

                        <tr>
                            <td><strong>نسخه PHP</strong></td>
                            <td><?php echo esc_html(PHP_VERSION); ?></td>
                        </tr>

                        <tr>
                            <td><strong>ماژول‌های ثبت‌شده</strong></td>
                            <td><?php echo esc_html((string) count($modules)); ?></td>
                        </tr>

                        <tr>
                            <td><strong>وضعیت</strong></td>
                            <td>هسته اولیه بارگذاری شده است.</td>
                        </tr>
                    </tbody>

                </table>

                <h2>ماژول‌ها</h2>

                <?php if (empty($modules)) : ?>

                    <p>هنوز ماژولی در هسته ثبت نشده است.</p>

                <?php else : ?>

                    <ul>
                        <?php foreach ($modules as $module) : ?>
                            <li>
                                <?php
                                echo esc_html($module['name']);
                                echo ' - ';
                                echo esc_html($module['version']);
                                ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                <?php endif; ?>

            </div>

            <?php
        }
    }

    OY_Core::instance();
}
