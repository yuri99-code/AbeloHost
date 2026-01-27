{if $total_pages > 1}
    <div class="pagination">
        {if $page > 1}
            <a href="/category/{$category_id}?page={$page-1}&sort={$sort_by}&order={$sort_order}"
               class="prev">« Back</a>
        {/if}

        {if $total_pages <= 5}
            {for $i=1 to $total_pages}
                {if $i == $page}
                    <span class="current">{$i}</span>
                {else}
                    <a href="/category/{$category_id}?page={$i}&sort={$sort_by}&order={$sort_order}">{$i}</a>
                {/if}
            {/for}
        {else}
            {if $page > 3}
                <a href="/category/{$category_id}?page=1&sort={$sort_by}&order={$sort_order}">1</a>
                {if $page > 4}
                    <span class="dots">...</span>
                {/if}
            {/if}

            {if $page-2 > 1}
                <a href="/category/{$category_id}?page={$page-2}&sort={$sort_by}&order={$sort_order}">{$page-2}</a>
            {/if}
            {if $page-1 > 1}
                <a href="/category/{$category_id}?page={$page-1}&sort={$sort_by}&order={$sort_order}">{$page-1}</a>
            {/if}
            <span class="current">{$page}</span>
            {if $page+1 <= $total_pages}
                <a href="/category/{$category_id}?page={$page+1}&sort={$sort_by}&order={$sort_order}">{$page+1}</a>
            {/if}
            {if $page+2 <= $total_pages}
                <a href="/category/{$category_id}?page={$page+2}&sort={$sort_by}&order={$sort_order}">{$page+2}</a>
            {/if}

            {if $page < $total_pages-2}
                {if $page < $total_pages-3}
                    <span class="dots">...</span>
                {/if}
                <a href="/category/{$category_id}?page={$total_pages}&sort={$sort_by}&order={$sort_order}">{$total_pages}</a>
            {/if}
        {/if}

        {if $page < $total_pages}
            <a href="/category/{$category_id}?page={$page+1}&sort={$sort_by}&order={$sort_order}"
               class="next">Forward »</a>
        {/if}
    </div>
{/if}