{extends file='layout.tpl'}

{block name=title}{$post.title} — Блог{/block}

{block name=content}
    <article class="post">
        <h1>{$post.title}</h1>

        <div class="meta">
            <span>{$post.published_at|date_format:'d.m.Y'}</span>
            <span>Просмотров: {$post.views}</span>
        </div>

        <div class="tags">
            {foreach $categories as $category}
                <a class="tags__item" href="/category/{$category.id}">{$category.name}</a>
            {/foreach}
        </div>

        <img class="post__image" src="/uploads/{$post.image}" alt="{$post.title}">

        <p class="lead">{$post.description}</p>

        {foreach $paragraphs as $paragraph}
            <p>{$paragraph}</p>
        {/foreach}
    </article>

    {if $similar}
        <section class="section">
            <h2>Похожие статьи</h2>
            <div class="grid">
                {foreach $similar as $item}
                    {include file='partials/post-card.tpl' post=$item}
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
