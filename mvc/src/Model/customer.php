<?php

namespace Elmostafa\Mvc\Model;

use Elmostafa\Mvc\Model;

use PDO;
class Customer extends Model{
    protected $tableName = 'customers';

    public function all(){
        $query = "SELECT * FROM $this->tableName";
        $result= $this->connection->query($query);
        $customers = $result->fetchAll((PDO::FETCH_ASSOC));
        return $customers;
    }   
    public function add($first_name,$last_name,$email,$gender,$ip_address,$country,$city){
        
    $query = "INSERT INTO customers (first_name, last_name, email, gender, ip_address, country, city)
            VALUES ('$first_name', '$last_name', '$email', '$gender', '$ip_address', '$country', '$city')";
       $result = $this->connection->prepare($query);
        return $result->execute([
            ':first_name' => $first_name,
            ':last_name'  => $last_name,
            ':email'      => $email,
            ':gender'     => $gender,
            ':ip_address' => $ip_address,
            ':country'    => $country,
            ':city'       => $city
        ]);
        }
            public function update($id, $first_name, $last_name, $email, $gender, $ip_address, $country, $city) {
        $query = "UPDATE $this->tableName 
                  SET first_name = :first_name, last_name = :last_name, email = :email, 
                      gender = :gender, ip_address = :ip_address, country = :country, city = :city
                  WHERE id = :id";
        $result = $this->connection->prepare($query);
        return $result->execute([
            ':id'         => $id,
            ':first_name' => $first_name,
            ':last_name'  => $last_name,
            ':email'      => $email,
            ':gender'     => $gender,
            ':ip_address' => $ip_address,
            ':country'    => $country,
            ':city'       => $city
        ]);
    }

    // ✅ 3. دالة حذف عميل
    public function delete($id) {
        $query = "DELETE FROM $this->tableName WHERE id = :id";
        $result = $this->connection->prepare($query);
        return $result->execute([':id' => $id]);
    }
    public function getOne($id) {
    $query = "SELECT * FROM $this->tableName WHERE id = :id";
    $stmt = $this->connection->prepare($query);
    $stmt->execute([':id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC); // بيرجع صف واحد فقط
}


}

/// ده موديل يعمي تمثيل من الداتا بيز فاهم 