<?php
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
$testingCheckout = true;

if (isset($_GET['slug'])) {
    if (!in_array($_GET['slug'], [
        'relationship-health-diagnostic',
        'digital-playbook-for-managers',
        'gen-z-work-toolkit',
    ], true)) {
        http_response_code(404);
        echo 'This product is unavailable in testing.';
        return;
    }
    require dirname(__DIR__) . '/checkout.php';
    return;
}

require_once dirname(__DIR__) . '/includes/commerce.php';
$flagship = file_get_contents(dirname(__DIR__) . '/flagship.html');
$flagship = str_replace('<!-- flagship-base -->', '<base href="../">', $flagship);
echo preg_replace_callback(
    '~<!-- flagship-cta:([a-z0-9-]+) --><p class="([^"]+)">.*?</p><!-- /flagship-cta -->~s',
    static function (array $card): string {
        return '<a class="block ' . esc($card[2]) . '" href="testing/?slug=' . esc(rawurlencode($card[1])) . '">'
            . 'Buy now for ₹' . number_format(TESTING_PRICE_PAISE / 100, 0) . '</a>';
    },
    $flagship
);
