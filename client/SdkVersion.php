<?php

namespace Client;

final class SdkVersion
{
    public const VERSION = '1.7.11';

    public static function userAgent()
    {
        return 'global-open-sdk-php/' . self::VERSION;
    }
}
