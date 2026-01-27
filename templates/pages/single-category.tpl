{extends file="parts/header.tpl"}
{extends file="parts/footer.tpl"}

{block name="body"}
    <section class="category">
        <div class="container">
            <h1 class="category-title mb-4">{$category_data['title']}</h1>
            <div class="category-description mb-4">{$category_data['description']}</div>
            {include file="parts/category__sort.tpl"}
            <div class="row">
                {foreach from=$posts item=post}
                    <div class="col-12 col-sm-6 col-lg-4 mb-4">
                        <div class="category-block__card-image">
                            <img src="/uploads/{$post['image']}" alt="{$post['title']}"
                                 class="category-block__card-img">
                        </div>
                        <div class="category-block__card-title">{$post['title']}</div>
                        <div class="category-block__card-date">{$post['created_at']}</div>
                        <div class="category-block__card-description">{$post['short_description']}</div>
                        <a href="/post/{$post['id']}" class="category-block__card-link">
                            Continue Reading
                        </a>
                    </div>
                {/foreach}
            </div>
            <div class="category__pagination mb-4">
                {include file="parts/category__pagination.tpl"}
            </div>
        </div>
    </section>
{/block}