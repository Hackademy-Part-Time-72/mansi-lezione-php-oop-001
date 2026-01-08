<?php

class User
{
    public $name;
    public $lastname;
    public $email;
    public $age;

    public function __construct($name, $lastname, $email, $age = null) //scope
    {
        $this->name = $name;
        $this->lastname = $lastname;
        $this->email = $email;
        $this->age = $age;

        $this->sayHello();
    }

    public function sayHello()
    {
        if ($this->age) {
            echo $this->name . ' ' . $this->lastname . ', ho anni:' . $this->age . "\n"; //cho stampa solo dati primitivi
        } else {
            echo $this->name . ' ' . $this->lastname . ', ho indefiniti anni.' . "\n";
        }
        $this->sayEmail();
    }

    public function sayEmail()
    {
        echo "La mia email è $this->email \n";
    }
}

$users = [new User('Francesco', 'mansi', 'ciao@email.it'), new User('Carlo', 'rossi', 'ciao2@email.it', 67)];
$users[] = new User('Simone', 'verdi', 'ciao4@email.it');
// foreach ($users as $user) {
//     //$user->sayHello();
//     //$user->sayEmail();
// }
