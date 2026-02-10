<?php



abstract class User {
    protected $name;
    protected $email;
    protected $password;

    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT); // hashing
    }

    abstract public function getRole();
    abstract public function register();

    // 🔹 تسجيل الدخول من ملف JSON
    public static function login($email, $password) {
        $data = json_decode(file_get_contents("users.json"), true) ?? [];

        foreach ($data as $user) {
            if ($user['email'] === $email && password_verify($password, $user['password'])) {
                return "✅ Login successful ({$user['role']}) - Welcome {$user['name']}!";
            }
        }

        return "❌ Invalid email or password!";
    }
}

class Clint extends User { 
        private $address;

        public function __construct($name, $email, $password, $address) {
            parent::__construct($name, $email, $password);   // خدتهم بالوراثه
            $this->address = $address;  
        }


    public function getRole() {
        return "Client";
    }

public function register() {
        $data = json_decode(file_get_contents("users.json"), true) ?? [];

        $data[] = [
            "name" => $this->name,
            "email" => $this->email,
            "password" => $this->password,
            "role" => $this->getRole(),
            "address" => $this->address
        ];

        file_put_contents("users.json", json_encode($data, JSON_PRETTY_PRINT));

        return "📦 Client '{$this->name}' registered successfully!";
    }

}

class Provider extends User {
    private $serviceType;

    public function __construct($name, $email, $password, $serviceType) {
        parent::__construct($name, $email, $password);
        $this->serviceType = $serviceType;
    }
    public function getRole() {
        return "Provider";
    }

    // هااام 
public function register() {
    // بقرأ محتوي الملف 
        $data = json_decode(file_get_contents("users.json"), true) ?? [];


    // كدا انا بضيف المستخدم الجديد 
        $data[] = [
            "name" => $this->name,
            "email" => $this->email,
            "password" => $this->password,
            "role" => $this->getRole(),
            "serviceType" => $this->serviceType
        ];
        // بعدل ما ضفت في الملف بعمل حفظ للتغيرات 
        file_put_contents("users.json", json_encode($data, JSON_PRETTY_PRINT));

        return "📦 Provider '{$this->name}' registered successfully!";
    }

}


