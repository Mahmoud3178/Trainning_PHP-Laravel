<?php
namespace Elmostafa\Mvc\controller;
use Elmostafa\Mvc\View;
use Elmostafa\Mvc\Model\Customer;
class HomeController{

    public function index(){
    $data = new Customer;
    $customers = $data->all();  
    View::render('home.php',$customers);
        // ده العقل المدبر الي ربطلي الفيو ب الموديل
    

}
    public function add() {
        View::render('add.php');
    }


public function store()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $first_name = $_POST['first_name'] ?? null;
        $last_name = $_POST['last_name'] ?? null;
        $email = $_POST['email'] ?? null;
        $gender = $_POST['gender'] ?? null;
        $ip_address = $_POST['ip_address'] ?? null;
        $country = $_POST['country'] ?? null;
        $city = $_POST['city'] ?? null;

        // استدعاء الموديل لإضافة المستخدم
        $customer = new Customer();
        $customer->add($first_name, $last_name, $email, $gender, $ip_address, $country, $city);

        // رجع للصفحة الرئيسية
        header("Location: /?home/index");
        exit;
    }
}



}