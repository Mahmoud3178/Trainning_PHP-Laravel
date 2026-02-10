<?php



interface registable{
    public function register();
}


class User {

    protected $name;
    protected $email;
    protected $password;

        public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    public static function login($email, $password) {
        $users = json_decode(file_get_contents("users.json"), true) ?? [];

        // بدور علي اليوزر جوا الملف بتاعي
        foreach ($users as $user) {
            if ($user['email'] === $email && password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user'] = $user; // كدا استخدام السيشن هيكون بالفاريابول ده شوف صفحة الpage 
                return "✅ تسجيل الدخول تم بنجاح، أهلاً {$user['name']}!";
            }
        }
        return "❌ الإيميل أو كلمة السر غير صحيحة.";
    }


}

class Clint extends User implements registable{

    private $id;
    private $addrees;
    public function __construct($name, $email,$password, $addrees) {
        parent::__construct($name, $email, $password);
        $this->addrees = $addrees;
        $this->id = uniqid();
    }
    public function register() {
    // بقرأ محتوي الملف 
        $data = json_decode(file_get_contents("users.json"), true) ?? [];


    // كدا انا بضيف المستخدم الجديد 
        $data[] = [
            "id"=> $this->id,
            "name" => $this->name,
            "email" => $this->email,
            "password" => $this->password,
            "Address" => $this->addrees,
              "role" => "Client"
        ];
        // بعدل ما ضفت في الملف بعمل حفظ للتغيرات 
        file_put_contents("users.json", json_encode($data, JSON_PRETTY_PRINT));

        return "📦 Provider '{$this->name}' registered successfully!";
    }
}

class Booking {
    private $bookingId;
    private $clientId;
    private $bookId;
    private $bookingDate;

    public function __construct($clientId, $bookId) {
        $this->bookingId = uniqid("B_");
        $this->clientId = $clientId; // كدا اسندت الid تلقاءي وفي صفحو ال page هقولو لما اباصي للبوكيينج كلاس ان user['id]
        $this->bookId = $bookId;
        $this->bookingDate = date("Y-m-d H:i:s");
    }

    private function readBookings() {
        $file = "bookings.json";
        if (!file_exists($file)) return [];
        $data = file_get_contents($file);
        return json_decode($data, true) ?: [];
    }

    private function writeBookings($arr) {
        file_put_contents("bookings.json", json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function save() {
        $bookings = $this->readBookings();

        // (اختياري) منع الحجز المكرر لنفس المستخدم ونفس الكتاب
        foreach ($bookings as $b) {
            if ($b['clientId'] === $this->clientId && $b['bookId'] === $this->bookId) {
                return "⚠️ لقد قمت بحجز هذا الكتاب سابقًا.";
            }
        }

        $bookings[] = [
            "bookingId" => $this->bookingId,
            "clientId"  => $this->clientId,
            "bookId"    => $this->bookId,
            "bookingDate" => $this->bookingDate
        ];

        $this->writeBookings($bookings);
        return "📚 تم حجز الكتاب بنجاح!";
    }

    public static function getBookingsByClient($clientId) {
        $file = "bookings.json";
        if (!file_exists($file)) return [];
        $data = json_decode(file_get_contents($file), true) ?: [];
        return array_values(array_filter($data, fn($b) => $b['clientId'] === $clientId));
    }
}
