<?php
/* Smarty version 4.5.6, created on 2026-01-27 05:03:47
  from '/var/www/html/templates/parts/category__pagination.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_697847332251e3_91497452',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ebcd4ddce1172a3f018df6f118305d3f4d78814f' => 
    array (
      0 => '/var/www/html/templates/parts/category__pagination.tpl',
      1 => 1769490175,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_697847332251e3_91497452 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['total_pages']->value > 1) {?>
    <div class="pagination">
        <?php if ($_smarty_tpl->tpl_vars['page']->value > 1) {?>
            <a href="/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value-1;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort_by']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sort_order']->value;?>
"
               class="prev">« Back</a>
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
               class="next">Forward »</a>
        <?php }?>
    </div>
<?php }
}
}
