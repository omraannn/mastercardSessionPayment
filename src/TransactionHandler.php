<?php

namespace Omraannn\Mpgs;

/**
 * Responsible for communicating with the MPGS gateway.
 */
class TransactionHandler
{
    protected Merchant $merchant;

    private static array $NVP_CONTENT_TYPE = ["Content-Type: application/x-www-form-urlencoded;charset=UTF-8"];
    private static array $JSON_CONTENT_TYPE = ["Content-Type: Application/json;charset=UTF-8"];

    public function __construct(Merchant $merchant)
    {
        $this->merchant = $merchant;
    }

    public function sendTransaction(string $requestData, string $gatewayUrl, string $transactionType, string $protocol = 'REST'): string
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $gatewayUrl);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        if ($protocol === 'NVP') {
            $headers = self::$NVP_CONTENT_TYPE;
        } else {
            $headers = self::$JSON_CONTENT_TYPE;
        }

        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $transactionType);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $requestData);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array_merge($headers, ["Content-Length: " . strlen($requestData)]));

        if ($this->merchant->isCertificateAuth()) {
            curl_setopt($curl, CURLOPT_SSLCERT, $this->merchant->getCertificatePath());
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, $this->merchant->getCertificateVerifyHost());
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, $this->merchant->isCertificateVerifyPeer());
        } else {
            curl_setopt($curl, CURLOPT_USERPWD, $this->merchant->getApiUsername() . ':' . $this->merchant->getPassword());
        }

        $response = curl_exec($curl);
        if (curl_error($curl)) {
            $response = 'CURL Error: ' . curl_errno($curl) . ' - ' . curl_error($curl);
        }
        curl_close($curl);

        if ($protocol === 'NVP') {
            return $response;
        }

        return $this->prettify($response);
    }

    public function getTransactionResponse(string $gatewayUrl): string
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $gatewayUrl);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPGET, true);

        if ($this->merchant->isCertificateAuth()) {
            curl_setopt($curl, CURLOPT_SSLCERT, $this->merchant->getCertificatePath());
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, $this->merchant->getCertificateVerifyHost());
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, $this->merchant->isCertificateVerifyPeer());
        } else {
            curl_setopt($curl, CURLOPT_USERPWD, $this->merchant->getApiUsername() . ':' . $this->merchant->getPassword());
        }

        $response = curl_exec($curl);
        if (curl_error($curl)) {
            $response = 'CURL Error: ' . curl_errno($curl) . ' - ' . curl_error($curl);
        }
        curl_close($curl);

        return $this->prettify($response);
    }

    protected function prettify(string $json): string
    {
        $decoded = json_decode($json);
        if (json_last_error() === JSON_ERROR_NONE) {
            return json_encode($decoded, JSON_PRETTY_PRINT);
        }
        return $json;
    }
}
