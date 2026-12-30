<?php

namespace Model;

class ErrorEvent
{
    public $errorCode;
    public $idempotencyKey;
    /**
     * The optional original event time in ISO 8601 UTC format with second precision,
     * for example 2026-12-30T06:00:00Z. Omitted if the time is missing or cannot be parsed.
     *
     * @var string|null
     */
    public $eventTimestamp;
    public $payload;

    /**
     * @return mixed
     */
    public function getErrorCode()
    {
        return $this->errorCode;
    }

    /**
     * @param mixed $errorCode
     */
    public function setErrorCode($errorCode): void
    {
        $this->errorCode = $errorCode;
    }

    /**
     * @return mixed
     */
    public function getIdempotencyKey()
    {
        return $this->idempotencyKey;
    }

    /**
     * @param mixed $idempotencyKey
     */
    public function setIdempotencyKey($idempotencyKey): void
    {
        $this->idempotencyKey = $idempotencyKey;
    }

    /**
     * @return string|null
     */
    public function getEventTimestamp()
    {
        return $this->eventTimestamp;
    }

    /**
     * @param string|null $eventTimestamp
     */
    public function setEventTimestamp($eventTimestamp): void
    {
        $this->eventTimestamp = $eventTimestamp;
    }

    /**
     * @return mixed
     */
    public function getPayload()
    {
        return $this->payload;
    }

    /**
     * @param mixed $payload
     */
    public function setPayload($payload): void
    {
        $this->payload = $payload;
    }
}
