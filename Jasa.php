<?php

namespace Pbo\Marketplace;

require_once('./Praktikum1.php');
require_once('./Payment.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\payment;

class Jasa {

    use Produk;

    public function payment(Payment $payment) {

       return $payment->pay();
    }

}