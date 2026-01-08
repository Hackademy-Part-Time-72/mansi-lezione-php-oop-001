<?php

// $users = [
//     ['name' => 'Francesco', 'age' => 35,],
//     ['name' => 'Carlo', 'age' => 18,],
// ];

// $users[] = ['firstname' => 'Simone', 'eta' => 56, 'email' => 'ciao@email.it'];
// foreach ($users as $user) {
//     echo $user['name'] . "\n"; //cho stampa solo dati primitivi
// }

//Per creare gli oggetti abbiamo bisogno di una Classe


//1) Nome in inglese
//2) Prima lettera maiuscola
//3) Singolare 

// class User //la parte in cui si definiscono le regole
// {
//     //Attributi, le vecchie variabili
//     public $name;
//     public $email;
//     public $age;

//     //costruttore
//     public function __construct($name, $email, $age = 18) //scope
//     {
//         $this->name =  $name;
//         $this->email =  $email;
//         $this->age =  $age;

//         //prendimi Francesco e mettilo dentro  public $name;
//     }
// }


// $user1 = new User('Francesco', 'ciao@email.it');
// $user2 = new User('Carlo', 'ciao2@email.it', 67);

// var_dump($user1);
// var_dump($user2);

// $users = [new User('Francesco', 'ciao@email.it'), new User('Carlo', 'ciao2@email.it', 67)];
// $users[] = new User('Simone', 'ciao4@email.it');
// foreach ($users as $user) {
//     echo $user->name . "\n"; //cho stampa solo dati primitivi
// }
