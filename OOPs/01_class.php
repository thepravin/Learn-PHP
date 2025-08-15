<?php

// Access Modifiers: public, private, protected
  // public - can be accessed from anywhere
  // private - can only be accessed from inside the class
  // protected - can only be accessed from inside the class and by inheriting classes

  /*
   -  $this is a special variable in PHP that refers to  the current instance of the object.

    - Without $this->, PHP will look for a local variable (inside the method) instead of the property from the class. 
  
  */
    
class Player
{
    //  $var1 = "Hello"; // ❌ This will cause an error in PHP — must declare visibility (PHP 5+)
    public $m_name;
    public $m_email;
    public $m_speed = 5;
    public static $count = 0;

    public function __construct($name, $email){
        $this->m_email = $email;
        $this->m_name = $name;
    }

    public static function sayHi() { echo "Hi"; }

    function set_name($name){$this->m_name = $name;} // ✅ Defaults to public

    function get_name(){return $this->m_name;}

    function printDetails(){
        echo "Name : $this->m_name ,&nbsp&nbsp Email : $this->m_email";
    }

    /*
        If multiple objects are still alive when the script ends, PHP destroys them in reverse order of creation.
    */
    function __destruct() {
        echo "<br><br>";
        echo "The user name is {$this->m_name} Logout....";
  }
}


$player1 = new Player("Ganesh","ganesh@gmail.com");
echo $player1->get_name();

echo "<br><br>";

$player1->set_name("Pravin");
echo $player1->get_name();

echo "<br><br>";

$player2 = new Player("Pravin2", 'pravin@gmail.com');
$player2->printDetails();


?>