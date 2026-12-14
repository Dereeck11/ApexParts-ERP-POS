<?php

declare(strict_types=1);

function apex_sidebar(): void
{
    if (!empty($GLOBALS['APEX_PARTIAL'])) {
        return;
    }
    require __DIR__ . '/../views/layout/sidebar.php';
}

function apex_footer(): void
{
    if (!empty($GLOBALS['APEX_PARTIAL'])) {
        return;
    }
    require __DIR__ . '/../views/layout/app_footer.php';
}
