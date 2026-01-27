<?php
/* Smarty version 4.5.6, created on 2026-01-26 13:43:56
  from '/var/www/html/templates/parts/sort.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_69776f9ce4de78_71605785',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c49a066535df47607ca7ca452127e0ad1d91a183' => 
    array (
      0 => '/var/www/html/templates/parts/sort.tpl',
      1 => 1769435032,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69776f9ce4de78_71605785 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="category__sort">
    <div class="category__sort-wrapper">
        <select id="sortBy" onchange="updateSortUrl()" class="sort-select">
            <option value="views" <?php if ($_smarty_tpl->tpl_vars['sort_by']->value == 'views') {?>selected<?php }?>>По просмотрам</option>
            <option value="created_at" <?php if ($_smarty_tpl->tpl_vars['sort_by']->value == 'created_at') {?>selected<?php }?>>По дате</option>
        </select>

        <select id="sortOrder" onchange="updateSortUrl()" class="sort-select">
            <option value="DESC" <?php if ($_smarty_tpl->tpl_vars['sort_order']->value == 'DESC') {?>selected<?php }?>>По убыванию</option>
            <option value="ASC" <?php if ($_smarty_tpl->tpl_vars['sort_order']->value == 'ASC') {?>selected<?php }?>>По возрастанию</option>
        </select>
    </div>
</div>
<?php echo '<script'; ?>
>
    function updateSortUrl() {
        const sortBy = document.getElementById( 'sortBy' ).value;
        const sortOrder = document.getElementById( 'sortOrder' ).value;
        window.location.href = `/category/<?php echo $_smarty_tpl->tpl_vars['category_id']->value;?>
?page=1&sort=${ sortBy }&order=${ sortOrder }`;
    }
<?php echo '</script'; ?>
><?php }
}
