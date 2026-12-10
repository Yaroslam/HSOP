<?php

//данную абстракцию я придумал еще давно, может года 2-3 назад и активно применяю в разных проектах

class Chain
{
    public function __construct(
        private array $operations
    )
    {}


    public function execute(mixed $initialValue = null): mixed
    {
        $result = $initialValue;
        /** @var Operation $operation */
        foreach ($this->operations as $operation) {
            $result = $operation->execute($result);
        }

        return $result;
    }
}

abstract class Operation
{
    abstract public function execute(mixed $value): mixed;
}


final class Trim extends Operation
{
    public function execute(mixed $value): mixed
    {
        return trim($value);
    }
}

final class AppendSuffix extends Operation
{
    public function __construct(private string $suffix)
    {
    }

    public function execute(mixed $value): mixed
    {
        return $value . $this->suffix;
    }
}

$chain = new Chain([
    new Trim(),
    new AppendSuffix('!'),
]);

echo $chain->execute('  hello  ');