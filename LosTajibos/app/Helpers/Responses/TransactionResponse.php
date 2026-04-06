<?php

namespace App\Helpers\Responses;

use App\Helpers\Enums\Enum;
use Illuminate\Support\Facades\Log;
use \Exception;

class TransactionResponse
{
    /**
     * Private static method to handle response creation.
     *
     * @param int $status The response status.
     * @param string $message The response message.
     * @param array|object $data The optional data for the response.
     * @param bool $loggin Whether to log the response.
     * @return object The response object.
     */
    private static function RESPONSE(int $status, string $message, $data, bool $loggin)
    {
        if ($loggin && is_string($loggin) && !empty($loggin)) {
            // Log the response message with the provided loggin information
            Log::info('TransactionResponse: ' . $loggin);
        }

        // Return the response object
        return (object)[
            'status' => $status,
            'message' => $message,
            'data' => (object)$data,
            'loggin' => $loggin
        ];
    }

    /**
     * Static method to return a successful response (OK).
     *
     * @param string $message The message to include in the response.
     * @param array|object $data The optional data to include in the response.
     * @param bool $loggin Whether to log the response.
     * @return object The response object.
     */
    public static function OK(string $message, $data = [], bool $loggin = false)
    {
        return self::RESPONSE(Enum::TRANSACTION_RESPONSE['OK'], $message, $data, $loggin);
    }

    /**
     * Static method to return an informational response.
     *
     * @param string $message The message to include in the response.
     * @param array|object $data The optional data to include in the response.
     * @param bool $loggin Whether to log the response.
     * @return object The response object.
     */
    public static function INFO(string $message, $data = [], bool $loggin = false)
    {
        return self::RESPONSE(Enum::TRANSACTION_RESPONSE['INFO'], $message, $data, $loggin);
    }

    /**
     * Static method to return a warning response.
     *
     * @param string $message The message to include in the response.
     * @param array|object $data The optional data to include in the response.
     * @param bool $loggin Whether to log the response.
     * @return object The response object.
     */
    public static function WARNING(string $message, $data = [], bool $loggin = true)
    {
        return self::RESPONSE(Enum::TRANSACTION_RESPONSE['WARNING'], $message, $data, $loggin);
    }

    /**
     * Static method to return an error response with exception details.
     * The exception message, code, and stack trace will be logged with the response.
     *
     * @param string $message The message to include in the response.
     * @param \Exception $exception The exception object.
     * @param bool $loggin Whether to log the response.
     * @return object The response object.
     */
    public static function ERROR(string $message, Exception $exception = null, bool $loggin = false)
    {
        $exceptionMessage = $exception->getMessage();
        $exceptionCode = $exception->getCode();
        $exceptionTrace = $exception->getTraceAsString();
        $timestamp = now()->toDateTimeString();

        $fullMessage = "{$message} | Exception: {$exceptionMessage} (Code: {$exceptionCode}) | Timestamp: {$timestamp}";

        $data = [
            'timestamp' => $timestamp,
            'exception_code' => $exceptionCode,
            'exception_message' => $exceptionMessage,
            'exception_trace' => $exceptionTrace,
        ];

        if ($loggin) {
            Log::error('TransactionResponse ERROR: ' . $fullMessage . ' | Stack Trace: ' . $exceptionTrace);
        }

        return self::RESPONSE(Enum::TRANSACTION_RESPONSE['ERROR'], $message, $data, $loggin);
    }
}