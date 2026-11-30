package main

import (
	"fmt"
	"math/rand"
	"sync"
	"time"
)

const (
	size    = 1_000_000
	workers = 4
	maxInt  = 100
)

var (
	data = make([]int, size)
	sum  int
	mu   sync.Mutex
)

func main() {
	random := rand.New(rand.NewSource(time.Now().UnixNano()))

	data = Map(data, func(_ int) int {
		return random.Intn(maxInt)
	})

	var wg sync.WaitGroup
	chunkSize := size / workers

	for i := 0; i < workers; i++ {
		start := i * chunkSize
		end := (i + 1) * chunkSize

		wg.Add(1)

		go func(start, end int) {
			defer wg.Done()

			localSum := Reduce(
				data[start:end],
				func(total, value int) int {
					return total + value
				},
				0,
			)

			mu.Lock()
			sum += localSum
			mu.Unlock()
		}(start, end)
	}

	wg.Wait()

	fmt.Println("Sum of all elements:", sum)
}

func Map[T, R any](values []T, transform func(T) R) []R {
	result := make([]R, len(values))

	for i, value := range values {
		result[i] = transform(value)
	}

	return result
}

func Reduce[T, R any](
	values []T,
	combine func(R, T) R,
	initial R,
) R {
	result := initial

	for _, value := range values {
		result = combine(result, value)
	}

	return result
}
