<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function productsPath()
{
    return __DIR__ . '/../assets/database/products.json';
}

function usersPath()
{
    return __DIR__ . '/../assets/database/users.csv';
}

function getProducts()
{
    $file = productsPath();

    if (!file_exists($file)) {
        return [];
    }

    $data = json_decode(file_get_contents($file), true);

    return is_array($data) ? $data : [];
}

function saveProducts($products)
{
    file_put_contents(
        productsPath(),
        json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
}

function getProduct($id)
{
    foreach (getProducts() as $product) {
        if ((string)$product['id'] === (string)$id) {
            return $product;
        }
    }

    return null;
}

function getUsers()
{
    $users = [];
    $file = usersPath();

    if (!file_exists($file)) {
        return $users;
    }

    $handle = fopen($file, 'r');

    if ($handle) {
        $headers = fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            if (count($headers) === count($row)) {
                $users[] = array_combine($headers, $row);
            }
        }

        fclose($handle);
    }

    return $users;
}

function saveUser($name, $email, $password)
{
    $handle = fopen(usersPath(), 'a');

    if ($handle) {
        fputcsv($handle, [
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        ]);

        fclose($handle);
    }
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function isAdmin()
{
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function cartCount()
{
    return array_sum($_SESSION['cart'] ?? []);
}

function cartTotal()
{
    $total = 0;

    foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
        $product = getProduct($id);

        if ($product) {
            $total += $product['price'] * $quantity;
        }
    }

    return $total;
}

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}