<?php

declare(strict_types=1);

namespace TAShanto\Toastory;

use Illuminate\Contracts\Session\Session;
use InvalidArgumentException;

final class Toastory
{
    private const KEY = 'toastory.feedback';

    public function __construct(private readonly Session $session)
    {
    }

    public function toast(
        string $title,
        string $tone = 'message',
        ?string $description = null,
        ?int $duration = null,
        ?string $id = null,
    ): void {
        if (!in_array($tone, ['message', 'success', 'error', 'warning', 'info', 'loading'], true)) {
            throw new InvalidArgumentException('Unsupported notification tone');
        }

        $this->flash([
            'kind' => 'toast',
            'title' => $title,
            'options' => array_filter(compact('description', 'duration', 'id') + ['type' => $tone], static fn ($value) => $value !== null),
        ]);
    }

    public function dialog(string $kind, string $title, ?string $message = null): void
    {
        if (!in_array($kind, ['alert', 'confirm', 'prompt'], true)) {
            throw new InvalidArgumentException('Unsupported dialog kind');
        }

        $this->flash([
            'kind' => $kind,
            'options' => ['title' => $title, 'text' => $message],
        ]);
    }

    public function pull(): array
    {
        return $this->session->pull(self::KEY, []);
    }

    private function flash(array $item): void
    {
        $queue = $this->session->get(self::KEY, []);
        $queue[] = $item;
        $this->session->flash(self::KEY, $queue);
    }
}
