<?php

namespace Request\notify;

use Model\MeterAlertTriggered;

class AlipayMeterAlertTriggeredNotify extends AlipayNotify
{
    /** @var MeterAlertTriggered|null Details of the triggered meter alert. */
    public $alertTriggered;

    /** @return MeterAlertTriggered|null */
    public function getAlertTriggered()
    {
        return $this->alertTriggered;
    }

    /** @param MeterAlertTriggered|null $alertTriggered */
    public function setAlertTriggered($alertTriggered)
    {
        $this->alertTriggered = $alertTriggered;
    }
}
