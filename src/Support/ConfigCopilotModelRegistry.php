<?php

declare(strict_types=1);

namespace EslamRedaDiv\FilamentCopilot\Support;

use EslamRedaDiv\FilamentCopilot\Contracts\CopilotModelRegistry;
use EslamRedaDiv\FilamentCopilot\Models\CopilotAgentMemory;
use EslamRedaDiv\FilamentCopilot\Models\CopilotAuditLog;
use EslamRedaDiv\FilamentCopilot\Models\CopilotConversation;
use EslamRedaDiv\FilamentCopilot\Models\CopilotMessage;
use EslamRedaDiv\FilamentCopilot\Models\CopilotRateLimit;
use EslamRedaDiv\FilamentCopilot\Models\CopilotTokenUsage;
use EslamRedaDiv\FilamentCopilot\Models\CopilotToolCall;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class ConfigCopilotModelRegistry implements CopilotModelRegistry
{
    public function conversation(): string
    {
        return $this->resolve('conversation', CopilotConversation::class);
    }

    public function message(): string
    {
        return $this->resolve('message', CopilotMessage::class);
    }

    public function toolCall(): string
    {
        return $this->resolve('tool_call', CopilotToolCall::class);
    }

    public function auditLog(): string
    {
        return $this->resolve('audit_log', CopilotAuditLog::class);
    }

    public function tokenUsage(): string
    {
        return $this->resolve('token_usage', CopilotTokenUsage::class);
    }

    public function rateLimit(): string
    {
        return $this->resolve('rate_limit', CopilotRateLimit::class);
    }

    public function agentMemory(): string
    {
        return $this->resolve('agent_memory', CopilotAgentMemory::class);
    }

    public function all(): array
    {
        return [
            'conversation' => $this->conversation(),
            'message' => $this->message(),
            'tool_call' => $this->toolCall(),
            'audit_log' => $this->auditLog(),
            'token_usage' => $this->tokenUsage(),
            'rate_limit' => $this->rateLimit(),
            'agent_memory' => $this->agentMemory(),
        ];
    }

    /**
     * @param class-string<Model> $default
     * @return class-string<Model>
     */
    protected function resolve(string $key, string $default): string
    {
        $model = config("filament-copilot.models.{$key}", $default);

        if (! is_string($model) || $model === '') {
            throw new InvalidArgumentException("Invalid model class configured for filament-copilot.models.{$key}.");
        }

        if (! class_exists($model)) {
            throw new InvalidArgumentException("Configured model class [{$model}] for filament-copilot.models.{$key} does not exist.");
        }

        if (! is_subclass_of($model, Model::class)) {
            throw new InvalidArgumentException("Configured model class [{$model}] for filament-copilot.models.{$key} must extend " . Model::class . '.');
        }

        return $model;
    }
}
