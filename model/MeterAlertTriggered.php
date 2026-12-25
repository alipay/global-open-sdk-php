<?php

namespace Model;

class MeterAlertTriggered
{
    /** @var string|null Identifier of the trigger event. */
    public $triggerEventId;

    /** @var string|null Identifier of the meter alert. */
    public $alertId;

    /** @var string|null Title of the meter alert. */
    public $title;

    /** @var int|null Threshold configured for the meter alert. */
    public $threshold;

    /** @var string|null ISO 8601 timestamp of the trigger event. */
    public $triggerTime;

    /** @var MeterAlertTriggeredPayload|null Meter data for the trigger event. */
    public $payload;

    /** @return string|null */
    public function getTriggerEventId()
    {
        return $this->triggerEventId;
    }

    /** @param string|null $triggerEventId */
    public function setTriggerEventId($triggerEventId)
    {
        $this->triggerEventId = $triggerEventId;
    }

    /** @return string|null */
    public function getAlertId()
    {
        return $this->alertId;
    }

    /** @param string|null $alertId */
    public function setAlertId($alertId)
    {
        $this->alertId = $alertId;
    }

    /** @return string|null */
    public function getTitle()
    {
        return $this->title;
    }

    /** @param string|null $title */
    public function setTitle($title)
    {
        $this->title = $title;
    }

    /** @return int|null */
    public function getThreshold()
    {
        return $this->threshold;
    }

    /** @param int|null $threshold */
    public function setThreshold($threshold)
    {
        $this->threshold = $threshold;
    }

    /** @return string|null */
    public function getTriggerTime()
    {
        return $this->triggerTime;
    }

    /** @param string|null $triggerTime */
    public function setTriggerTime($triggerTime)
    {
        $this->triggerTime = $triggerTime;
    }

    /** @return MeterAlertTriggeredPayload|null */
    public function getPayload()
    {
        return $this->payload;
    }

    /** @param MeterAlertTriggeredPayload|null $payload */
    public function setPayload($payload)
    {
        $this->payload = $payload;
    }
}
