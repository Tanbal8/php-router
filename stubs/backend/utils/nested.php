
<?php

function toPath(...$keys) {
    return implode('.', $keys);
}

function get($data, $path, $default = null) {
    $keys = explode('.', $path);

    foreach ($keys as $key) {
        if (!is_array($data) || !array_key_exists($key, $data)) {
            return $default;
        }
        $data = $data[$key];
    }
    return $data;
}

function set(&$data, $path, $value) {
    $keys = explode('.', $path);
    $current = &$data;
    foreach ($keys as $key) {
        if (!isset($current[$key]) || !is_array($current[$key])) {
            $current[$key] = [];
        }
        $current = &$current[$key];
    }
    $current = $value;
}

function remove(&$data, $path) {
    $keys = explode('.', $path);
    $lastKey = array_pop($keys);
    $current = &$data;
    $parents = [];
    foreach ($keys as $key) {
        if (!is_array($current) || !array_key_exists($key, $current)) {
            return false;
        }
        $parents[] = [&$current, $key];
        $current = &$current[$key];
    }
    if (!is_array($current) || !array_key_exists($lastKey, $current)) {
        return false;
    }
    unset($current[$lastKey]);
    for ($i = count($parents) - 1; $i >= 0; $i--) {
        [$parent, $key] = $parents[$i];
        if (empty($parent[$key])) {
            unset($parent[$key]);
        } else {
            break;
        }
    }
    return true;
}
