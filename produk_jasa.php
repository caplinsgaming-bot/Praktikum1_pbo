<?php

//panggil file
require('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

//object
$produk = new Jasa();

$produk->setkode('P0001')->setNama('Laptop')->setHarga(10000000)->setStok(5);

//hasil
echo"produk: " .$produk->getNama();
echo"<br>";

echo"Harga: Rp." .$produk->getHarga();
echo"<br>";

echo"stok: " .$produk->getStok();
echo"<br>";

echo"Pajak: " .$produk->pajak()."%";
echo"<br>";

echo"<br>";
echo"Total Harga setelah pajak: Rp." .$produk->total();

echo"<br>";
echo "Metode Pembayaran:". $produk->payment(new VirtualAccount());
echo "<br>";
echo "Metoda Pembayaran". $produk->payment(new Qris());