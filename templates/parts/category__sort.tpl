<div class="category__sort">
    <div class="category__sort-wrapper">
        <select id="sortBy" onchange="updateSortUrl()" class="sort-select">
            <option value="views" {if $sort_by == 'views'}selected{/if}>By views</option>
            <option value="created_at" {if $sort_by == 'created_at'}selected{/if}>By date</option>
        </select>

        <select id="sortOrder" onchange="updateSortUrl()" class="sort-select">
            <option value="DESC" {if $sort_order == 'DESC'}selected{/if}>Desc</option>
            <option value="ASC" {if $sort_order == 'ASC'}selected{/if}>Asc</option>
        </select>
    </div>
</div>
<script>
    function updateSortUrl() {
        const sortBy = document.getElementById( 'sortBy' ).value;
        const sortOrder = document.getElementById( 'sortOrder' ).value;
        window.location.href = `/category/{$category_id}?page=1&sort=${ sortBy }&order=${ sortOrder }`;
    }
</script>