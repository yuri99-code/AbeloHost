<?php
/* Smarty version 4.5.6, created on 2026-01-26 17:34:36
  from '/var/www/html/templates/pages/single-post.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_6977a5acd76891_51688882',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '17a0fc748dac42f3f2dd1a6034b0bdfda3952343' => 
    array (
      0 => '/var/www/html/templates/pages/single-post.tpl',
      1 => 1769448875,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6977a5acd76891_51688882 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15790664466977a5acc3c3a4_72616107', "body");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "parts/header.tpl");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "parts/footer.tpl");
}
/* {block "body"} */
class Block_15790664466977a5acc3c3a4_72616107 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'body' => 
  array (
    0 => 'Block_15790664466977a5acc3c3a4_72616107',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <section class="post mb-5">
        <div class="container">
            <h1 class="post-title"><?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
</h1>
            <div class="post-image">
                <img src="/uploads/<?php echo $_smarty_tpl->tpl_vars['post']->value['image'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
" class="post-img">
            </div>
            <div class="post-content"><?php echo $_smarty_tpl->tpl_vars['post']->value['content'];?>
</div>
            <div class="post__info">
                <div class="post-views">Views: <?php echo $_smarty_tpl->tpl_vars['post']->value['views'];?>
</div>
                <div class="post-date">Published at <?php echo $_smarty_tpl->tpl_vars['post']->value['created_at'];?>
</div>
            </div>
            <?php if (!empty($_smarty_tpl->tpl_vars['similar_posts']->value)) {?>
                <div class="row mt-5">
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['similar_posts']->value, 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
                        <div class="col-12 col-sm-6 col-lg-4 mb-4">
                            <div class="post__card-image">
                                <img src="/uploads/<?php echo $_smarty_tpl->tpl_vars['post']->value['image'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
"
                                     class="post__card-img">
                            </div>
                            <div class="post__card-title"><?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
</div>
                            <div class="post__card-date"><?php echo $_smarty_tpl->tpl_vars['post']->value['created_at'];?>
</div>
                            <div class="post__card-description"><?php echo $_smarty_tpl->tpl_vars['post']->value['short_description'];?>
</div>
                            <a href="/post/<?php echo $_smarty_tpl->tpl_vars['post']->value['id'];?>
" class="post__card-link">
                                Continue Reading
                            </a>
                        </div>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
            <?php }?>
        </div>
    </section>
<?php
}
}
/* {/block "body"} */
}
