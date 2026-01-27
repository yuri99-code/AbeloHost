<?php
/* Smarty version 4.5.6, created on 2026-01-26 12:44:51
  from '/var/www/html/templates/parts/pagination.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_697761c3347539_37956026',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6ec3eab043186fe23fce45bb105cc5c3ff79976e' => 
    array (
      0 => '/var/www/html/templates/parts/pagination.tpl',
      1 => 1769431486,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_697761c3347539_37956026 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1990168350697761c3125c97_53966865', "pagination");
}
/* {block "pagination"} */
class Block_1990168350697761c3125c97_53966865 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'pagination' => 
  array (
    0 => 'Block_1990168350697761c3125c97_53966865',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php if ($_smarty_tpl->tpl_vars['total_pages']->value > 1) {?>
        <div class="pagination">
            <?php if ($_smarty_tpl->tpl_vars['page']->value > 1) {?>
                <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value-1;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"
                   class="prev">« Назад</a>
            <?php }?>

            <?php if ($_smarty_tpl->tpl_vars['total_pages']->value <= 5) {?>
                <?php
$_smarty_tpl->tpl_vars['i'] = new Smarty_Variable(null, $_smarty_tpl->isRenderingCache);$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int) ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['total_pages']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['total_pages']->value)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0) {
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++) {
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration === 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration === $_smarty_tpl->tpl_vars['i']->total;?>
                    <?php if ($_smarty_tpl->tpl_vars['i']->value == $_smarty_tpl->tpl_vars['page']->value) {?>
                        <span class="current"><?php echo $_smarty_tpl->tpl_vars['i']->value;?>
</span>
                    <?php } else { ?>
                        <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['i']->value;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['i']->value;?>
</a>
                    <?php }?>
                <?php }
}
?>
            <?php } else { ?>
                <?php if ($_smarty_tpl->tpl_vars['page']->value > 3) {?>
                    <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=1&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
">1</a>
                    <?php if ($_smarty_tpl->tpl_vars['page']->value > 4) {?>
                        <span class="dots">...</span>
                    <?php }?>
                <?php }?>

                <?php if ($_smarty_tpl->tpl_vars['page']->value-2 > 1) {?>
                    <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value-2;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['page']->value-2;?>
</a>
                <?php }?>
                <?php if ($_smarty_tpl->tpl_vars['page']->value-1 > 1) {?>
                    <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value-1;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['page']->value-1;?>
</a>
                <?php }?>
                <span class="current"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</span>
                <?php if ($_smarty_tpl->tpl_vars['page']->value+1 <= $_smarty_tpl->tpl_vars['total_pages']->value) {?>
                    <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value+1;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['page']->value+1;?>
</a>
                <?php }?>
                <?php if ($_smarty_tpl->tpl_vars['page']->value+2 <= $_smarty_tpl->tpl_vars['total_pages']->value) {?>
                    <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value+2;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['page']->value+2;?>
</a>
                <?php }?>

                <?php if ($_smarty_tpl->tpl_vars['page']->value < $_smarty_tpl->tpl_vars['total_pages']->value-2) {?>
                    <?php if ($_smarty_tpl->tpl_vars['page']->value < $_smarty_tpl->tpl_vars['total_pages']->value-3) {?>
                        <span class="dots">...</span>
                    <?php }?>
                    <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['total_pages']->value;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['total_pages']->value;?>
</a>
                <?php }?>
            <?php }?>

            <?php if ($_smarty_tpl->tpl_vars['page']->value < $_smarty_tpl->tpl_vars['total_pages']->value) {?>
                <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value+1;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"
                   class="next">Вперёд »</a>
            <?php }?>
        </div>
    <?php }
}
}
/* {/block "pagination"} */
}
