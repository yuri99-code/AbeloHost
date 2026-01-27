{extends file="parts/header.tpl"}
{extends file="parts/footer.tpl"}

{block name="body"}
    <section class="post mb-5">
        <div class="container">
            <h1 class="post-title">{$post['title']}</h1>
            <div class="post-image">
                <img src="/uploads/{$post['image']}" alt="{$post['title']}" class="post-img">
            </div>
            <div class="post-content">{$post['content']}</div>
            <div class="post__info">
                <div class="post-views">Views: {$post['views']}</div>
                <div class="post-date">Published at {$post['created_at']}</div>
            </div>
            {if ! empty($similar_posts) }
                <div class="row mt-5">
                    {foreach from=$similar_posts item=post}
                        <div class="col-12 col-sm-6 col-lg-4 mb-4">
                            <div class="post__card-image">
                                <img src="/uploads/{$post['image']}" alt="{$post['title']}"
                                     class="post__card-img">
                            </div>
                            <div class="post__card-title">{$post['title']}</div>
                            <div class="post__card-date">{$post['created_at']}</div>
                            <div class="post__card-description">{$post['short_description']}</div>
                            <a href="/post/{$post['id']}" class="post__card-link">
                                Continue Reading
                            </a>
                        </div>
                    {/foreach}
                </div>
            {/if}
        </div>
    </section>
{/block}