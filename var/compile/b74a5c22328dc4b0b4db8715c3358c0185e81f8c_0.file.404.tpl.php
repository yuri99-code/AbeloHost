<?php
/* Smarty version 4.5.6, created on 2026-01-24 17:08:24
  from '/var/www/html/templates/pages/404.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_6974fc88680cf7_56165323',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b74a5c22328dc4b0b4db8715c3358c0185e81f8c' => 
    array (
      0 => '/var/www/html/templates/pages/404.tpl',
      1 => 1769273874,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6974fc88680cf7_56165323 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_8059588746974fc8867ede5_16353001', "body");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "parts/header.tpl");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "parts/footer.tpl");
}
/* {block "body"} */
class Block_8059588746974fc8867ede5_16353001 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'body' => 
  array (
    0 => 'Block_8059588746974fc8867ede5_16353001',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <h1>404 Page not found</h1>
<?php
}
}
/* {/block "body"} */
}
