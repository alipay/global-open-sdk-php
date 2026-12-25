<?php

namespace Model;

class MeterAlertTriggeredPayload
{
    /** @var string|null Identifier of the customer associated with the alert. */
    public $customerId;

    /** @var string|null Identifier of the meter associated with the alert. */
    public $meterId;

    /** @var string|null Meter value reported for the trigger event. */
    public $value;

    /** @return string|null */
    public function getCustomerId()
    {
        return $this->customerId;
    }

    /** @param string|null $customerId */
    public function setCustomerId($customerId)
    {
        $this->customerId = $customerId;
    }

    /** @return string|null */
    public function getMeterId()
    {
        return $this->meterId;
    }

    /** @param string|null $meterId */
    public function setMeterId($meterId)
    {
        $this->meterId = $meterId;
    }

    /** @return string|null */
    public function getValue()
    {
        return $this->value;
    }

    /** @param string|null $value */
    public function setValue($value)
    {
        $this->value = $value;
    }
}
