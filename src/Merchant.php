<?php

namespace Omraannn\Mpgs;

/**
 * Simplified merchant configuration object used by the package.
 */
class Merchant
{
    protected $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getGatewayUrl(): string
    {
        return $this->config['gateway_url'];
    }

    public function getGatewayBaseUrl(): string
    {
        return $this->config['gateway_base_url'];
    }

    public function getPkiBaseUrl(): string
    {
        return $this->config['pki_base_url'];
    }

    public function getHostedSessionUrl(): string
    {
        return $this->config['hosted_session_url'];
    }

    public function getDebug(): bool
    {
        return (bool)$this->config['debug'];
    }

    public function getVersion(): string
    {
        return $this->config['version'];
    }

    public function getCurrency(): string
    {
        return $this->config['currency'];
    }

    public function getMerchantId(): string
    {
        return $this->config['merchant_id'];
    }

    public function getPassword(): string
    {
        return $this->config['password'];
    }

    public function getApiUsername(): string
    {
        return $this->config['api_username'];
    }

    public function getSessionJsUrl(): string
    {
        return $this->getHostedSessionUrl().'/version/'.$this->getVersion().'/merchant/'.$this->getMerchantId().'/session.js';
    }

    public function getCheckoutJsUrl(): string
    {
        return $this->getGatewayBaseUrl().'/checkout/version/'.$this->getVersion().'/checkout.js';
    }

    public function getCheckoutSessionUrl(): string
    {
        return $this->getGatewayUrl().'/version/'.$this->getVersion().'/merchant/'.$this->getMerchantId().'/session';
    }

    public function isCertificateAuth(): bool
    {
        return !empty($this->config['certificate_path']);
    }

    public function getCertificatePath(): ?string
    {
        return $this->config['certificate_path'] ?? null;
    }

    public function isCertificateVerifyPeer(): bool
    {
        return (bool)($this->config['certificate_verify_peer'] ?? true);
    }

    public function getCertificateVerifyHost(): int
    {
        return (int)($this->config['certificate_verify_host'] ?? 1);
    }
}
