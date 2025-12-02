
<?php
require_once __DIR__ . '/config/database.php';
$pdo = getConnection();

// MySQL compatible dump
$mysql_dump = "-- Pizzano MySQL Database Export\n\n";

// Categories
$mysql_dump .= "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    icon VARCHAR(50),
    description TEXT,
    status TINYINT DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;\n\n";

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
if ($categories) {
    foreach ($categories as $cat) {
        $values = sprintf(
            "(%d, '%s', '%s', '%s', '%s', %d, %d, '%s')",
            $cat['id'],
            addslashes($cat['name']),
            addslashes($cat['slug']),
            addslashes($cat['icon']),
            addslashes($cat['description']),
            $cat['status'],
            $cat['sort_order'],
            $cat['created_at']
        );
        $mysql_dump .= "INSERT INTO categories VALUES $values;\n";
    }
}

// Products
$mysql_dump .= "\nCREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    short_description TEXT,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2),
    image VARCHAR(255),
    is_veg TINYINT DEFAULT 1,
    is_featured TINYINT DEFAULT 0,
    is_bestseller TINYINT DEFAULT 0,
    is_new TINYINT DEFAULT 0,
    status TINYINT DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;\n\n";

$products = $pdo->query("SELECT * FROM products")->fetchAll();
if ($products) {
    foreach ($products as $prod) {
        $values = sprintf(
            "(%d, %s, '%s', '%s', '%s', '%s', %.2f, %s, '%s', %d, %d, %d, %d, %d, %d, '%s')",
            $prod['id'],
            $prod['category_id'] ? $prod['category_id'] : 'NULL',
            addslashes($prod['name']),
            addslashes($prod['slug']),
            addslashes($prod['short_description']),
            addslashes($prod['description']),
            $prod['price'],
            $prod['sale_price'] ? $prod['sale_price'] : 'NULL',
            addslashes($prod['image']),
            $prod['is_veg'],
            $prod['is_featured'],
            $prod['is_bestseller'],
            $prod['is_new'],
            $prod['status'],
            $prod['sort_order'],
            $prod['created_at']
        );
        $mysql_dump .= "INSERT INTO products VALUES $values;\n";
    }
}

// Admin Users
$mysql_dump .= "\nCREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;\n\n";

$users = $pdo->query("SELECT * FROM admin_users")->fetchAll();
if ($users) {
    foreach ($users as $user) {
        $values = sprintf(
            "(%d, '%s', '%s', '%s', '%s', '%s')",
            $user['id'],
            addslashes($user['username']),
            addslashes($user['password']),
            addslashes($user['email']),
            addslashes($user['full_name']),
            $user['created_at']
        );
        $mysql_dump .= "INSERT INTO admin_users VALUES $values;\n";
    }
}

// Save to file
file_put_contents('pizzano_mysql.sql', $mysql_dump);
echo "✅ MySQL export created: pizzano_mysql.sql\n";
echo "📁 Download this file and import it in Hostinger phpMyAdmin\n";
?>
