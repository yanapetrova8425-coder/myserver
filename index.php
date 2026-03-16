<?php
//print_r($_REQUEST);
//session_start();
//$data = array( 'name' => 'John Doe', 'age' => 25, 'city' => 'New York');
//$jsonString = json_encode($data);
//echo $jsonString;
//?>
<!---->

<!---->
<!--* Задача 1-->
<!--* Создать функцию вычисления квадрата числа, без использования встроенной функции-->
<!--/**-->
<!--* Задача 2-->
<!--* Создать функцию, которая определяет наибольшее значение из двух чисел, без использования встроенной функции-->
<!--/**-->
<!--* Задача 3-->
<!--* Создать фнкцию,которая приимает в аргументе массив, определяет максимальный элемент и возвращает его-->
<!--/**-->
<!--* Задача 4-->
<!--* Создать функцию, которая вычисляет площадь круга или квадрата, по заданным парамерам-->
<!--/**-->
<!--* Задача 5-->
<!--* Создать функцию, которая определяет длину ассоциативного массива-->
<!--*/-->

<?php
//// Задача 1 - Создать функцию вычисления квадрата числа, без использования встроенной функции.
//function a($b) {
//    return $b * $b;
//}
//echo a(3); //выводит 3
//echo "\n";
//
//// Задача 2 - Создать функцию, которая определяет наибольшее значение из двух чисел, без использования встроенной функции.
//function a1($a, $b) {
//    if ($a > $b) {
//        return $a;
//    } else {
//        return $b;
//    }
//}
//echo a1(4, 6); //выводит 6
//echo "\n";
//
//// Задача 3 - Создать функцию, которая принимает в аргументе массив, определяет максимальный элемент и возвращает его.
//function m($array) {
//    if (e($array)) {
//    }
//    $max = $array[0];
//    foreach ($array as $element) {
//        if ($element > $max) {
//            $max = $element;
//        }
//    }
//    return $max;
//}
//$arr = [1, 5, 3, 8];
//echo max($arr); // выводит 8
//echo "\n";
//
//// Задача 4
//
//function pl_cycle_and_kv($r)
//{
//    return  M_PI*($r*$r);
//}
//print(pl_cycle_and_kv(M_PI));
//// Задача 5 - Создать функцию, которая определяет длину ассоциативного массива.
//
//function ge($assocArr) {
//    return count($assocArr);
//}
//$assoc_arr = ['name' => 'Yana', 'age' => 18];
//echo ge($assoc_arr); // выводит 2
//?>
<!---->


<!--//объекты  (сложение)-->
<?php
//
//class foo{
//    public $a;
//    public $b;
//    public  function test($a,$b)
//    {
//        $this->a = $a;
//        $this->b = $b;
//      return $this->a + $this->b;
//    }
//}
//
//$obj = new foo();
//print $obj->test(2,5);
//?>


<!--//констуркторы и дектуторы-->
<?php
//class test{
//    public $a;
//    function __construct($a){
//        $this->a = $a;
//}
//} //test
//$obj = new test("test class");
//print $obj->a;
//?>




<!--//объекты-->-->
<?php
//class person {
//    public $name;
//    public $age;
//    public $fan;
//    public $otsh;
//    public $rost;
//    public $ves;
//
//    public function __construct($name, $age, $fan, $otsh, $rost, $ves) {
//        $this->name = $name;
//        $this->age = $age;
//        $this->fan = $fan;
//        $this->otsh = $otsh;
//        $this->rost = $rost;
//        $this->ves = $ves;
//    }
//
//    public function mom() {
//        echo "Я $this->fan, $this->name, $this->otsh, мой рост $this->rost см, мой вес $this->ves кг, мне $this->age лет.<br>";
//
//        return pow($this->rost, 2) / $this->ves;
//    }
//}
//
//$person = new person("Яна", 18, "Петрова", "Анатольевна", 1.65, 55);
//
//$result = $person->mom();
//
//echo "" . $result;
//?>



<!---->
<?php
//// Базовый класс Персонаж
//class Person {
//    protected $name, $health;
//    public function __construct($name) {
//        $this->name = $name;
//        $this->health = 100;
//    }
//    // Вместо isAlive() используем прямую проверку $health
//    public function getHealth() { return $this->health; }
//    public function takeDamage($damage) {
//        $this->health -= $damage;
//        if ($this->health < 0) $this->health = 0;
//    }
//    public function getName() { return $this->name; }
//}
//
//// Мирный житель
//class Mirnyj extends Person {
//    public function attack(Person $target) { /* нет реализации */ }
//}
//
//// Воин
//class Voin extends Person {
//    const DAMAGE = 10;
//    public function attack(Person $target) {
//        if ($target->getHealth() > 0) $target->takeDamage(self::DAMAGE);
//    }
//}
//
//// Лекарь
//class Lekar extends Person {
//    public function heal(Person $target) {
//        $healAmount = 7; // значение прямо внутри метода
//        if ($target->getHealth() > 0 && $target->getHealth() < 100) {
//            $target->health += $healAmount;
//            if ($target->health > 100) $target->health = 100;
//        }
//    }
//}
//
//// Деревня
//class Derevnya {
//    public $name, $persons;
//    public function __construct($name) {
//        $this->name = $name; $this->persons = [];
//    }
//    public function addPerson(Person $person) { $this->persons[] = $person; }
//
//    public function getAlivePersons() {
//        return array_filter($this->persons, fn($p) => $p->getHealth() > 0);
//    }
//}
//
//// Создаем две деревни
//$derevnya1 = new Derevnya("Деревня 1");
//$derevnya2 = new Derevnya("Деревня 2");
//
//// Заполняем деревни персонажами
//$derevnya1->addPerson(new Mirnyj("Мирный 1_1"));
//$derevnya1->addPerson(new Mirnyj("Мирный 2_1"));
//$derevnya1->addPerson(new Voin("Воин 1_1"));
//$derevnya1->addPerson(new Lekar("Лекарь 1_1"));
//
//$derevnya2->addPerson(new Mirnyj("Мирный 1_2"));
//$derevnya2->addPerson(new Mirnyj("Мирный 2_2"));
//$derevnya2->addPerson(new Voin("Воин 1_2"));
//$derevnya2->addPerson(new Lekar("Лекарь 1_2"));
//
//// Основной цикл игры
//while (true) {
//    echo "============================\n";
//    $atakujushayaDerevnya = rand(0, 1) ? $derevnya1 : $derevnya2;
//    $zaschischayuschayaDerevnya = ($atakujushayaDerevnya === $derevnya1) ? $derevnya2 : $derevnya1;
//
//    $zhivyeAtakuyuschie = $atakujushayaDerevnya->getAlivePersons();
//    $zhivyeZaschischauschie = $zaschischayuschayaDerevnya->getAlivePersons();
//
//    if (empty($zhivyeAtakuyuschie)) {
//        echo "Победила деревня {$zaschischayuschayaDerevnya->name}!\n"; break;
//    }
//    if (empty($zhivyeZaschischauschie)) {
//        echo "Победила деревня {$atakujushayaDerevnya->name}!\n"; break;
//    }
//
//    $atakuyuschii = $zhivyeAtakuyuschie[array_rand($zhivyeAtakuyuschie)];
//    $zaschishchaemii = $zhivyeZaschischauschie[array_rand($zhivyeZaschischauschie)];
//
//    echo "{$atakuyuschii->getName()} атакует {$zaschishchaemii->getName()}\n";
//
//    if ($atakuyuschii instanceof Voin) {
//        $atakuyuschii->attack($zaschishchaemii);
//        echo "{$zaschishchaemii->getName()} получил урон, здоровье: {$zaschishchaemii->getHealth()}\n";
//    } elseif ($atakuyuschii instanceof Lekar) {
//        $atakuyuschii->heal($zaschishchaemii);
//        echo "{$zaschishchaemii->getName()} вылечен, здоровье: {$zaschishchaemii->getHealth()}\n";
//    } elseif ($atakuyuschii instanceof Mirnyj) {
//        echo "{$atakuyuschii->getName()} не может атаковать.\n";
//    }
//
//    // sleep(1); // для наглядности, закомментировано
//}
//?>




<?php
try {

    $host = '127.0.0.1';
    $db = 'users';
    $user = 'root';
    $pass = '';
    $charset = 'utf8';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $opt = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];


    $pdo = new PDO($dsn, $user, $pass, $opt);


    // DELETE:
    $deleteId = 3;
    $deleteStmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $deleteStmt->execute([':id' => $deleteId]);
    echo "Пользователь с ID $deleteId удален.<br/>";


    // UPDATE:
    $updateId = 2;
    $newEmail = 'newemail@com';
    $newLastLogin = date('Y-m-d H:i:s');

    $updateStmt = $pdo->prepare('UPDATE users SET email = :email, last_login_date = :last_login WHERE id = :id');
    $updateStmt->execute([
        ':email' => $newEmail,
        ':last_login' => $newLastLogin,
        ':id' => $updateId
    ]);
    echo "Пользователь с ID $updateId изменены.<br/>";


    $stmt = $pdo->query('SELECT * FROM users');
    $users = $stmt->fetchAll();

    echo "<h3>Пользователи:</h3>";
    foreach ($users as $user) {
        echo "ID: " . $user['id'] . ", Username: " . $user['username'] .
            ", Email: " . $user['email'] . ", Last Login: " . $user['last_login_date'] . "<br/>";
    }


       //  копирования данных из таблицы users в users2
    $sql = "INSERT INTO users2 (id, username, email, last_login_date)
            SELECT id, username, email, last_login_date FROM users";

    $pdo->exec($sql);

    echo "Данные скопированы из 'users' в 'users2'.<br/>";
} catch (PDOException $e) {
    die('Ошибка: ' . $e->getMessage());

} catch (PDOException $e) {
    die('Ошибка подключения: ' . $e->getMessage());
}
?>


