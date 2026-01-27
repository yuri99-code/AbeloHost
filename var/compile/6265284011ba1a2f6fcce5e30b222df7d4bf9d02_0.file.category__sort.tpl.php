<?php
/* Smarty version 4.5.6, created on 2026-01-27 05:06:07
  from '/var/www/html/templates/parts/category__sort.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_697847bfb1be53_63736710',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6265284011ba1a2f6fcce5e30b222df7d4bf9d02' => 
    array (
      0 => '/var/www/html/templates/parts/category__sort.tpl',
      1 => 1769490366,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_697847bfb1be53_63736710 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="category__sort">
    <div class="category__sort-wrapper">
        <select id="sortBy" onchange="updateSortUrl()" class="sort-select">
            <option value="views" <?php if ($_smarty_tpl->tpl_vars['sort_by']->value == 'views') {?>selected<?php }?>>By views</option>
            <option value="created_at" <?php if ($_smarty_tpl->tpl_vars['sort_by']->value == 'created_at') {?>selected<?php }?>>By date</option>
        </select>

        <select id="sortOrder" onchange="updateSortUrl()" class="sort-select">
            <option value="DESC" <?php if ($_smarty_tpl->tpl_vars['sort_order']->value == 'DESC') {?>selected<?php }?>>Desc</option>
            <option value="ASC" <?php if ($_smarty_tpl->tpl_vars['sort_order']->value == 'ASC') {?>selected<?php }?>>Asc</option>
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
