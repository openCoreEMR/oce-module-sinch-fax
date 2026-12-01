<?php

/**
 * Mock SystemLogger for testing
 *
 * @package   OpenCoreEMR
 * @link      https://opencoreemr.com
 * @author    Michael A. Smith <michael@opencoreemr.com>
 * @copyright Copyright (c) 2025 OpenCoreEMR Inc
 * @license   GNU General Public License 3
 */

namespace OpenEMR\Common\Logging;

/**
 * Mock SystemLogger to avoid dependencies on OpenEMR core during tests
 */
class SystemLogger
{
    /**
     * @var array<int, array{level: string, message: string, context: array<string, mixed>}>
     */
    private static array $logs = [];

    public function __construct()
    {
    }

    /** @param array<string, mixed> $context */
    public function debug(string $message, array $context = []): void
    {
        self::$logs[] = ['level' => 'debug', 'message' => $message, 'context' => $context];
    }

    /** @param array<string, mixed> $context */
    public function info(string $message, array $context = []): void
    {
        self::$logs[] = ['level' => 'info', 'message' => $message, 'context' => $context];
    }

    /** @param array<string, mixed> $context */
    public function warning(string $message, array $context = []): void
    {
        self::$logs[] = ['level' => 'warning', 'message' => $message, 'context' => $context];
    }

    /** @param array<string, mixed> $context */
    public function error(string $message, array $context = []): void
    {
        self::$logs[] = ['level' => 'error', 'message' => $message, 'context' => $context];
    }

    /**
     * @return array<int, array{level: string, message: string, context: array<string, mixed>}>
     */
    public static function getLogs(): array
    {
        return self::$logs;
    }

    public static function clearLogs(): void
    {
        self::$logs = [];
    }
}
