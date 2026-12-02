{if $paginator->pages > 1}
    <nav class="pagination">
        {if $paginator->page > 1}
            <a class="pagination__link" href="{$baseUrl}&amp;page={$paginator->page - 1}">Назад</a>
        {/if}

        {for $number=1 to $paginator->pages}
            {if $number == $paginator->page}
                <span class="pagination__link pagination__link--active">{$number}</span>
            {else}
                <a class="pagination__link" href="{$baseUrl}&amp;page={$number}">{$number}</a>
            {/if}
        {/for}

        {if $paginator->page < $paginator->pages}
            <a class="pagination__link" href="{$baseUrl}&amp;page={$paginator->page + 1}">Вперёд</a>
        {/if}
    </nav>
{/if}
