<?php

namespace Client;

/** Keeps the pay declaration wire representation local to the pay operation. */
final class PayDeclarationSerializer
{
    public static function encode($request)
    {
        if (!in_array($request->getPath(), [
            '/ams/api/v1/payments/pay', '/ams/sandbox/api/v1/payments/pay', '/v1/payments/pay'
        ], true)) {
            return json_encode($request);
        }
        $body = $request->jsonSerialize();
        if (isset($body->order) && is_object($body->order)
            && isset($body->order->needDeclaration) && is_bool($body->order->needDeclaration)) {
            $body->order->needDeclaration = $body->order->needDeclaration ? 'true' : 'false';
        }
        return json_encode($body);
    }
}
