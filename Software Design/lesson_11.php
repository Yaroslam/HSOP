<?php

//старый код
//внедреяются через di конкретный сервисы, классы с уже готовой реализацией, никаких интерфейсов тут нет
//AdapterGatewayConfig - класс с конфигами, которые получаются из .env
class AdapterGatewayOrderService
{
    public function __construct(
        private readonly AdapterGatewayConfig $config,
        private readonly CallsService $callsService,
        private readonly AdapterGatewayOrderPreparation $orderPreparation,
        private readonly CallPaymentQueueAvailability $queueAvailability,
    ) {
    }

    /**
     * @param array<string, mixed> $validated
     * @param int|string $bankId
     */
    public function tryCreateOrder(array $validated, User $merchant, int|string $bankId): ?Order
    {
        //некая логика создания ордера через гейтвей
    }
}

//новый код

class AdapterGatewayOrderService
{
    public function __construct(
        private readonly AdapterGatewayConfig $config,
        private readonly CallsServiceInterface $callsService,
        private readonly AdapterGatewayOrderPreparationInterface $orderPreparation,
        private readonly CallPaymentQueueAvailabilityInterface $queueAvailability,
    ) {
    }

    public function tryCreateOrder(OrderData $orderData, User $merchant, BankId $bankId): Option
    {
        //некая логика создания ордера через гейтвей
    }
}
