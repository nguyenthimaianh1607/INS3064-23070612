<?php

require_once __DIR__ . '/../interfaces/Renderable.php';

abstract class BaseView implements Renderable
{
    protected string $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    abstract protected function renderBody(): string;

    public function render(): string
    {
        $safeTitle = $this->escape($this->title);
        $bodyHtml  = $this->renderBody();

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$safeTitle}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f4f6f9; color: #1f2937; margin: 0; padding: 32px 16px; }
        .wrap { max-width: 860px; margin: 0 auto; }
        .nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .nav a { color: #2563eb; text-decoration: none; font-weight: 600; margin-left: 14px; }
        .card { background: #ffffff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.07); }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 11px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; font-size: 0.85rem; color: #475569; text-transform: uppercase; }
        .btn { display: inline-block; padding: 7px 14px; background: #2563eb; color: #ffffff; text-decoration: none; border-radius: 6px; font-size: 0.88rem; }
        .btn-muted { background: #e2e8f0; color: #1e293b; }
        .error-code { font-size: 2.5rem; font-weight: 700; color: #dc2626; margin: 0; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="nav">
            <strong>INS3064 MVC Product Catalog</strong>
            <div>
                <a href="index.php?action=list">Products</a>
                <a href="session11_exercise.php">Model Test</a>
            </div>
        </div>
        <div class="card">
            {$bodyHtml}
        </div>
    </div>
</body>
</html>
HTML;
    }
}
