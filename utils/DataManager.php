<?php

class DataManager {
    private $dataFile;
    private $cache;
    private $cacheTime;
    private $cacheDuration = 300;

    public function __construct($dataFile = '../data/navData.json') {
        $this->dataFile = $dataFile;
        $this->cache = null;
        $this->cacheTime = 0;
        $this->initializeDataFile();
    }

    private function initializeDataFile() {
        if (!file_exists($this->dataFile)) {
            $initialData = [
                'categories' => []
            ];
            $this->writeData($initialData);
        }
    }

    public function generateUUID() {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    public function readData() {
        $currentTime = time();
        if ($this->cache === null || ($currentTime - $this->cacheTime) > $this->cacheDuration) {
            if (!file_exists($this->dataFile)) {
                return ['categories' => []];
            }
            
            $jsonData = file_get_contents($this->dataFile);
            $this->cache = json_decode($jsonData, true);
            $this->cacheTime = $currentTime;
        }
        return $this->cache;
    }

    public function writeData($data) {
        $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if (file_put_contents($this->dataFile, $jsonData) !== false) {
            $this->cache = $data;
            $this->cacheTime = time();
            return true;
        }
        return false;
    }

    public function clearCache() {
        $this->cache = null;
        $this->cacheTime = 0;
    }

    public function getCategories($status = null) {
        $data = $this->readData();
        $categories = $data['categories'];
        
        if ($status) {
            $categories = array_filter($categories, function($cat) use ($status) {
                return $cat['status'] === $status;
            });
        }
        
        usort($categories, function($a, $b) {
            return $a['sort'] - $b['sort'];
        });
        
        return $categories;
    }

    public function getCategory($id) {
        $categories = $this->getCategories();
        foreach ($categories as $category) {
            if ($category['id'] === $id) {
                return $category;
            }
        }
        return null;
    }

    public function createCategory($name, $icon, $sort = 999, $status = 'active') {
        $data = $this->readData();
        
        $category = [
            'id' => $this->generateUUID(),
            'name' => $name,
            'icon' => $icon,
            'sort' => $sort,
            'status' => $status,
            'websites' => []
        ];
        
        $data['categories'][] = $category;
        return $this->writeData($data) ? $category : false;
    }

    public function updateCategory($id, $updates) {
        $data = $this->readData();
        $categories = $data['categories'];
        
        foreach ($categories as &$category) {
            if ($category['id'] === $id) {
                $category = array_merge($category, $updates);
                $data['categories'] = $categories;
                return $this->writeData($data) ? $category : false;
            }
        }
        return false;
    }

    public function deleteCategory($id) {
        $data = $this->readData();
        $categories = array_filter($data['categories'], function($cat) use ($id) {
            return $cat['id'] !== $id;
        });
        
        $data['categories'] = array_values($categories);
        return $this->writeData($data);
    }

    public function getWebsites($categoryId = null) {
        $data = $this->readData();
        $websites = [];
        
        foreach ($data['categories'] as $category) {
            if ($categoryId && $category['id'] !== $categoryId) {
                continue;
            }
            
            foreach ($category['websites'] as $website) {
                $website['categoryId'] = $category['id'];
                $website['categoryName'] = $category['name'];
                $websites[] = $website;
            }
        }
        
        usort($websites, function($a, $b) {
            return $a['sort'] - $b['sort'];
        });
        
        return $websites;
    }

    public function getWebsite($categoryId, $websiteId) {
        $category = $this->getCategory($categoryId);
        if (!$category) {
            return null;
        }
        
        foreach ($category['websites'] as $website) {
            if ($website['id'] === $websiteId) {
                return $website;
            }
        }
        return null;
    }

    public function createWebsite($categoryId, $name, $url, $icon, $description, $sort = 999) {
        $data = $this->readData();
        
        foreach ($data['categories'] as &$category) {
            if ($category['id'] === $categoryId) {
                $website = [
                    'id' => $this->generateUUID(),
                    'name' => $name,
                    'url' => $url,
                    'icon' => $icon,
                    'description' => $description,
                    'sort' => $sort
                ];
                
                $category['websites'][] = $website;
                return $this->writeData($data) ? $website : false;
            }
        }
        return false;
    }

    public function updateWebsite($categoryId, $websiteId, $updates) {
        $data = $this->readData();
        
        foreach ($data['categories'] as &$category) {
            if ($category['id'] === $categoryId) {
                foreach ($category['websites'] as &$website) {
                    if ($website['id'] === $websiteId) {
                        $website = array_merge($website, $updates);
                        return $this->writeData($data) ? $website : false;
                    }
                }
            }
        }
        return false;
    }

    public function deleteWebsite($categoryId, $websiteId) {
        $data = $this->readData();
        
        foreach ($data['categories'] as &$category) {
            if ($category['id'] === $categoryId) {
                $websites = array_filter($category['websites'], function($web) use ($websiteId) {
                    return $web['id'] !== $websiteId;
                });
                $category['websites'] = array_values($websites);
                return $this->writeData($data);
            }
        }
        return false;
    }

    public function searchWebsites($keyword) {
        $data = $this->readData();
        $results = [];
        
        foreach ($data['categories'] as $category) {
            if ($category['status'] !== 'active') {
                continue;
            }
            
            foreach ($category['websites'] as $website) {
                if (stripos($website['name'], $keyword) !== false || 
                    stripos($website['description'], $keyword) !== false ||
                    stripos($website['url'], $keyword) !== false) {
                    
                    $website['categoryName'] = $category['name'];
                    $website['categoryIcon'] = $category['icon'];
                    $results[] = $website;
                }
            }
        }
        
        return $results;
    }
}
?>