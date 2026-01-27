<?php
/* Smarty version 4.5.6, created on 2026-01-27 04:57:17
  from '/var/www/html/templates/pages/single-category.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_697845ad511fd1_51556188',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '368ae35d7380c792f580ea891c5e68d9ddf74ab9' => 
    array (
      0 => '/var/www/html/templates/pages/single-category.tpl',
      1 => 1769489836,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:parts/category__sort.tpl' => 1,
    'file:parts/category__pagination.tpl' => 1,
  ),
),false)) {
function content_697845ad511fd1_51556188 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_736220965697845ad49c739_75778506', "body");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "parts/header.tpl");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "parts/footer.tpl");
}
/* {block "body"} */
class Block_736220965697845ad49c739_75778506 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'body' => 
  array (
    0 => 'Block_736220965697845ad49c739_75778506',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <section class="category">
        <div class="container">
            <h1 class="category-title mb-4"><?php echo $_smarty_tpl->tpl_vars['category_data']->value['title'];?>
</h1>
            <div class="category-description mb-4"><?php echo $_smarty_tpl->tpl_vars['category_data']->value['description'];?>
</div>
            <?php $_smarty_tpl->_subTemplateRender("file:parts/category__sort.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
            <div class="row">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['posts']->value, 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
                    <div class="col-12 col-sm-6 col-lg-4 mb-4">
                        <div class="category-block__card-image">
                            <img src="/uploads/<?php echo $_smarty_tpl->tpl_vars['post']->value['image'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
"
                                 class="category-block__card-img">
                        </div>
                        <div class="category-block__card-title"><?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
</div>
                        <div class="category-block__card-date"><?php echo $_smarty_tpl->tpl_vars['post']->value['created_at'];?>
</div>
                        <div class="category-block__card-description"><?php echo $_smarty_tpl->tpl_vars['post']->value['short_description'];?>
</div>
                        <a href="/post/<?php echo $_smarty_tpl->tpl_vars['post']->value['id'];?>
" class="category-block__card-link">
                            Continue Reading
                        </a>
                    </div>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
            <div class="category__pagination mb-4">
                <?php $_smarty_tpl->_subTemplateRender("file:parts/category__pagination.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
            </div>
        </div>
    </section>
<?php
}
}
/* {/block "body"} */
}
