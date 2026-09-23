<?php

declare(strict_types=1);

namespace Ecommpay\Gate;

class Gate
{
    private GateApiClient $apiClient;
    private GateCallbackHandler $callbackHandler;

    public function __construct(
        GateApiClient $apiClient,
        GateCallbackHandler $callbackHandler
    ) {
        $this->apiClient = $apiClient;
        $this->callbackHandler = $callbackHandler;
    }

    public function send(array $data): void
    {
        //$this->validator->validate($data);

        //return $this->apiClient->send($data);
    }

    public function handleCallback(array $data): GateCallback
    {
        return $this->callbackHandler->handle($data);
    }
}
