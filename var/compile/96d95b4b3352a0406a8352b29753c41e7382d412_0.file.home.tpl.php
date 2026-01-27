<?php
/* Smarty version 4.5.6, created on 2026-01-27 05:08:27
  from '/var/www/html/templates/pages/home.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_6978484bd06c30_62979551',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '96d95b4b3352a0406a8352b29753c41e7382d412' => 
    array (
      0 => '/var/www/html/templates/pages/home.tpl',
      1 => 1769490507,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6978484bd06c30_62979551 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7213804826978484bcab0e2_73020019', "body");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "parts/header.tpl");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "parts/footer.tpl");
}
/* {block "body"} */
class Block_7213804826978484bcab0e2_73020019 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'body' => 
  array (
    0 => 'Block_7213804826978484bcab0e2_73020019',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <section class="main">
        <div class="container">
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['data']->value, 'category');
$_smarty_tpl->tpl_vars['category']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['category']->value) {
$_smarty_tpl->tpl_vars['category']->do_else = false;
?>
                <div class="main__category-block mb-5">
                    <div class="category-block__top mb-4">
                        <div class="category-block__top-title"><?php echo $_smarty_tpl->tpl_vars['category']->value['cat_title'];?>
</div>
                        <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category']->value['cat_id'];?>
" class="category-block__top-link">View All</a>
                    </div>
                    <div class="row">
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['category']->value['posts'], 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
                            <div class="col-12 col-sm-6 col-lg-4 mb-4">
                                <div class="category-block__card-image mb-4">
                                    <img src="/uploads/<?php echo $_smarty_tpl->tpl_vars['post']->value['post_image'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['post']->value['post_title'];?>
"
                                         class="category-block__card-img">
                                </div>
                                <div class="category-block__card-title mb-2"><?php echo $_smarty_tpl->tpl_vars['post']->value['post_title'];?>
</div>
                                <div class="category-block__card-date mb-2"><?php echo $_smarty_tpl->tpl_vars['post']->value['post_created_at'];?>
</div>
                                <div class="category-block__card-description mb-2"><?php echo $_smarty_tpl->tpl_vars['post']->value['post_description'];?>
</div>
                                <a href="/post/<?php echo $_smarty_tpl->tpl_vars['post']->value['post_id'];?>
" class="category-block__card-link">
                                    Continue Reading
                                </a>
                            </div>
                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    </div>
                </div>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </div>
    </section>
<?php
}
}
/* {/block "body"} */
}
