<?php

class User
{
    public $name; //devono cambiare in ogni oggetto
    public $lastname; //devono cambiare in ogni oggetto
    public static $count = 0;

    public function __construct($name, $lastname)
    {
        $this->name = $name;
        $this->lastname = $lastname;
        self::$count++; //incremento +1
    }

    public static function printCount()
    {

        echo self::$count;
    }
}

echo User::printCount();

$user1 = new User('Francesco', 'mansi');
$user2 = new User('carlo', 'ds');
echo User::printCount();;
$user3 = new User('mario', 'manssssi');
$user4 = new User('Silvia', 'aaaaa');

echo User::printCount();;

//sdjsdjsdf
$user167 = new User('Silvia', 'aaaaa');
echo User::printCount();;
