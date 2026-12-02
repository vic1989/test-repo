{extends file='layout.tpl'}

{block name=content}
    {foreach $categories as $category}
        <section class="section">
            <div class="section__head">
                <h2>{$category.name}</h2>
                <a class="button" href="/category/{$category.id}">Все статьи</a>
            </div>
            <div class="grid">
                {foreach $posts[$category.id] as $post}
                    {include file='partials/post-card.tpl' post=$post}
                {/foreach}
            </div>
        </section>
    {foreachelse}
        <p>Пока нет ни одной статьи.</p>
    {/foreach}
{/block}
