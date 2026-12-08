<?php



//{arr.length > 0} findMax(arr) {result = max(arr)}
//инвариант цикла 1 <= i <= arr.len and res = max(arr[0,i -1])
//перед стартом цикла i = 1, а res = arr[0], что удовлетворяет инварианту
//в процессе исполнения цикла:
//если arr[i] больше res, то res = arr[i], а i увеличивается на 1, что удовлетворяет инварианту
//если arr[i] меньше res, то res не меняет значение и так же удовлетворяет инварианту
function findMax(array $a): int
{
    $res = $a[0];
    for ($i = 1; $i < count($a); $i++) {
        if ($res < $a[$i]) {
            $res = $a[$i];
        }
    }
    return $res;
}