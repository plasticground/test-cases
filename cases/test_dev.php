<?php
/**
 * Нет строгой типизации, именованных аттрибутов, енумов и других плюшек последних версий PHP,
 * рассматриваю код как для PHP 5.6 и не учитываю разбивку кода по отдельным файлам.
 * Так же не учитываю отсутствие namespace, use и различного рода инъекций зависимостей.
 */


// Переименовать в CartInterface
interface iCart
{
    /*
     * Нет геттеров и сеттеров для обязательных полей
     * Нет функций взаимодействия с предметами в корзине (добавить/удалить/очистить)
     */

    public function calcVat();

    public function notify();

    // Вынести аттрибут $discount отдельно
    public function makeOrder($discount = 1.0);
}

class Cart implements iCart
{
    // Свойства сделать private, вынести в getter и setter
    // Добавить дефолтные значения
    // Добавить $user
    // Добавить $discount - не может быть больше 1 или любой другой константы
    public $items;
    public $order;

    // В текущем виде foreach может упасть в ошибку в нескольких случаях:
    // 1) $this->items не iterable
    // 2) $item не содержит функции getPrice()
    //
    // Вынести НДС в константы / конфиг файл
    // НДС может зависеть от типа товара и не всегда быть 18%, лучше вынести его расчёт в класс Item
    // В самой функции по итогу останется сложить $item->getPriceVat(), либо вернуть 0, если корзина пуста
    //
    // Создать аналогичную функцию calcPrice для подсчёта стоимости корзины
    // Создать вспомогательную функцию, calcPriceWithVat() = calcPrice + calcVat
    public function calcVat()
    {
        $vat = 0;
        foreach ($this->items as $item) {
            $vat += $item->getPrice() * 0.18;
        }
        return $vat;
    }

    // Максимум, что должна делать такая функция - это ссылаться на другой класс Notificator,
    //  а не вызывать отправку письма из этой точки
    // Например: Notificator(NewOrder($this->user, $this->order))->send()
    // Так же желательно делать это в фоне
    public function notify()
    {
        $this->sendMail();
    }

    // Логика уведомления переносится в class Notificator и class Notifications/Email/NewOrder
    // 'cartuser' - будет константой в NewOrder
    // 'j049lj-01' - будет передаваться как $this->user
    // Компановка сообщения так же переносится в NewOrder или другой класс
    //
    // Убрать повторный расчёт стоимости заказа, к тому же без учёта скидки,
    //  результат уже хранится в Order ($order->getPriceWithVat())
    //
    // Пожалуйста придерживайтесь единого стиля, сокращение названий переменных до одной буквы со временем приведёт к путанице
    public function sendMail()
    {
        $m = new SimpleMailer('cartuser', 'j049lj-01');
        $p = 0;
        foreach ($this->items as $item) {
            $p += $item->getPrice() * 1.18;
        }
        $ms = "<p> <b>" . $this->order->id() . "</b> " . $p . " .</p>";

        $m->sendToManagers($ms);
    }

    // Всё что должна сделать функция - создать Order
    // $discount заменили на $this->discount
    // $p считаем как calcPriceWithVat() * (1 - $this->discount)
    public function makeOrder($discount)
    {
        $p = 0;
        foreach ($this->items as $item) {
            $p += $item->getPrice() * 1.18 * $discount;
        }
        $this->order = new Order($this->items, $p);
        $this->sendMail();
    }
}