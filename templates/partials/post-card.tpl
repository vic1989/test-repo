<article class="card">
    <a class="card__image" href="/post/{$post.id}">
        <img src="/uploads/{$post.image}" alt="{$post.title}" loading="lazy">
    </a>
    <div class="card__body">
        <h3 class="card__title"><a href="/post/{$post.id}">{$post.title}</a></h3>
        <p class="card__text">{$post.description}</p>
        <div class="meta">
            <span>{$post.published_at|date_format:'d.m.Y'}</span>
            <span>Просмотров: {$post.views}</span>
        </div>
    </div>
</article>
