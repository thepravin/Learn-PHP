<?php
class Person {
    private $name;
    private $age;

    public function setName($name) {
        $this->name = $name;
        return $this; // returning the same object
    }

    public function setAge($age) {
        $this->age = $age;
        return $this;
    }

    public function introduce() {
        echo "Hi, I'm {$this->name} and I'm {$this->age} years old." . PHP_EOL;
        return $this;
    }
}

// Method Chaining in action
$person = new Person();
$person->setName("Pravin")
       ->setAge(21)
       ->introduce();
?>

// ---------------------------------- Practical Example: Database Query Builder Style -------------------

<?php
class QueryBuilder {
    private $query;

    public function select($columns) {
        $this->query = "SELECT $columns";
        return $this;
    }

    public function from($table) {
        $this->query .= " FROM $table";
        return $this;
    }

    public function where($condition) {
        $this->query .= " WHERE $condition";
        return $this;
    }

    public function getQuery() {
        return $this->query;
    }
}

$sql = (new QueryBuilder())
    ->select("*")
    ->from("users")
    ->where("age > 18")
    ->getQuery();

echo $sql;  // SELECT * FROM users WHERE age > 18

?>
