<?php

require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

//object
$produk = new Jasa();


$produk->setkode('P0001')->setNama('Laptop')->setHarga(10000000)->setStok(5);

//hasil
echo "Produk; ". $produk->getNama();
echo "<br/>";

echo "harga; ". $produk->getHarga();
echo "<br/>";

echo "stok; ". $produk->getStok();
echo "<br/>";

echo "pajak; ". $produk->pajak(). "%";
echo "<br/>";

echo "total harga setelah pajak: Rp.". $produk->total();
echo "<br/>";

echo "Metode Pembayaran: ". $produk->payment(new VirtualAccount());
echo "<br/>";

echo "Metode Pembayaran: ". $produk->payment(new Qris());