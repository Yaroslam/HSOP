<?php

//старый код

class SmmProvider
{
    public function __construct(
        private ApiClient $client,
        private array $services,
    )
    {

    }


    public function getModifaedServices()
    {
        $tempServices = [];
        foreach ($this->services as $k => $service) {
            $tempServices[$k] = $service->modify();
        }
        return $tempServices;
    }

    public function loadServices()
    {
        $this->services = $this->client->getServices();
    }

    public function executeOrder(array $orderData): bool|OrderResult
    {
        $typeExists = false;
        foreach ($this->services as $service) {
            if ($service->type === $orderData['type']) {
                $typeExists = true;
                break;
            }
        }


        return $typeExists === true ? $this->client->executeOrder($orderData) : false;
    }
}

//ноывый код

final class SmmProvider
{
    public function __construct(
        private ApiClient $client,
        private array $services,
    )
    {}

    public function getModifaedServices(): array
    {
        return array_map(static function (Service $service) {
            return $service->modify;
        }, $this->services);
    }

    public function loadServices(): self
    {
        return new self($this->client, $this->client->getServices());
    }

    public function executeOrder(OrderData $orderData): Option
    {
        $service = array_find($this->services, function (Service $service) use ($orderData) {
            $service->type == $orderData->type;
        });

        return is_null($service) ? Option::none() : Option::of($this->client->executeOrder($orderData));
    }
}