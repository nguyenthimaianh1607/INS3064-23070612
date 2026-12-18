<?php

require_once __DIR__ . '/BaseView.php';

class ErrorView extends BaseView
{
    private int $statusCode;
    private string $message;

    public function __construct(int $statusCode, string $message)
    {
        parent::__construct("Error {$statusCode}");
        $this->statusCode = $statusCode;
        $this->message = $message;
    }

    protected function renderBody(): string
    {
        $code = (int) $this->statusCode;
        $msg  = $this->escape($this->message);
        return <<<HTML
<p class="error-code">{$code}</p>
<h1>Something went wrong</h1>
<p>{$msg}</p>
<p style="margin-top:20px;"><a class="btn" href="index.php?action=list">Return to Catalog</a></p>
HTML;
    }
}
