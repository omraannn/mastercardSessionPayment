<?php

namespace Omraannn\Mpgs;

class RequestParser
{
    protected Merchant $merchant;

    public function __construct(Merchant $merchant)
    {
        $this->merchant = $merchant;
    }

    public function getGatewayUrl(array $requestBody, array $args = []): string
    {
        $protocol = $requestBody['protocol'] ?? 'REST';
        $gatewayUrl = rtrim($this->merchant->getGatewayUrl(), '/');
        $gatewayUrl .= '/version/' . $this->merchant->getVersion();

        if ($protocol === 'NVP') {
            return str_replace('rest', 'nvp', $gatewayUrl);
        }

        $gatewayUrl .= '/merchant/' . $this->merchant->getMerchantId();

        switch ($requestBody['apiOperation'] ?? '') {
            case 'CHECK_3DS_ENROLLMENT':
            case 'PROCESS_ACS_RESULT':
                $gatewayUrl .= '/3DSecureId/' . ($args['secureId'] ?? '');
                break;
            case 'PAYMENT_OPTIONS_INQUIRY':
                $gatewayUrl .= '/paymentOptionsInquiry';
                break;
            default:
                $orderId = $args['orderId'] ?? $requestBody['orderId'] ?? null;
                $transactionId = $args['transactionId'] ?? $requestBody['transactionId'] ?? null;
                $sessionId = $args['sessionId'] ?? null;

                if ($sessionId) {
                    $gatewayUrl .= '/session/' . $sessionId;
                }
                if ($orderId) {
                    $gatewayUrl .= '/order/' . $orderId;
                }
                if ($transactionId) {
                    $gatewayUrl .= '/transaction/' . $transactionId;
                }
                break;
        }

        return $gatewayUrl;
    }

    public function getBrowserPaymentReturnUrl(array $requestBody): string
    {
        $scheme = request()->isSecure() ? 'https://' : 'http://';
        $host = request()->getHost();

        return $scheme . $host . '/browserPaymentReceipt/order/' . ($requestBody['orderId'] ?? '') . '/transaction/' . ($requestBody['transactionId'] ?? '');
    }

    public function formRequestBody(array $requestBody): string
    {
        $hostedSession = $requestBody['hostedSession'] ?? null;
        $apiOperation = $requestBody['apiOperation'] ?? null;

        if ($hostedSession) {
            $data = [
                'apiOperation' => $apiOperation,
                'order'        => [
                    'amount'   => $requestBody['amount'],
                    'currency' => $requestBody['currency'],
                ],
                'session'      => ['id' => $requestBody['sessionId']],
            ];

            if ($apiOperation === 'CHECK_3DS_ENROLLMENT') {
                $data['3DSecure'] = [
                    'authenticationRedirect' => [
                        'pageGenerationMode' => 'CUSTOMIZED',
                        'responseUrl'        => url('/process3ds'),
                    ],
                ];
            }

            return json_encode($data, JSON_PRETTY_PRINT);
        }

        $unsetNames = [
            'orderId',
            'transactionId',
            'submit',
            'method',
            'version',
            '_METHOD',
            'process',
        ];

        foreach ($unsetNames as $field) {
            unset($requestBody[$field]);
        }

        return json_encode($requestBody, JSON_PRETTY_PRINT);
    }

    public function parseTransactionParams(array $requestBody, array $args = []): array
    {
        $apiOperation = $requestBody['apiOperation'] ?? null;
        $gatewayUrl = $this->getGatewayUrl($requestBody, $args);

        return [
            'requestBody'   => $requestBody,
            'apiOperation'  => $apiOperation,
            'gatewayUrl'    => $gatewayUrl,
        ];
    }

    public function buildNVPPayRequest(array $requestBody): string
    {
        $data = [
            'transaction.id'         => $requestBody['transactionId'],
            'order.id'               => $requestBody['orderId'],
            'sourceOfFunds.type'     => $requestBody['sourceOfFunds'],
            'session.id'             => $requestBody['sessionId'],
            'order.currency'         => $requestBody['currency'],
            'apiOperation'           => $requestBody['apiOperation'],
            'order.amount'           => $requestBody['amount'],
        ];

        $string = '';
        foreach ($data as $key => $value) {
            $key = str_replace('_', '.', $key);
            $string .= $key . '=' . urlencode($value) . '&';
        }

        $string .= 'merchant=' . urlencode($this->merchant->getMerchantId()) . '&';
        $string .= 'apiPassword=' . urlencode($this->merchant->getPassword()) . '&';
        $string .= 'apiUsername=' . urlencode($this->merchant->getApiUsername());

        return $string;
    }
}
