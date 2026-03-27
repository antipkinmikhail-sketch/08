<?php

trait Cacheable {
    private $cache = [];
    
    public function setCache($key, $data) {
        $this->cache[$key] = [
            'data' => $data,
            'time' => time()
        ];
        echo "🔵 Кэш сохранен: {$key}<br>";
    }
    
    public function getCache($key, $ttl = 60) {
        if (isset($this->cache[$key])) {
            $age = time() - $this->cache[$key]['time'];
            if ($age < $ttl) {
                echo "🟢 Данные из кэша: {$key}<br>";
                return $this->cache[$key]['data'];
            } else {
                echo "🟡 Кэш устарел: {$key}<br>";
                return null;
            }
        }
        echo "🔴 Кэш пуст: {$key}<br>";
        return null;
    }
}

class DataProvider {
    use Cacheable;
    
    public function getData($id) {
        $cacheKey = "data_{$id}";
        
        $cached = $this->getCache($cacheKey);
        if ($cached) {
            return $cached;
        }
        
        echo "💾 Запрос к базе данных для ID: {$id}<br>";
        $data = "Данные для ID {$id}";
        
        $this->setCache($cacheKey, $data);
        return $data;
    }
}

class ProductRepository {
    use Cacheable;
    
    public function findProduct($id) {
        $cacheKey = "product_{$id}";
        
        $cached = $this->getCache($cacheKey);
        if ($cached) {
            return $cached;
        }
        
        echo "💾 Поиск продукта в БД: {$id}<br>";
        $product = "Продукт {$id}";
        
        $this->setCache($cacheKey, $product);
        return $product;
    }
}

// Тестирования
echo "<h3>Кэширование данных</h3>";

$provider = new DataProvider();
echo "<strong>Первый запрос:</strong><br>";
$provider->getData(1);
echo "<br>";

echo "<strong>Второй запрос (из кэша):</strong><br>";
$provider->getData(1);
echo "<br>";

echo "<strong>Третий запрос (новые данные):</strong><br>";
$provider->getData(2);
echo "<br>";

$repo = new ProductRepository();
echo "<strong>Поиск продукта:</strong><br>";
$repo->findProduct(100);
echo "<br>";

echo "<strong>Поиск продукта (из кэша):</strong><br>";
$repo->findProduct(100);