<?php


interface register{
public function register();
}


class Users{
    protected $name;
    protected $email;
    protected $password;
    public function __construct($name, $email, $password){
        $this->name = $name;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

   public static function login($email, $password) {
        $users = json_decode(file_get_contents("users.json"), true) ?? [];

        // بدور علي اليوزر جوا الملف بتاعي
        foreach ($users as $user) {
            if ($user['email'] === $email && password_verify($password, $user['password'])) {
                session_start(); // 
                $_SESSION['user'] = $user; // كدا استخدام السيشن هيكون بالفاريابول ده شوف صفحة الpage 
                return "✅ تسجيل الدخول تم بنجاح، أهلاً {$user['name']}!";
            }
        }
        return "❌ الإيميل أو كلمة السر غير صحيحة.";
    }

}

class Clint extends Users implements register {
    private $id;
    private $address;

    public function __construct($name, $email, $password, $address) {
        parent::__construct($name, $email, $password);
        $this->address = $address;
        $this->id = uniqid();
    }

    public function register() {
        // 1️⃣ اقرأ كل المستخدمين الموجودين في الملف
        $data = json_decode(file_get_contents("users.json"), true) ?? [];

        // 2️⃣ تحقق هل في مستخدم بنفس الإيميل
        foreach ($data as $user) {
            if ($user['email'] === $this->email) {
                return "❌ هذا البريد الإلكتروني مسجّل بالفعل!";
            }
        }

        // 3️⃣ أضف المستخدم الجديد لو مش مكرر
        $data[] = [
            "id" => $this->id,
            "name" => $this->name,
            "email" => $this->email,
            "password" => $this->password,
            "address" => $this->address,
            "role" => "Client"
        ];

        // 4️⃣ احفظ البيانات في الملف
        file_put_contents("users.json", json_encode($data, JSON_PRETTY_PRINT));

        return "✅ تم تسجيل المستخدم '{$this->name}' بنجاح!";
    }
}



class Product {
    private $id;
    private $name;
    private $price;
    private $category;
    private $description;
    private $image;

    public function __construct($name, $price, $category, $description, $image) {
        $this->id = uniqid("P_"); // كل منتج ليه رقم فريد
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
        $this->description = $description;
        $this->image = $image;
    }

    // 🔹 إضافة المنتج إلى الملف
    public function add() {
        $products = json_decode(file_get_contents("products.json"), true) ?? [];

        // ✅ تحقق من التكرار (مثلاً بالاسم)
        foreach ($products as $p) {
            if (strtolower($p['name']) === strtolower($this->name)) {
                return "⚠️ المنتج '{$this->name}' موجود بالفعل!";
            }
        }

        $products[] = [
            "id" => $this->id,
            "name" => $this->name,
            "price" => $this->price,
            "category" => $this->category,
            "description" => $this->description,
            "image" => $this->image
        ];

        file_put_contents("products.json", json_encode($products, JSON_PRETTY_PRINT));
        return "✅ تم إضافة المنتج '{$this->name}' بنجاح!";
    }

    // 🔹 جلب كل المنتجات
    public static function getAll() {
        return json_decode(file_get_contents("products.json"), true) ?? [];
    }

    // 🔹 حذف منتج
    public static function delete($id) {
        $products = self::getAll();
        $newList = array_filter($products, fn($p) => $p['id'] !== $id);
        file_put_contents("products.json", json_encode(array_values($newList), JSON_PRETTY_PRINT));
        return "🗑️ تم حذف المنتج بنجاح!";
    }

    // 🔹 تعديل منتج
    public static function update($id, $updatedData) {
        $products = self::getAll();
        foreach ($products as &$p) {
            if ($p['id'] === $id) {
                $p = array_merge($p, $updatedData);
            }
        }
        file_put_contents("products.json", json_encode($products, JSON_PRETTY_PRINT));
        return "✏️ تم تحديث المنتج بنجاح!";
    }
    public static function getById($id) {
        $products = self::getAll();
        foreach ($products as $product) {
            if (strval($product['id']) === strval($id)) {
                return $product;
            }
        }
        return null;
    }

}

class Cart {
    private $userId;
    private $userName;
    private $userEmail;

    public function __construct($userId, $userName = null, $userEmail = null) {
        $this->userId = $userId;
        $this->userName = $userName;
        $this->userEmail = $userEmail;
    }

    private function getFileName() {
        return "cart_{$this->userId}.json";
    }

    public function addToCart($productId, $quantity = 1) {
        $cart = json_decode(@file_get_contents($this->getFileName()), true) ?? [];

        // لو المنتج موجود بالفعل، زود الكمية
        foreach ($cart as &$item) {
            if ($item['productId'] === $productId) {
                $item['quantity'] += $quantity;
                file_put_contents($this->getFileName(), json_encode($cart, JSON_PRETTY_PRINT));
                return "✅ تم تحديث الكمية في الكارت!";
            }
        }
    // 🔹 هات بيانات المنتج من ملف products.json
    $product = Product::getById($productId);
    if (!$product) {
        return "❌ المنتج غير موجود!";
    }
 // لو المنتج مش موجود، أضفه بكل التفاصيل
    $cart[] = [
        "productId" => $productId,
        "quantity" => $quantity,
        "name" => $product['name'],
        "price" => $product['price'],
        "description" => $product['description'],
        "image" => $product['image'],
        "user" => [
            "id" => strval($this->userId),
            "name" => $this->userName,
            "email" => $this->userEmail
        ]
    ];

        file_put_contents($this->getFileName(), json_encode($cart, JSON_PRETTY_PRINT));
        return "🛒 تم إضافة المنتج للكارت!";
    }

    public function getCartItems() {
        return json_decode(@file_get_contents($this->getFileName()), true) ?? [];
    }

    public function removeFromCart($productId) {
        $cart = $this->getCartItems();
        $newCart = array_filter($cart, fn($item) => $item['productId'] !== $productId);
        file_put_contents($this->getFileName(), json_encode(array_values($newCart), JSON_PRETTY_PRINT));
        return "🗑️ تم حذف المنتج من الكارت!";
    }

    public function clearCart() {
        file_put_contents($this->getFileName(), json_encode([], JSON_PRETTY_PRINT));
    }
}



class Order {
    private $orderId;
    private $userId;
    private $items;
    private $total;
    private $date;
    private $status;

    public function __construct($userId, $items) {
        $this->orderId = uniqid("O_"); // رقم فريد لكل طلب
        $this->userId = $userId;
        $this->items = $items;
        $this->total = $this->calculateTotal($items);
        $this->date = date("Y-m-d H:i:s");
        $this->status = "Pending"; // الحالة المبدئية
    }

    // 🔹 احسب المجموع الكلي للطلب
    private function calculateTotal($items) {
        $products = Product::getAll();
        $total = 0;

        foreach ($items as $item) {
            foreach ($products as $p) {
                if ($p['id'] === $item['productId']) {
                    $total += $p['price'] * $item['quantity'];
                }
            }
        }

        return $total;
    }

    // 🔹 حفظ الطلب في ملف JSON
    public function save() {
        $orders = json_decode(file_get_contents("orders.json"), true) ?? [];

        $orders[] = [
            "orderId" => $this->orderId,
            "userId" => $this->userId,
            "items" => $this->items,
            "total" => $this->total,
            "date" => $this->date,
            "status" => $this->status
        ];

        file_put_contents("orders.json", json_encode($orders, JSON_PRETTY_PRINT));
        return "🧾 تم إنشاء الطلب بنجاح! المجموع: {$this->total} جنيه.";
    }

    // 🔹 جلب كل الطلبات الخاصة بمستخدم معين
    public static function getUserOrders($userId) {
        $orders = json_decode(file_get_contents("orders.json"), true) ?? [];
        return array_filter($orders, fn($o) => $o['userId'] === $userId);
    }

    // 🔹 (اختياري) تحديث حالة الطلب
    public static function updateStatus($orderId, $newStatus) {
        $orders = json_decode(file_get_contents("orders.json"), true) ?? [];
        foreach ($orders as &$order) {
            if ($order['orderId'] === $orderId) {
                $order['status'] = $newStatus;
            }
        }
        file_put_contents("orders.json", json_encode($orders, JSON_PRETTY_PRINT));
        return "📦 تم تحديث حالة الطلب إلى '{$newStatus}'";
    }
}

// getAll () => عشان استاتيك بيتنادي من غير توريث وفي اي حته