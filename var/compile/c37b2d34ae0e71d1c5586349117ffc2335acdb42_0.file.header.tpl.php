<?php
/* Smarty version 4.5.6, created on 2026-01-26 06:25:01
  from '/var/www/html/templates/parts/header.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_697708bdec5182_09765537',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c37b2d34ae0e71d1c5586349117ffc2335acdb42' => 
    array (
      0 => '/var/www/html/templates/parts/header.tpl',
      1 => 1769408698,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_697708bdec5182_09765537 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <link rel="stylesheet" href="../assets/css/style.min.css">
    <link rel="icon" type="image/x-icon" href="/uploads/favicon.ico">
    <title>AbeloHost Blog</title>
</head>
<body>
<header class="header">
    <div class="container">
        <a href="/" class="header__logo">Blog</a>
    </div>
</header>

<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_817736510697708bde812f4_78603499', "body");
}
/* {block "body"} */
class Block_817736510697708bde812f4_78603499 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'body' => 
  array (
    0 => 'Block_817736510697708bde812f4_78603499',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "body"} */
}
