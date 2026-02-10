<?php

// class Person {
//     public $firstName = "Mahmoud";
//     public $lastName  = "Ahmed";
//     public $age  = "21 Ans";

//     public function printI() {
//         return $this->firstName . " and " . $this->lastName. " and " . $this->age;
//     }
// }

// $p = new Person();
// echo $p->printI();


//encaslation
// class Employee{
//     private $id;
//     private $name;  
//     private $email; 

//     function setid($id){   
//         $this->id=$id;  
//      }


//       function getName(){
//         return $this->name;
//        }
//       function getEmail(){
//         return $this->email;
//        }
//             function setname($name){ 
//         $this->name=$name;
//        }
//      function setEmail($email){ 
//         $this->email=$email;
//       }
//       function getId(){ 
//         return $this->id;
//       }
// }

// $p=new Employee();
// $p->setId("31");
// $p->setName("Mahmoud");
// $p->setEmail("mahmoud@test.com");
// echo $p->getEmail();
// echo"<br>";
// echo $p->getName();
// echo"<br>";


//magic methods


// class Employee {
//     private $data = [];

//     public function __set($key, $value) { // بتباصي للجيت كي وفاليو ويحط المتغيرات ك اراااي
//         $this->data[$key] = $value;
//     }

//     public function __get($key) {
//         return $this->data[$key];
//     }
// }

// $emp = new Employee();
// $emp->id = 31; 
// $emp->name = "Mahmoud";
// $emp->email = "mahmoud@test.com";

// echo $emp->name;   // يطبع Mahmoud
// echo "<br>";
// echo $emp->email;
// echo "<br>";

// class Employee {
//     private $data = [];

//     public function __construct($id, $name, $email) { // بتخلي الشكل احس كدا وبتستغني عنالسيت وتعوض في المنادايه تحت
//         $this->data['id'] = $id;
//         $this->data['name'] = $name;
//         $this->data['email'] = $email;
//     }
//     public function __get($key) {
//         return $this->data[$key] ?? null;
//     }

//     public function __toString() {  // يطبق الحجات تلقاءيا
//     return "Employee: {$this->data['id']} - {$this->data['name']} ({$this->data['email']})";
//     }
// }

// $emp = new Employee(31,"Mahmoud","mahmoud@test",);


// echo $emp;  // Employee: Mahmoud (mahmoud@test.com)
// echo "<br>";
// echo "<br>";
// echo "<br>";
// // const&static

// class User {
//     public const ROLE = "customer";

//     public static int $count = 0; // خد بالك التعريف هنا والفرق بينو وبين الكونست

//     private $id;
//     private $name;
//     private $email;

//     public function __construct($id, $name, $email) { // constructor
//         $this->id  = $id;
//         $this->name  = $name;
//         $this->email = $email;
        
//         self::$count++;   
//         // كل ما تحط يوزر الكونتر هيزود 1 
//     }

//     public function __toString() {
//         return "User #{$this->id}: {$this->name} ({$this->email}) - Role: " . self::ROLE; // self-> زي زيس بس دي للستاتيك و الكونست
//     }

//     public static function getCount() {
//         return self::$count;
//     }
//     // لانها معرفه ستاتيك 
//     // نستخدمها جو الكلاس كدا self::getCount()
//      // وبرا الكلاس باسم اليوزر و نقطتين فوق بعض ثم اسمها User::getCount()
// }


// $u1 = new User(1, "Mahmoud", "mahmoud@test.com");
// $u2 = new User(2, "Omar", "omar@test.com");
// $u3 = new User(3, "Sara", "sara@test.com");

// echo $u1 . "<br>";
// echo $u2 . "<br>";
// echo $u3 . "<br>";

// // طباعة العداد (static)
// echo "Total Users: " . User::getCount();
// echo "<br>";
// echo "<br>";


//inheritance

// class Person {
//     public $name;

//     public function __construct($name) {
//         $this->name = $name;
//     }

//     // دالة عندها parameter
//     public function sayHello($otherName) {
//         return "Hello {$otherName}, my name is {$this->name}.";
//     }
// }

// // الكلاس الابن يرث من Person
// class Employee extends Person {
//     public $jobTitle;

//     public function __construct($name, $jobTitle) {
//         // نستدعي الكونستراكتور بتاع الأب ونبعت له الاسم
//         parent::__construct($name);
//         $this->jobTitle = $jobTitle;
//     }

//     public function introduce() {
//         // هنا استدعينا property $name من الأب
//         return "I am {$this->name}, working as {$this->jobTitle}.";
//     }
// }

// // الاستخدام
// $emp = new Employee("Mahmoud", "Web Developer");

// // استدعاء الدالة اللي فيها parameter (من الكلاس الأب)
// echo $emp->sayHello("Omar");  
// // => Hello Omar, my name is Mahmoud.

// echo "<br>";

// // استدعاء الدالة من الكلاس الابن
// echo $emp->introduce();  
// // => I am Mahmoud, working as Web Developer.
// echo "<br>";
// echo "<br>";
// echo "<br>";
// echo "<br>";

// // المقال ده مهم جدا جدا جدا
// class Admin {
//   private $data = [];        // هنخزن القيم هنا
//     private static $users = []; // نخزن كل المستخدمين

//     public function __construct($name, $email) {
//         $this->__set("name", $name);
//         $this->__set("email", $email);
//         self::$users[] = $this; // كل object جديد يتسجل
//     }

//     // magic setter
//     public function __set($key, $value) {
//         // نضيف validation بسيط مثلا
//         if ($key === "email" && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
//             throw new Exception("البريد الإلكتروني غير صالح!");
//         }
//         $this->data[$key] = $value;
//     }

//     // magic getter
//     public function __get($key) {
//         return $this->data[$key];
//     }

//     public function getInfo() {
//         return "{$this->name} ({$this->email})";
//     }
//         public static function showAllUsers() {

//         echo"hello admin <br> <br>";
//         foreach (self::$users as $user) {
//             echo $user->getInfo() . "<br>";
//         }
//     }
// }

// // Employee يرث من Person
// class Employe extends Admin {
//     public function getInfo() {
//         return "Employee: " . parent::getInfo(). "<br>";
//     }
// }

// // Manager يرث من Person
// class Manager extends Admin {
//     public function getInfo() {
//         return "Manager: " . parent::getInfo(). "<br>";
//     }
// }

// // الاستخدام
// $emp = new Employe("Mahmoud", "mahmoud@test.com");
// $man = new Manager("Omar", "omar@test.com");
// echo $emp->getInfo(); // Employee: Mahmoud (mahmoud@test.com)
// echo "<br>";
// echo $man->getInfo(); // Manager: Omar (omar@test.com)
// echo "<br>";
// Admin::showAllUsers();

// echo "<br>";
// echo "<br>";
// echo "<br>";
// echo "<br>";
// echo "<br>";

// abstruction


// كلاس مجرد
abstract class User {
    protected $name;
    protected $email;

    public function __construct($name, $email) {
        $this->name  = $name;
        $this->email = $email;
    }

    // لازم أي كلاس يرث ينفذ الميثود دي
    abstract public function getRole();

    // ميثود عادية متورثة عادي
    public function getInfo() {
        return "{$this->name} ({$this->email})";
    }
}

// كلاس Employee لازم ينفذ getRole
class Employee extends User {
    public function getRole() {
        return "Employee";
    }
}

// كلاس Manager لازم ينفذ getRole
class Manager extends User {
    public function getRole() {
        return "Manager";
    }
}

// الاستخدام
$emp = new Employee("Mahmoud", "mahmoud@test.com");
$man = new Manager("Omar", "omar@test.com");

echo $emp->getInfo() . " - Role: " . $emp->getRole();
echo "<br>";
echo $man->getInfo() . " - Role: " . $man->getRole();

echo "<br>";
echo "<br>";
echo "<br>";

// interface

interface PaymentGateway {
    public function pay($amount);
}

class PayPalPayment implements PaymentGateway {
    public function pay($amount) {
        echo "Paid $$amount using PayPal<br>";
    }
}

class VisaPayment implements PaymentGateway {
    public function pay($amount) {
        echo "Paid $$amount using Visa Card<br>";
    }
}

class CashPayment implements PaymentGateway {
    public function pay($amount) {
        echo "Paid $$amount in Cash<br>";
    }
}

$payment = new VisaPayment();
$payment->pay(200);

$payment = new PayPalPayment();
$payment->pay(150);


echo "<br>";
echo "<br>";
echo "<br>";

// مثال مهم جدا جدا جدا 
// 1️⃣ نعرّف Interface
interface Notifier {
    public function send($message);
}

// 2️⃣ كلاس يرسل بالإيميل
class EmailNotifier implements Notifier {
    public function send($message) {
        echo "📧 Sending Email: $message";
    }
}

// 3️⃣ كلاس يرسل برسالة SMS
class SMSNotifier implements Notifier {
    public function send($message) {
        echo "📱 Sending SMS: $message";
    }
}

// 4️⃣ دالة بتستخدم أي كائن ينفذ Interface Notifier
// بتاخد الانترفيس الي بيعمل الفانكشن اصلا
function notifyUser(Notifier $notifier, $msg) {
    $notifier->send($msg);
}

// ✅ نستخدم الدالة بمرونة:
notifyUser(new EmailNotifier(), "Welcome Mahmoud!");
echo "<br>";
notifyUser(new SMSNotifier(), "Your order has been shipped!");
echo "<br>";





// راجع من الشات بتاع شرح الoop ثم اعمل مشاريع كبيره 
?>