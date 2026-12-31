<?php

declare(strict_types=1);

namespace App\Mail;

use Inky\BuildResult;
use Inky\Inky;

/**
 * Builds the emails of the app. One instance for the whole app.
 */
final class EmailRenderer
{
    /**
     * @param string                $emailsDir the folder with the .inky files (emails/src/emails)
     * @param array<string, string> $variables theme values from your settings, such as a brand color
     */
    public function __construct(
        private readonly string $emailsDir,
        private readonly array $variables = [],
    ) {
    }

    /**
     * An email that is a file: render('receipt', [...]) builds receipt.inky.
     *
     * @param array<string, mixed> $data
     */
    public function render(string $name, array $data = []): BuildResult
    {
        $file = "{$this->emailsDir}/{$name}.inky";
        if (!is_file($file)) {
            throw new \InvalidArgumentException("There is no email named '{$name}'.");
        }

        return $this->build((string) file_get_contents($file), $data);
    }

    /**
     * An email whose body is a string, such as text from your database.
     *
     * @param array<string, mixed> $data
     */
    public function renderBody(string $body, string $title, array $data = []): BuildResult
    {
        $layout = sprintf(
            '<layout src="../layouts/default.html" title="%s">',
            htmlspecialchars($title, ENT_QUOTES),
        );

        return $this->build($layout . "\n" . $body, $data);
    }

    /** @param array<string, mixed> $data */
    private function build(string $source, array $data): BuildResult
    {
        $result = Inky::build($source, $this->emailsDir, [
            'data' => $data,
            'variables' => $this->variables,
            'plain_text' => true,
        ]);

        foreach ($result->warnings as $warning) {
            error_log("Inky: {$warning}");
        }

        return $result;
    }
}
