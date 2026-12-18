<?php

class RateLimiter
{
    private string $storageDir;
    private int $maxAttempts;
    private int $windowSeconds;

    public function __construct(int $maxAttempts = 5, int $windowSeconds = 900)
    {
        $this->storageDir = dirname(__DIR__, 2) . '/storage/ratelimit';
        $this->maxAttempts = $maxAttempts;
        $this->windowSeconds = $windowSeconds;

        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0750, true);
        }
    }

    public function getClientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    private function getFilePath(string $ip): string
    {
        $safeKey = preg_replace('/[^a-zA-Z0-9_.-]/', '_', $ip);
        return $this->storageDir . '/' . $safeKey . '.json';
    }

    private function loadRecord(string $ip): array
    {
        $file = $this->getFilePath($ip);
        $now = time();

        if (!file_exists($file)) {
            return ['attempts' => [], 'locked_until' => 0];
        }

        $data = json_decode((string) @file_get_contents($file), true);
        if (!is_array($data)) {
            return ['attempts' => [], 'locked_until' => 0];
        }

        $attempts = array_values(array_filter(
            $data['attempts'] ?? [],
            fn($ts) => is_int($ts) && ($now - $ts) < $this->windowSeconds
        ));

        $lockedUntil = (int) ($data['locked_until'] ?? 0);
        if ($lockedUntil <= $now) {
            $lockedUntil = 0;
        }

        return ['attempts' => $attempts, 'locked_until' => $lockedUntil];
    }

    private function saveRecord(string $ip, array $record): void
    {
        file_put_contents($this->getFilePath($ip), json_encode($record, JSON_PRETTY_PRINT), LOCK_EX);
    }

    public function isBlocked(string $ip): bool
    {
        $record = $this->loadRecord($ip);
        return $record['locked_until'] > time();
    }

    public function getRemainingMinutes(string $ip): int
    {
        $record = $this->loadRecord($ip);
        $secondsLeft = max(0, $record['locked_until'] - time());
        return $secondsLeft > 0 ? (int) ceil($secondsLeft / 60) : 0;
    }

    public function getRemainingAttempts(string $ip): int
    {
        $record = $this->loadRecord($ip);
        return max(0, $this->maxAttempts - count($record['attempts']));
    }

    public function recordFailure(string $ip): void
    {
        $record = $this->loadRecord($ip);
        $now = time();
        $record['attempts'][] = $now;

        if (count($record['attempts']) >= $this->maxAttempts) {
            $record['locked_until'] = $now + $this->windowSeconds;
        }

        $this->saveRecord($ip, $record);
        $this->cleanupOldFiles();
    }

    public function clear(string $ip): void
    {
        $file = $this->getFilePath($ip);
        if (file_exists($file)) {
            @unlink($file);
        }
    }

    private function cleanupOldFiles(): void
    {
        $files = glob($this->storageDir . '/*.json');
        if (!$files) {
            return;
        }

        $cutoff = time() - ($this->windowSeconds * 2);
        foreach ($files as $file) {
            if (@filemtime($file) < $cutoff) {
                @unlink($file);
            }
        }
    }
}
