<?php
require 'uzytkownicy.php';
wymagajLogowania();

$xml = new DOMDocument();
$xml->load(__DIR__ . '/faktura.xml');

$xsl = new DOMDocument();
$xsl->load(__DIR__ . '/faktura.xsl');

$procesor = new XSLTProcessor();
$procesor->importStylesheet($xsl);
$procesor->setParameter('', 'uzytkownik', $_SESSION['user']);

header('Content-Type: text/html; charset=UTF-8');
echo $procesor->transformToXml($xml);
