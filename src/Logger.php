<?php

namespace App;

class Logger
{
    private string $file;

    public function __construct(string $file)
    {
        $this->file = $file;
    }

    public function info(string $message, array $context = []): void
    {
        $this->write('INFO', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->write('ERROR', $message, $context);
    }

    private function write(string $level, string $message, array $context): void
    {
        $time = date('Y-m-d H:i:s');
        $contextText = $context ? json_encode($context) : '';
        $line = sprintf("[%s] %s: %s %s\n", $time, $level, $message, $contextText);
        file_put_contents($this->file, $line, FILE_APPEND);
    }
}
