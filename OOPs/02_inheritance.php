<?php

class User
 {  
  private $name;
  public $email;
  public $password;

  
  public function __construct($name, $email, $password) {
    $this->name = $name;
    $this->email = $email;
    $this->password = $password;
  }

  function getName() {
    return $this->name;
  }

  function login() {
    return "User $this->name is logged in.";
  }

  function __destruct() {
    echo "<br>";
    echo "The user name is {$this->name}, Logged Out....";
  }
}

class employee extends User 
{
    private $title;
    public function __construct($name, $email, $password, $title) 
    {
        parent::__construct($name, $email, $password);
        $this->title = $title;
    }

    public function getTitle() {
        return $this->title;
    }
}

$employee1 = new employee('John','johndoe@gmail.com','123456','Manager');
echo $employee1->getTitle();

?>