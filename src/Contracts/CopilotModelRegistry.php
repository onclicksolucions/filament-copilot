<?php

declare(strict_types=1);

namespace EslamRedaDiv\FilamentCopilot\Contracts;

interface CopilotModelRegistry
{
    public function conversation(): string;

    public function message(): string;

    public function toolCall(): string;

    public function auditLog(): string;

    public function tokenUsage(): string;

    public function rateLimit(): string;

    public function agentMemory(): string;

    /**
     * @return array<string, class-string<\Illuminate\Database\Eloquent\Model>>
     */
    public function all(): array;
}
