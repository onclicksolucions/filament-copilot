<?php

declare(strict_types=1);

namespace EslamRedaDiv\FilamentCopilot\Support;

use EslamRedaDiv\FilamentCopilot\Contracts\CopilotModelRegistry;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Model;

class CopilotModels
{
    /**
     * @return class-string<Model>
     */
    public static function conversation(): string
    {
        return static::registry()->conversation();
    }

    /**
     * @return class-string<Model>
     */
    public static function message(): string
    {
        return static::registry()->message();
    }

    /**
     * @return class-string<Model>
     */
    public static function toolCall(): string
    {
        return static::registry()->toolCall();
    }

    /**
     * @return class-string<Model>
     */
    public static function auditLog(): string
    {
        return static::registry()->auditLog();
    }

    /**
     * @return class-string<Model>
     */
    public static function tokenUsage(): string
    {
        return static::registry()->tokenUsage();
    }

    /**
     * @return class-string<Model>
     */
    public static function rateLimit(): string
    {
        return static::registry()->rateLimit();
    }

    /**
     * @return class-string<Model>
     */
    public static function agentMemory(): string
    {
        return static::registry()->agentMemory();
    }

    protected static function registry(): CopilotModelRegistry
    {
        /** @var CopilotModelRegistry $registry */
        $registry = Container::getInstance()->make(CopilotModelRegistry::class);

        return $registry;
    }
}
