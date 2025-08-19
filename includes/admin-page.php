<?php if (!defined('ABSPATH')) exit;

$mods = $GLOBALS['fes_tools_discovered_modules'] ?? fes_tools_discover_modules();
$enabled = fes_tools_get_enabled_slugs(); ?>

<div class="wrap">
    <h1>FES Tools</h1>

    <?php if (isset($_GET['updated'])): ?>
        <div class="updated notice">
            <p>Settings saved.</p>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('fes_tools_toggle_modules'); ?>
        <input type="hidden" name="action" value="fes_tools_save_modules" />

        <table class="widefat striped">
            <thead>
                <tr>
                    <th style="width:80px">Enable</th>
                    <th>Module</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mods)): ?>
                    <tr>
                        <td colspan="3">No modules found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mods as $slug => $m): ?>
                        <tr>
                            <td>
                                <label>
                                    <input type="checkbox" name="fes_enabled[]" value="<?php echo esc_attr($slug); ?>"
                                        <?php checked(in_array($slug, $enabled, true)); ?> />
                                </label>
                            </td>
                            <td><strong><?php echo esc_html($m['name'] ?? $slug); ?></strong><br><code><?php echo esc_html($slug); ?></code></td>
                            <td><?php echo esc_html($m['description'] ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <p style="margin-top:12px;">
            <button class="button button-primary">Save Changes</button>
        </p>
    </form>

    <p>After enabling a module, its submenu will appear under <strong>FES Tools</strong> in the left admin menu.</p>
</div>