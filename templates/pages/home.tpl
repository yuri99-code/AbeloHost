{extends file="parts/header.tpl"}
{extends file="parts/footer.tpl"}

{block name="body"}
    <section class="main">
        <div class="container">
            {foreach from=$data item=category}
                <div class="main__category-block mb-5">
                    <div class="category-block__top mb-4">
                        <div class="category-block__top-title">{$category['cat_title']}</div>
                        <a href="/category/{$category['cat_id']}" class="category-block__top-link">View All</a>
                    </div>
                    <div class="row">
                        {foreach from=$category['posts'] item=post}
                            <div class="col-12 col-sm-6 col-lg-4 mb-4">
                                <div class="category-block__card-image mb-4">
                                    <img src="/uploads/{$post['post_image']}" alt="{$post['post_title']}"
                                         class="category-block__card-img">
                                </div>
                                <div class="category-block__card-title mb-2">{$post['post_title']}</div>
                                <div class="category-block__card-date mb-2">{$post['post_created_at']}</div>
                                <div class="category-block__card-description mb-2">{$post['post_description']}</div>
                                <a href="/post/{$post['post_id']}" class="category-block__card-link">
                                    Continue Reading
                                </a>
                            </div>
                        {/foreach}
                    </div>
                </div>
            {/foreach}
        </div>
    </section>
{/block}