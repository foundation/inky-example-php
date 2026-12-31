<?php
// Smoke test for 11-howto-app. See SUITE.md "11 — howto-app" for the
// required markers this checks.
require __DIR__ . '/../../bootstrap.php';

$dist = inky_example('11-howto-app');
$failures = 0;

$read = static function (string $file) use ($dist, &$failures): string {
    $path = "{$dist}/{$file}";
    if (!is_file($path)) {
        fwrite(STDERR, "11-howto-app: missing {$file}. Run examples/11-howto-app/run.php first\n");
        $failures++;
        return '';
    }
    return (string) file_get_contents($path);
};

$expect = static function (string $file, string $content, string $marker) use (&$failures): void {
    if (!str_contains($content, $marker)) {
        fwrite(STDERR, "11-howto-app: expected \"{$marker}\" in {$file}\n");
        $failures++;
    }
};

$welcome = $read('welcome.html');
$receipt = $read('receipt.html');
$campaign = $read('campaign.html');

// No data tag is left in an email.
foreach (['welcome.html' => $welcome, 'receipt.html' => $receipt] as $file => $html) {
    foreach (['{{', '{%'] as $tag) {
        if (str_contains($html, $tag)) {
            fwrite(STDERR, "11-howto-app: found an unfilled '{$tag}' in {$file}\n");
            $failures++;
        }
    }
}

// The data is in the emails. The title of the receipt comes from the
// <layout> tag and has the order number in it.
$expect('receipt.html', $receipt, 'NW-20931');
$expect('receipt.html', $receipt, 'Sumatra Mandheling');
$expect('receipt.html', $receipt, '<title>Your receipt for order NW-20931</title>');
$expect('welcome.html', $welcome, 'Priya Patel');

// Every email has a plain text part.
foreach (['welcome.txt', 'receipt.txt'] as $file) {
    if (trim($read($file)) === '') {
        fwrite(STDERR, "11-howto-app: {$file} is empty\n");
        $failures++;
    }
}

// The theme is compiled into both emails.
$expect('welcome.html', $welcome, '#6f4e37');
$expect('receipt.html', $receipt, '#6f4e37');

// The email from a string has the layout around it: the footer is there,
// with its unsubscribe link filled in.
$expect('campaign.html', $campaign, 'https://northwindcoffee.example/unsubscribe/abc123');

if ($failures > 0) {
    exit(1);
}

echo "11-howto-app: ok\n";
