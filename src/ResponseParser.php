<?php

namespace Omraannn\Mpgs;

class ResponseParser
{
    public function parseBrowserPaymentResponse(array $parsedResponse): array
    {
        return [
            'orderId'        => $parsedResponse['order']['id'] ?? null,
            'responseStatus' => $parsedResponse['result'] ?? null,
            'orderAmount'    => $parsedResponse['order']['amount'] ?? null,
            'currency'       => $parsedResponse['order']['currency'] ?? null,
        ];
    }

    public function parseHostedPaymentResponse(array $parsedResponse): array
    {
        return [
            'orderId'          => $parsedResponse['id'] ?? null,
            'responseStatus'   => $parsedResponse['result'] ?? null,
            'orderDescription' => $parsedResponse['description'] ?? null,
            'orderAmount'      => $parsedResponse['amount'] ?? null,
            'currency'         => $parsedResponse['currency'] ?? null,
        ];
    }
}
