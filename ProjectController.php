<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie; //для файлів кукі


//ооп
//інтерфейс
interface MyInterface {
    public function showStatus();
}

//трейт
//(дає класу властивості без успадкування)
trait MyTrait {
    public function logMessage($text) { //форматування рядка
        return "Лог: " . $text;
    }
}

//базовий клас
//(демонструє інкапсуляцію та ініціалізацію)
class Person {
    public $name; //публічне поле
    private $age; //приватне поле (інкапсуляція - захист даних)

    //констуктор (ініціалізація)
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function getInfo() {
        return "Ім'я: " . $this->name;
    }

    //магічний метод, викликається автоматично при спробі використання об'єкта як рядка
    public function __toString() {
        return "Користувач: " . $this->name;
    }
}


//нащадок класу (успадкування, додає нові деталі в попередній клас)
class StudentUser extends Person implements MyInterface {
    use MyTrait;
    public $course;

    public function __construct($name, $age, $course) {
        parent::__construct($name, $age); // виклик батьківського конструктора
        $this->course = $course;
    }

    public function showStatus() {
        return "Рівень доступу: " . $this->course . " (Курс)";
    }

    //статичний метод (належить самому класу)
    public static function getPlatform() {
        return "Сервер: Empat School";
    }
}



//патерн Singleton (клас має посилання на самого себе)
class MySingleton {
    private static $instance = null;
    private function __construct() {} //закритий конструктор (блокує появу копій)


    //статичний метод
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self(); //якщо порожня - створює об'єкт один раз
        }
        return self::$instance; //якщо об'єкт вже є - повертає на існуючий
    }
}




//основний робочий клас
class ProjectController extends Controller
{
    //index для входу за посиланням
    public function index(Request $request)
    {
        //базовий синтаксис
        $name = "Admin_Nastia"; // змінна
        $greeting = "Online";
        $fullGreeting = $greeting . ", " . $name; // конкатенація

        $stack = ["PHP 8.2", "Laravel 11", "PhpStorm 2025.3"]; // масив з версіями
        $assocData = ["os" => "Windows 11", "env" => "Localhost"]; // асоціативний масив

        $coreTech = "HTML5, CSS3, PHP 8.2";
        $techArray = explode(", ", $coreTech);
        $formattedStack = implode(" | ", $techArray);


        $city = "Kyiv";
        $varName = "city";
        $dynamic = $$varName; // розіменування змінних

        $num = "20";
        $compare = ($num == 20); // порівняння (true)
        $casted = (int)$num; // приведення типів

        //створення об'єктів (ООП)
        $systemUser = "Admin_Nastia";
        $student = new StudentUser($systemUser, 19, 2);
        $singleton = MySingleton::getInstance();

        //http запити, сесії, файли кукі
        $userName = $request->input('user', 'Гість'); // надбудова над $_GET/$_POST
        $nativeGet = $_GET; // використання масиву $_GET

        session(['last_visit' => now()]); // сесія
        Cookie::queue('my_cookie', 'HelloCookie', 10); //кукі на 10 хв
        $myCookie = $request->cookie('my_cookie');

        //вивід результату
        return [
            "SYSTEM_LOG" => [
                "User" => $fullGreeting,
                "Stack" => $formattedStack,
                "Location" => $dynamic,
                "Uptime" => $casted + 5
            ],
            "OOP_LOG" => [
                "Info" => $student->getInfo(),
                "Status" => $student->showStatus(),
                "Trait" => $student->logMessage("OK"),
                "Static method" => StudentUser::getPlatform(),
                "Magical method" => (string)$student
            ],
            "HTTP_DATA" => [
                "Request_User" => $userName,
                "Native_Data" => $nativeGet,
                "Session_Date" => session('last_visit'),
                "Cookie" => $myCookie
            ]
        ];
    }
}
