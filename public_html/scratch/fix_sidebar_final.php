<?php
// This script completely rewrites the sidebar toggle in testmaster.blade.php
// It removes the vanilla JS version and replaces it with a clean jQuery version
// that runs AFTER jQuery is loaded (since jQuery is loaded at the bottom of the page)

$file = 'resources/views/Admin/layouts/testmaster.blade.php';
$content = file_get_contents($file);

// --- FIX 1: Remove/replace the DOMContentLoaded vanilla JS block ---
// This block runs before jQuery is available, so toggle events might not bind properly.
// We will keep it but remove just the menu-toggle part to avoid conflict.

$oldVanillaToggle = 'document.querySelectorAll(\'#layout-menu .menu-toggle\').forEach(function (toggle) {
               toggle.addEventListener(\'click\', function (event) {
                  event.preventDefault();

                  const item = toggle.closest(\'.menu-item\');
                  const parentList = item?.parentElement;

                  parentList?.querySelectorAll(\':scope > .menu-item.open\').forEach(function (openItem) {
                     if (openItem !== item) {
                        openItem.classList.remove(\'open\');
                     }
                  });

                  item?.classList.toggle(\'open\');
               });
            });';

$newVanillaToggle = '// sidebar toggle handled below after jQuery loads';

$content = str_replace($oldVanillaToggle, $newVanillaToggle, $content);

// --- FIX 2: Find the closing </body> tag and inject a clean jQuery toggle before it ---
$injectJS = '
<script>
// Clean sidebar menu toggle - runs after jQuery is loaded
$(document).ready(function() {
    // Remove any old handlers first
    $(\'#layout-menu\').off(\'click\', \'.menu-toggle\');

    // Bind fresh handler
    $(\'#layout-menu\').on(\'click\', \'.menu-toggle\', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $item = $(this).closest(\'.menu-item\');
        var isOpen = $item.hasClass(\'open\');
        // Close all siblings at same level
        $item.siblings(\'.menu-item\').removeClass(\'open\');
        // Toggle current
        if (isOpen) {
            $item.removeClass(\'open\');
        } else {
            $item.addClass(\'open\');
        }
    });

    // Also open the active menu item on page load
    $(\'#layout-menu .menu-link.is-active\').each(function() {
        $(this).closest(\'.menu-item\').addClass(\'open\');
        $(this).closest(\'.menu-sub\').closest(\'.menu-item\').addClass(\'open\');
    });
});
</script>
</body>';

$content = str_replace('</body>', $injectJS, $content);

file_put_contents($file, $content);
echo "Sidebar toggle fix applied successfully!\n";
