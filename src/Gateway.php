<?php

namespace Omraannn\Mpgs;

class Gateway
{
    protected Merchant $merchant;
    protected TransactionHandler $transactionHandler;
    protected RequestParser $requestParser;
    protected ResponseParser $responseParser;

    public function __construct(
        Merchant $merchant,
        TransactionHandler $transactionHandler,
        RequestParser $requestParser,
        ResponseParser $responseParser
    ) {
        $this->merchant = $merchant;
        $this->transactionHandler = $transactionHandler;
        $this->requestParser = $requestParser;
        $this->responseParser = $responseParser;
    }

    public function postTransaction(array $params): string
    {
        $tx = $this->requestParser->parseTransactionParams($params);
        $jsonRequest = $this->requestParser->formRequestBody($tx['requestBody']);
        $jsonResponse = $this->transactionHandler->sendTransaction($jsonRequest, $tx['gatewayUrl'], 'PUT', $tx['requestBody']['protocol'] ?? 'REST');
        return $jsonResponse;
    }

    public function postNvpTransaction(array $params): string
    {
        $tx = $this->requestParser->parseTransactionParams($params);
        $requestString = $this->requestParser->buildNVPPayRequest($tx['requestBody']);
        return $this->transactionHandler->sendTransaction($requestString, $tx['gatewayUrl'], 'POST', 'NVP');
    }

    public function postBrowserTransaction(array $params)
    {
        $tx = $this->requestParser->parseTransactionParams($params);
        $requestBody = $tx['requestBody'];
        $returnUrl = $this->requestParser->getBrowserPaymentReturnUrl($requestBody);
        $sourceOfFunds = $requestBody['sourceOfFunds']['type'] ?? $requestBody['sourceOfFunds'];

        $requestData = [
            'apiOperation' => $requestBody['apiOperation'],
            'order'        => [
                'amount'   => $requestBody['transaction']['amount'],
                'currency' => $requestBody['transaction']['currency'],
            ],
            'sourceOfFunds' => ['type' => $sourceOfFunds],
        ];

        $browserPayment = ['operation' => 'PAY', 'returnUrl' => $returnUrl];

        if ($sourceOfFunds === 'PAYPAL') {
            $browserPayment['paypal'] = ['paymentConfirmation' => 'CONFIRM_AT_PROVIDER'];
        }

        $requestData['browserPayment'] = $browserPayment;

        $jsonRequest = json_encode($requestData);
        $jsonResponse = $this->transactionHandler->sendTransaction($jsonRequest, $tx['gatewayUrl'], 'PUT');
        $parsed = json_decode($jsonResponse, true);

        return $parsed['browserPayment']['redirectUrl'] ?? null;
    }

    public function getHostedTransaction(array $params): array
    {
        $json = $this->getTransactionResponse($params);
        return $this->responseParser->parseHostedPaymentResponse($json);
    }

    public function getBrowserTransaction(array $params): array
    {
        $json = $this->getTransactionResponse($params);
        return $this->responseParser->parseBrowserPaymentResponse($json);
    }

    protected function getTransactionResponse(array $params)
    {
        $gatewayUrl = $this->requestParser->getGatewayUrl($params);
        $jsonResponse = $this->transactionHandler->getTransactionResponse($gatewayUrl);
        return json_decode($jsonResponse, true);
    }

    public function retrieveTransactionResponse(array $params): string
    {
        $gatewayUrl = $this->requestParser->getGatewayUrl($params);
        return $this->transactionHandler->getTransactionResponse($gatewayUrl);
    }

    public function getCheckOutSession(array $args): array
    {
        $requestData = [
            'apiOperation' => $args['apiOperation'],
            'order'        => [
                'id'       => $args['orderId'],
                'currency' => $args['currency'],
            ],
        ];

        $jsonRequest = json_encode($requestData);
        $jsonResponse = $this->transactionHandler->sendTransaction($jsonRequest, $this->merchant->getCheckoutSessionUrl(), 'POST', 'REST');

        $parsed = json_decode($jsonResponse, true);

        return [
            'sessionId'        => $parsed['session']['id'] ?? null,
            'sessionVersion'   => $parsed['session']['version'] ?? null,
            'successIndicator' => $parsed['successIndicator'] ?? null,
        ];
    }
}
