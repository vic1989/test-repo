{extends file='layout.tpl'}

{block name=title}{$category.name} — Блог{/block}

{block name=content}
    <section class="section">
        <h1>{$category.name}</h1>
        <p class="lead">{$category.description}</p>

        <div class="sort">
            <span>Сортировка:</span>
            {foreach $sortOptions as $option}
                <a class="sort__link{if $option->value == $sort} sort__link--active{/if}" href="/category/{$category.id}?sort={$option->value}">{$option->label()}</a>
            {/foreach}
        </div>

        <div class="grid">
            {foreach $posts as $post}
                {include file='partials/post-card.tpl' post=$post}
            {foreachelse}
                <p>В этой категории пока нет статей.</p>
            {/foreach}
        </div>

        {include file='partials/pagination.tpl' baseUrl="/category/{$category.id}?sort={$sort}"}
    </section>
{/block}
