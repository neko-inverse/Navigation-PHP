<?php

class Security {
    public static function sanitizeHTML($input) {
        return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map('self::sanitizeInput', $data);
        } else {
            return self::sanitizeHTML(trim($data));
        }
    }

    public static function validateURL($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validateInt($value) {
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    public static function validateLength($string, $min = 1, $max = 255) {
        $length = mb_strlen($string, 'UTF-8');
        return $length >= $min && $length <= $max;
    }

    public static function generateCSRFToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    public static function validateCSRFToken($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function validateCategoryData($data) {
        $errors = [];
        
        if (!isset($data['name']) || empty($data['name'])) {
            $errors[] = '分类名称不能为空';
        } elseif (!self::validateLength($data['name'], 1, 50)) {
            $errors[] = '分类名称长度必须在1-50个字符之间';
        }
        
        if (isset($data['icon']) && !empty($data['icon'])) {
            if (!self::validateLength($data['icon'], 1, 10)) {
                $errors[] = '分类图标长度必须在1-10个字符之间';
            }
        }
        
        if (isset($data['sort'])) {
            if (!self::validateInt($data['sort'])) {
                $errors[] = '排序必须是整数';
            }
        }
        
        if (isset($data['status']) && !in_array($data['status'], ['active', 'inactive'])) {
            $errors[] = '状态必须是active或inactive';
        }
        
        return $errors;
    }

    public static function validateWebsiteData($data) {
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = '网站名称不能为空';
        } elseif (!self::validateLength($data['name'], 1, 100)) {
            $errors[] = '网站名称长度必须在1-100个字符之间';
        }
        
        if (empty($data['url'])) {
            $errors[] = '网站URL不能为空';
        } elseif (!self::validateURL($data['url'])) {
            $errors[] = '网站URL格式不正确';
        } elseif (!self::validateLength($data['url'], 5, 255)) {
            $errors[] = '网站URL长度必须在5-255个字符之间';
        }
        
        if (isset($data['icon']) && !self::validateLength($data['icon'], 0, 50)) {
            $errors[] = '网站图标长度不能超过50个字符';
        }
        
        if (isset($data['description']) && !self::validateLength($data['description'], 0, 255)) {
            $errors[] = '网站描述长度不能超过255个字符';
        }
        
        if (isset($data['sort']) && !self::validateInt($data['sort'])) {
            $errors[] = '排序必须是整数';
        }
        
        return $errors;
    }

    public static function generateSafeFilename($filename) {
        $filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $filename);
        return time() . '_' . $filename;
    }

    public static function validateFileUpload($file, $allowedTypes = [], $maxSize = 2097152) {
        $errors = [];
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = '文件上传失败，错误代码：' . $file['error'];
            return $errors;
        }
        
        if ($file['size'] > $maxSize) {
            $errors[] = '文件大小不能超过' . ($maxSize / 1024 / 1024) . 'MB';
        }
        
        if (!empty($allowedTypes)) {
            $fileType = mime_content_type($file['tmp_name']);
            if (!in_array($fileType, $allowedTypes)) {
                $errors[] = '不允许的文件类型';
            }
        }
        
        return $errors;
    }

    public static function preventSQLInjection($input) {
        if (is_array($input)) {
            return array_map('self::preventSQLInjection', $input);
        } else {
            $input = str_replace("'", "''", $input);
            $input = str_replace("\"", "\"", $input);
            return $input;
        }
    }

    public static function getClientIP() {
        $ip = $_SERVER['REMOTE_ADDR'];
        
        if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $forwardedFor = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($forwardedFor[0]);
        } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        
        return $ip;
    }
}
?>