<?php
class ProductParserWithAPI {
    private $apiUrl = "https://primagrahakeramindo.com/server/api/katalog"; // Sesuaikan dengan endpoint API Anda
    private $productCache = [];
    private $colorMapping = [];
    
    public function __construct() {
        $this->loadCatalogFromAPI();
    }
    
    /**
     * Load katalog dari API dan buat mapping
     */
    private function loadCatalogFromAPI() {
        // Cek cache dulu (misal: file cache atau database)
        $cacheFile = 'product_cache.json';
        $cacheTime = 3600; // 1 jam
        
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
            $data = json_decode(file_get_contents($cacheFile), true);
            $this->productCache = $data['products'];
            $this->colorMapping = $data['colors'];
            return;
        }
        
        // Ambil dari API
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode == 200 && $response) {
            $result = json_decode($response, true);
            if ($result['status'] == 1) {
                $this->buildMapping($result['data']);
                
                // Simpan ke cache
                file_put_contents($cacheFile, json_encode([
                    'products' => $this->productCache,
                    'colors' => $this->colorMapping,
                    'timestamp' => time()
                ]));
            }
        }
    }
    
    /**
     * Build mapping dari data API
     */
    private function buildMapping($catalogData) {
        foreach ($catalogData as $item) {
            $realKode = $item['real_kode'];
            $warnaKode = $item['warna_kode'];
            $fullKode = $item['kode'];
            
            // Mapping berdasarkan real_kode + warna_kode
            $key = $realKode . ' ' . $warnaKode;
            $this->productCache[$key] = [
                'real_kode' => $realKode,
                'warna_kode' => $warnaKode,
                'warna' => $item['warna'],
                'tipe' => $item['tipe'],
                'ukuran' => $item['ukuran'],
                'full_kode' => $fullKode
            ];
            
            // Mapping warna
            $this->colorMapping[$warnaKode] = $item['warna'];
        }
    }
    
    /**
     * Parse nama produk dengan mencocokkan ke API
     */
    public function parseProductName($productName) {
        // Coba matching dengan cache terlebih dahulu
        $upperName = strtoupper(trim($productName));
        
        // Pattern 1: Cek apakah langsung cocok dengan kode di API
        foreach ($this->productCache as $code => $info) {
            if (strpos($upperName, $code) !== false) {
                return [
                    'product_name' => $info['real_kode'] . ' ' . $info['tipe'],
                    'color' => $info['warna'],
                    'color_code' => $info['warna_kode'],
                    'product_code' => $info['real_kode'],
                    'type' => $info['tipe'],
                    'size' => $info['ukuran'],
                    'original' => $productName,
                    'method' => 'api_match'
                ];
            }
        }
        
        // Pattern 2: Extract real_kode dan warna_kode dari nama
        preg_match('/(\d+)\s+([A-Z]{2})/', $upperName, $matches);
        if (count($matches) == 3) {
            $realKode = $matches[1];
            $warnaKode = $matches[2];
            $key = $realKode . ' ' . $warnaKode;
            
            if (isset($this->productCache[$key])) {
                $info = $this->productCache[$key];
                return [
                    'product_name' => $info['real_kode'] . ' ' . $info['tipe'],
                    'color' => $info['warna'],
                    'color_code' => $warnaKode,
                    'product_code' => $realKode,
                    'type' => $info['tipe'],
                    'size' => $info['ukuran'],
                    'original' => $productName,
                    'method' => 'regex_match'
                ];
            }
        }
        
        // Pattern 3: Extract dengan format lain (misal: CHIARA GY RUSTIC)
        preg_match('/([A-Z]+)\s+([A-Z]{2})\s+([A-Z]+)/', $upperName, $matches);
        if (count($matches) == 4) {
            $productSeries = $matches[1];
            $warnaKode = $matches[2];
            $tipe = $matches[3];
            
            // Cari matching berdasarkan warna_kode
            $warna = isset($this->colorMapping[$warnaKode]) ? $this->colorMapping[$warnaKode] : $warnaKode;
            
            return [
                'product_name' => $productSeries . ' ' . $tipe,
                'color' => $warna,
                'color_code' => $warnaKode,
                'product_code' => $productSeries,
                'type' => $tipe,
                'original' => $productName,
                'method' => 'pattern_match'
            ];
        }
        
        // Pattern 4: Fallback - cari warna_kode yang dikenal
        $words = explode(' ', $upperName);
        $productWords = [];
        $colorCode = '';
        $colorName = '';
        
        foreach ($words as $word) {
            if (isset($this->colorMapping[$word])) {
                $colorCode = $word;
                $colorName = $this->colorMapping[$word];
            } else {
                $productWords[] = $word;
            }
        }
        
        return [
            'product_name' => implode(' ', $productWords),
            'color' => $colorName ?: 'Unknown',
            'color_code' => $colorCode,
            'product_code' => implode(' ', $productWords),
            'original' => $productName,
            'method' => 'fallback'
        ];
    }
    
    /**
     * Batch processing untuk banyak data
     */
    public function parseBatch($productNames) {
        $results = [];
        foreach ($productNames as $productName) {
            $results[] = $this->parseProductName($productName);
        }
        return $results;
    }
}

// Contoh penggunaan
$parser = new ProductParserWithAPI();

// Test dengan berbagai format
$testProducts = [
    "1812 BN",
    "1812 GY",
    "CHIARA GY RUSTIC",
    "JAZZ BK MATTE",
    "MODENA WH GLOSS"
];

foreach ($testProducts as $product) {
    $result = $parser->parseProductName($product);
    echo "\n=== Processing: {$product} ===\n";
    echo "Product Name: {$result['product_name']}\n";
    echo "Color: {$result['color']} ({$result['color_code']})\n";
    echo "Type: " . ($result['type'] ?? 'N/A') . "\n";
    echo "Method: {$result['method']}\n";
}