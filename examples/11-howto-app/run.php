<?php

declare(strict_types=1);

/**
 * 11: howto-app
 *
 * The app from the "Inky with PHP" page of the Inky docs:
 * https://github.com/foundation/inky/blob/develop/docs/php.md
 *
 * emails/ is the email project of that page: one theme, one layout, two
 * partials and one file for each email. src/Mail/EmailRenderer.php is the
 * renderer class, exactly as the page prints it. It is a different class
 * from the suite's own src/EmailRenderer.php (example 09), so this example
 * loads it from its own folder.
 *
 * Read the page for the why. This file only runs its code.
 */

require __DIR__ . '/../../bootstrap.php';
require __DIR__ . '/src/Mail/EmailRenderer.php';

use App\Mail\EmailRenderer;

$dist = inky_example('11-howto-app');
$emails = __DIR__ . '/emails';

// The renderer gets the folder with the .inky files. Every path in a
// template is relative to this folder. So the layout is
// ../layouts/default.html in every file, also in a partial.
$renderer = new EmailRenderer($emails . '/src/emails');

// An email that is a file: render('receipt', [...]) builds receipt.inky.
// The data here is the sample data in emails/data/, the same files that
// `inky serve` uses for the preview. In an app the data comes from your
// code.
foreach (['welcome', 'receipt'] as $name) {
    $data = json_decode(
        file_get_contents("{$emails}/data/{$name}.json"),
        true,
        flags: JSON_THROW_ON_ERROR,
    );

    $result = $renderer->render($name, $data);

    // The renderer always asks for plain text, so every email has both parts.
    file_put_contents("{$dist}/{$name}.html", $result->html);
    file_put_contents("{$dist}/{$name}.txt", $result->text);

    printf(
        "%s: %d bytes of HTML, %d bytes of text, %d warnings\n",
        $name,
        strlen($result->html),
        strlen($result->text),
        count($result->warnings),
    );
}

// An email that is not a file: the body is a string, such as text from
// your database. renderBody() puts the layout around it. The body gets
// the same theme, header and footer as every other email.
//
// Build only a body that you trust. A template can name any file that the
// PHP process can read.
$body = <<<'INKY'
<row>
  <column>
    <h1>Hi {{ first_name }}</h1>
    <p>The new harvest from Kenya is here. Subscribers get the first bags.</p>
    <button href="{{ shop_url }}">See the new coffees</button>
  </column>
</row>
INKY;

$result = $renderer->renderBody($body, 'New this month at Northwind Coffee', [
    'first_name' => 'Priya',
    'shop_url' => 'https://northwindcoffee.example/shop',
    'unsubscribe_url' => 'https://northwindcoffee.example/unsubscribe/abc123',
]);

file_put_contents("{$dist}/campaign.html", $result->html);

printf(
    "campaign: %d bytes of HTML, %d warnings\n",
    strlen($result->html),
    count($result->warnings),
);
